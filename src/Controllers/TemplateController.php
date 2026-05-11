<?php

namespace App\Controllers;

use App\Core\App;
use App\Core\Auth;

class TemplateController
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
        $portfolio = $this->app->db()->fetch("SELECT * FROM portfolios WHERE user_id = ?", [$user['id']]);

        $templates = [
            [
                'id' => 'starter',
                'name' => 'Starter',
                'description' => 'Clean and simple. Perfect for getting started.',
                'color' => '#6C63FF',
                'icon' => '🚀',
            ],
            [
                'id' => 'developer',
                'name' => 'Developer',
                'description' => 'Dark mode, terminal vibes. Built for coders.',
                'color' => '#00D4AA',
                'icon' => '💻',
            ],
            [
                'id' => 'creative',
                'name' => 'Creative',
                'description' => 'Vibrant and bold. Showcase your artistic work.',
                'color' => '#FF6B6B',
                'icon' => '🎨',
            ],
            [
                'id' => 'minimal',
                'name' => 'Minimal',
                'description' => 'Elegant simplicity. Let your words shine.',
                'color' => '#1a1a2e',
                'icon' => '✍️',
            ],
        ];

        $this->app->render('dashboard/templates', [
            'portfolio' => $portfolio,
            'templates' => $templates,
        ], 'app');
    }

    public function update(): void
    {
        if (!verify_csrf()) {
            $this->app->session()->flash('error', 'Invalid security token.');
            $this->app->redirect('/dashboard/templates');
            return;
        }

        $user = $this->auth->user();
        $template = $_POST['template'] ?? 'starter';
        $allowed = ['starter', 'developer', 'creative', 'minimal'];

        if (!in_array($template, $allowed)) {
            $template = 'starter';
        }

        $this->app->db()->execute(
            "UPDATE portfolios SET template = ? WHERE user_id = ?",
            [$template, $user['id']]
        );

        $this->app->session()->flash('success', 'Template updated! 🎨');
        $this->app->redirect('/dashboard/templates');
    }
}
