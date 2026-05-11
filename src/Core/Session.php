<?php

namespace App\Core;

/**
 * Session management with flash messages.
 */
class Session
{
    private int $lifetime;
    private ?string $domain;

    public function __construct(int $lifetime = 7200, ?string $domain = null)
    {
        $this->lifetime = $lifetime;
        $this->domain = $domain;
    }

    public function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            $params = [
                'lifetime' => $this->lifetime,
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ];
            
            if ($this->domain) {
                $params['domain'] = $this->domain;
            }

            session_set_cookie_params($params);
            session_start();
        }
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }

    public function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    /**
     * Set a flash message (available only on next request).
     */
    public function flash(string $type, string $message): void
    {
        $_SESSION['_flash'][$type] = $message;
    }

    /**
     * Get and clear all flash messages.
     */
    public function getFlash(): array
    {
        $flash = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);
        return $flash;
    }

    /**
     * Store old input for form repopulation.
     */
    public function flashInput(array $input): void
    {
        $_SESSION['_old_input'] = $input;
    }

    public function oldInput(string $key, string $default = ''): string
    {
        $value = $_SESSION['_old_input'][$key] ?? $default;
        return $value;
    }

    public function clearOldInput(): void
    {
        unset($_SESSION['_old_input']);
    }

    public function destroy(): void
    {
        session_destroy();
        $_SESSION = [];
    }

    /**
     * Get or generate CSRF token.
     */
    public function csrfToken(): string
    {
        if (!isset($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf_token'];
    }

    /**
     * Verify CSRF token from form submission.
     */
    public function verifyCsrf(string $token): bool
    {
        return hash_equals($this->csrfToken(), $token);
    }

    /**
     * Regenerate CSRF token.
     */
    public function regenerateCsrf(): void
    {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
}
