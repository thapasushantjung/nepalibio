<?php

namespace App\Core;

/**
 * Authentication guard.
 */
class Auth
{
    private Session $session;
    private Database $db;
    private ?array $user = null;
    private bool $loaded = false;

    public function __construct(Session $session, Database $db)
    {
        $this->session = $session;
        $this->db = $db;
    }

    /**
     * Attempt login with email and password.
     */
    public function attempt(string $email, string $password): bool
    {
        $user = $this->db->fetch(
            "SELECT * FROM users WHERE email = ?",
            [strtolower(trim($email))]
        );

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return false;
        }

        $this->login($user);
        return true;
    }

    /**
     * Log in a user.
     */
    public function login(array $user): void
    {
        session_regenerate_id(true);
        $this->session->set('user_id', $user['id']);
        $this->user = $user;
        $this->loaded = true;
    }

    /**
     * Log out the current user.
     */
    public function logout(): void
    {
        $this->session->remove('user_id');
        $this->session->destroy();
        $this->user = null;
        $this->loaded = false;
    }

    /**
     * Check if a user is authenticated.
     */
    public function check(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the currently authenticated user.
     */
    public function user(): ?array
    {
        if ($this->loaded) {
            return $this->user;
        }

        $this->loaded = true;
        $userId = $this->session->get('user_id');

        if (!$userId) {
            return null;
        }

        $this->user = $this->db->fetch(
            "SELECT * FROM users WHERE id = ?",
            [$userId]
        );

        return $this->user;
    }

    /**
     * Get the user's ID.
     */
    public function id(): ?int
    {
        $user = $this->user();
        return $user ? (int)$user['id'] : null;
    }

    /**
     * Check if the current user is an admin.
     */
    public function isAdmin(): bool
    {
        $user = $this->user();
        return $user && ($user['role'] === 'admin');
    }
}
