<?php

namespace App\Controllers;

use App\Core\App;
use App\Core\Auth;

class DomainController
{
    private App $app;
    private Auth $auth;

    public function __construct(App $app)
    {
        $this->app = $app;
        $this->auth = new Auth($app->session(), $app->db());
    }

    public function settings(): void
    {
        $user = $this->auth->user();
        $domain = $this->app->db()->fetch("SELECT * FROM custom_domains WHERE user_id = ?", [$user['id']]);

        $this->app->render('dashboard/domain', [
            'domain' => $domain,
        ], 'app');
    }

    public function update(): void
    {
        if (!verify_csrf()) {
            $this->app->session()->flash('error', 'Invalid security token.');
            $this->app->redirect('/dashboard/domain');
            return;
        }

        $user = $this->auth->user();
        $domainName = strtolower(trim($_POST['domain'] ?? ''));
        $db = $this->app->db();

        if (!$domainName) {
            // Remove domain
            $db->execute("DELETE FROM custom_domains WHERE user_id = ?", [$user['id']]);
            $this->app->session()->flash('success', 'Custom domain removed.');
            $this->app->redirect('/dashboard/domain');
            return;
        }

        // Validate domain format
        if (!preg_match('/^[a-z0-9]([a-z0-9-]*[a-z0-9])?(\.[a-z0-9]([a-z0-9-]*[a-z0-9])?)*\.[a-z]{2,}$/', $domainName)) {
            $this->app->session()->flash('error', 'Please enter a valid domain name.');
            $this->app->redirect('/dashboard/domain');
            return;
        }

        // Check if domain is already taken
        $existing = $db->fetch("SELECT * FROM custom_domains WHERE domain = ? AND user_id != ?", [$domainName, $user['id']]);
        if ($existing) {
            $this->app->session()->flash('error', 'This domain is already in use.');
            $this->app->redirect('/dashboard/domain');
            return;
        }

        // Upsert domain
        $current = $db->fetch("SELECT * FROM custom_domains WHERE user_id = ?", [$user['id']]);
        if ($current) {
            $db->execute("UPDATE custom_domains SET domain = ?, is_verified = 0, verified_at = NULL WHERE user_id = ?", [$domainName, $user['id']]);
        } else {
            $db->execute("INSERT INTO custom_domains (user_id, domain) VALUES (?, ?)", [$user['id'], $domainName]);
        }

        $this->app->session()->flash('success', 'Custom domain saved! Point your DNS A record to our server.');
        $this->app->redirect('/dashboard/domain');
    }
}
