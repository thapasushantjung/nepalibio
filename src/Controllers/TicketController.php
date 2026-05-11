<?php

namespace App\Controllers;

use App\Core\App;
use App\Core\Auth;

class TicketController
{
    private App $app;
    private Auth $auth;

    public function __construct(App $app)
    {
        $this->app = $app;
        $this->auth = new Auth($app->session(), $app->db());
    }

    public function index(): void
    {
        $user = $this->auth->user();
        $status = $_GET['status'] ?? null;
        $db = $this->app->db();

        $sql = "SELECT t.*, u.username as reporter_name, u2.username as against_name
                FROM tickets t
                LEFT JOIN users u ON t.reporter_id = u.id
                LEFT JOIN users u2 ON t.against_id = u2.id
                WHERE t.reporter_id = ? OR t.against_id = ?";
        $params = [$user['id'], $user['id']];

        if ($status) {
            $sql .= " AND t.status = ?";
            $params[] = $status;
        }

        $sql .= " ORDER BY t.created_at DESC";
        $tickets = $db->fetchAll($sql, $params);

        $this->app->render('tickets/index', [
            'tickets' => $tickets,
            'currentStatus' => $status,
        ], 'app');
    }

    public function create(): void
    {
        $users = $this->app->db()->fetchAll("SELECT id, username, full_name FROM users WHERE id != ? ORDER BY username", [$this->auth->user()['id']]);

        $this->app->render('tickets/create', [
            'users' => $users,
        ], 'app');
    }

    public function store(): void
    {
        if (!verify_csrf()) {
            $this->app->session()->flash('error', 'Invalid security token.');
            $this->app->redirect('/dashboard/tickets/create');
            return;
        }

        $user = $this->auth->user();
        $subject = trim($_POST['subject'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $againstId = $_POST['against_id'] ?? null;
        $amount = $_POST['amount_disputed'] ?? null;

        if (!$subject || !$description) {
            $this->app->session()->flash('error', 'Subject and description are required.');
            $this->app->redirect('/dashboard/tickets/create');
            return;
        }

        // Generate unique ticket ID
        $ticketUid = 'TKT-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));

        $this->app->db()->execute(
            "INSERT INTO tickets (ticket_uid, reporter_id, against_id, subject, description, amount_disputed) VALUES (?, ?, ?, ?, ?, ?)",
            [$ticketUid, $user['id'], $againstId ?: null, $subject, $description, $amount ?: null]
        );

        $ticketId = $this->app->db()->lastInsertId();

        // Handle proof attachment
        if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
            $attachmentUrl = handleUpload('attachment', $user['id'], 'docs');
            if ($attachmentUrl) {
                $this->app->db()->execute(
                    "INSERT INTO ticket_replies (ticket_id, user_id, body, attachment_url) VALUES (?, ?, ?, ?)",
                    [$ticketId, $user['id'], 'Initial proof of work attached.', $attachmentUrl]
                );
            }
        }

        $this->app->session()->flash('success', "Ticket {$ticketUid} created successfully.");
        $this->app->redirect('/dashboard/tickets/' . $ticketUid);
    }

    public function show(string $uid): void
    {
        $user = $this->auth->user();
        $db = $this->app->db();

        $ticket = $db->fetch(
            "SELECT t.*, u.username as reporter_name, u.full_name as reporter_full_name,
                    u2.username as against_name, u2.full_name as against_full_name,
                    u3.username as resolved_by_name
             FROM tickets t
             LEFT JOIN users u ON t.reporter_id = u.id
             LEFT JOIN users u2 ON t.against_id = u2.id
             LEFT JOIN users u3 ON t.resolved_by = u3.id
             WHERE t.ticket_uid = ?",
            [$uid]
        );

        if (!$ticket) {
            $this->app->abort(404);
            return;
        }

        // Check access
        if ($user['role'] !== 'admin' && $ticket['reporter_id'] != $user['id'] && $ticket['against_id'] != $user['id']) {
            $this->app->abort(403);
            return;
        }

        $replies = $db->fetchAll(
            "SELECT tr.*, u.username, u.full_name, u.role
             FROM ticket_replies tr
             JOIN users u ON tr.user_id = u.id
             WHERE tr.ticket_id = ?
             ORDER BY tr.created_at ASC",
            [$ticket['id']]
        );

        $isAdmin = $user['role'] === 'admin';

        $this->app->render('tickets/show', [
            'ticket'  => $ticket,
            'replies' => $replies,
            'isAdmin' => $isAdmin,
        ], 'app');
    }

    public function reply(string $uid): void
    {
        if (!verify_csrf()) {
            $this->app->session()->flash('error', 'Invalid security token.');
            $this->app->redirect('/dashboard/tickets/' . $uid);
            return;
        }

        $user = $this->auth->user();
        $ticket = $this->app->db()->fetch("SELECT * FROM tickets WHERE ticket_uid = ?", [$uid]);

        if (!$ticket) {
            $this->app->abort(404);
            return;
        }

        $body = trim($_POST['body'] ?? '');
        if (!$body) {
            $this->app->session()->flash('error', 'Reply cannot be empty.');
            $this->app->redirect('/dashboard/tickets/' . $uid);
            return;
        }

        $attachmentUrl = handleUpload('attachment', $user['id'], 'docs');

        $this->app->db()->execute(
            "INSERT INTO ticket_replies (ticket_id, user_id, body, attachment_url) VALUES (?, ?, ?, ?)",
            [$ticket['id'], $user['id'], $body, $attachmentUrl]
        );

        // Update ticket status to under_review if it was open
        if ($ticket['status'] === 'open') {
            $this->app->db()->execute(
                "UPDATE tickets SET status = 'under_review' WHERE id = ?",
                [$ticket['id']]
            );
        }

        $this->app->session()->flash('success', 'Reply added.');
        $this->app->redirect('/dashboard/tickets/' . $uid);
    }

    public function updateStatus(string $uid): void
    {
        if (!verify_csrf()) {
            $this->app->session()->flash('error', 'Invalid security token.');
            $this->app->redirect('/dashboard/tickets/' . $uid);
            return;
        }

        $user = $this->auth->user();
        $status = $_POST['status'] ?? '';
        $resolutionNote = trim($_POST['resolution_note'] ?? '');

        $allowed = ['open', 'under_review', 'escalated', 'resolved', 'closed'];
        if (!in_array($status, $allowed)) {
            $this->app->session()->flash('error', 'Invalid status.');
            $this->app->redirect('/admin/tickets');
            return;
        }

        $updates = ['status' => $status];
        $sql = "UPDATE tickets SET status = ?";
        $params = [$status];

        if (in_array($status, ['resolved', 'closed'])) {
            $sql .= ", resolution_note = ?, resolved_by = ?";
            $params[] = $resolutionNote;
            $params[] = $user['id'];
        }

        $sql .= " WHERE ticket_uid = ?";
        $params[] = $uid;

        $this->app->db()->execute($sql, $params);

        $this->app->session()->flash('success', "Ticket status updated to {$status}.");
        $this->app->redirect('/dashboard/tickets/' . $uid);
    }
}
