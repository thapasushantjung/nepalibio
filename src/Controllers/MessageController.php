<?php

namespace App\Controllers;

use App\Core\App;
use App\Core\Auth;

class MessageController
{
    private App $app;
    private Auth $auth;

    public function __construct(App $app)
    {
        $this->app = $app;
        $this->auth = new Auth($app->session(), $app->db());
    }

    public function inbox(): void
    {
        $user = $this->auth->user();
        $db = $this->app->db();

        $conversations = $db->fetchAll("
            SELECT c.*,
                   CASE WHEN c.user_a = ? THEN ub.username ELSE ua.username END as other_username,
                   CASE WHEN c.user_a = ? THEN ub.full_name ELSE ua.full_name END as other_name,
                   CASE WHEN c.user_a = ? THEN ub.id ELSE ua.id END as other_id,
                   (SELECT body FROM messages WHERE conversation_id = c.id ORDER BY created_at DESC LIMIT 1) as last_message,
                   (SELECT COUNT(*) FROM messages WHERE conversation_id = c.id AND is_read = 0 AND sender_id != ?) as unread_count
            FROM conversations c
            JOIN users ua ON c.user_a = ua.id
            JOIN users ub ON c.user_b = ub.id
            WHERE c.user_a = ? OR c.user_b = ?
            ORDER BY c.last_message_at DESC
        ", [$user['id'], $user['id'], $user['id'], $user['id'], $user['id'], $user['id']]);

        $this->app->render('messages/inbox', [
            'conversations' => $conversations,
        ], 'app');
    }

    public function chat(string $id): void
    {
        $user = $this->auth->user();
        $db = $this->app->db();

        $conversation = $db->fetch("
            SELECT c.*,
                   CASE WHEN c.user_a = ? THEN ub.username ELSE ua.username END as other_username,
                   CASE WHEN c.user_a = ? THEN ub.full_name ELSE ua.full_name END as other_name
            FROM conversations c
            JOIN users ua ON c.user_a = ua.id
            JOIN users ub ON c.user_b = ub.id
            WHERE c.id = ? AND (c.user_a = ? OR c.user_b = ?)
        ", [$user['id'], $user['id'], $id, $user['id'], $user['id']]);

        if (!$conversation) {
            $this->app->abort(404);
            return;
        }

        // Mark messages as read
        $db->execute(
            "UPDATE messages SET is_read = 1 WHERE conversation_id = ? AND sender_id != ? AND is_read = 0",
            [$id, $user['id']]
        );

        $messages = $db->fetchAll(
            "SELECT m.*, u.username, u.full_name FROM messages m JOIN users u ON m.sender_id = u.id WHERE m.conversation_id = ? ORDER BY m.created_at ASC",
            [$id]
        );

        $this->app->render('messages/chat', [
            'conversation' => $conversation,
            'messages'      => $messages,
        ], 'app');
    }

    public function send(string $id): void
    {
        if (!verify_csrf()) {
            $this->app->json(['error' => 'Invalid token'], 403);
            return;
        }

        $user = $this->auth->user();
        $db = $this->app->db();

        // Verify user belongs to conversation
        $conversation = $db->fetch(
            "SELECT * FROM conversations WHERE id = ? AND (user_a = ? OR user_b = ?)",
            [$id, $user['id'], $user['id']]
        );

        if (!$conversation) {
            $this->app->json(['error' => 'Not found'], 404);
            return;
        }

        $body = trim($_POST['body'] ?? '');
        if (!$body) {
            $this->app->session()->flash('error', 'Message cannot be empty.');
            $this->app->redirect('/dashboard/messages/' . $id);
            return;
        }

        $db->execute(
            "INSERT INTO messages (conversation_id, sender_id, body) VALUES (?, ?, ?)",
            [$id, $user['id'], $body]
        );

        $db->execute(
            "UPDATE conversations SET last_message_at = NOW() WHERE id = ?",
            [$id]
        );

        // If AJAX, return JSON
        if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
            $this->app->json(['success' => true, 'message_id' => $db->lastInsertId()]);
            return;
        }

        $this->app->redirect('/dashboard/messages/' . $id);
    }

    public function startConversation(): void
    {
        $user = $this->auth->user();
        $otherUserId = (int)($_GET['user_id'] ?? 0);

        if (!$otherUserId || $otherUserId === (int)$user['id']) {
            $this->app->session()->flash('error', 'Invalid user.');
            $this->app->redirect('/dashboard/messages');
            return;
        }

        $db = $this->app->db();

        // Check if conversation exists
        $userA = min($user['id'], $otherUserId);
        $userB = max($user['id'], $otherUserId);

        $conversation = $db->fetch(
            "SELECT * FROM conversations WHERE user_a = ? AND user_b = ?",
            [$userA, $userB]
        );

        if (!$conversation) {
            $db->execute(
                "INSERT INTO conversations (user_a, user_b, last_message_at) VALUES (?, ?, NOW())",
                [$userA, $userB]
            );
            $conversationId = $db->lastInsertId();
        } else {
            $conversationId = $conversation['id'];
        }

        $this->app->redirect('/dashboard/messages/' . $conversationId);
    }

    public function pollNew(string $id): void
    {
        $user = $this->auth->user();
        $db = $this->app->db();
        $after = $_GET['after'] ?? 0;

        // Verify access
        $conversation = $db->fetch(
            "SELECT * FROM conversations WHERE id = ? AND (user_a = ? OR user_b = ?)",
            [$id, $user['id'], $user['id']]
        );

        if (!$conversation) {
            $this->app->json(['error' => 'Not found'], 404);
            return;
        }

        // Mark as read
        $db->execute(
            "UPDATE messages SET is_read = 1 WHERE conversation_id = ? AND sender_id != ? AND is_read = 0",
            [$id, $user['id']]
        );

        $messages = $db->fetchAll(
            "SELECT m.*, u.username, u.full_name FROM messages m JOIN users u ON m.sender_id = u.id WHERE m.conversation_id = ? AND m.id > ? ORDER BY m.created_at ASC",
            [$id, $after]
        );

        $this->app->json([
            'messages' => array_map(fn($m) => [
                'id'        => $m['id'],
                'body'      => e($m['body']),
                'username'  => $m['username'],
                'full_name' => $m['full_name'],
                'is_mine'   => $m['sender_id'] == $user['id'],
                'time'      => timeAgo($m['created_at']),
            ], $messages)
        ]);
    }

    public function unreadCount(): void
    {
        $user = $this->auth->user();
        $count = $this->app->db()->fetch(
            "SELECT COUNT(*) as cnt FROM messages m JOIN conversations c ON m.conversation_id = c.id WHERE m.is_read = 0 AND m.sender_id != ? AND (c.user_a = ? OR c.user_b = ?)",
            [$user['id'], $user['id'], $user['id']]
        )['cnt'] ?? 0;

        $this->app->json(['count' => (int)$count]);
    }
}
