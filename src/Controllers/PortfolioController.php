<?php

namespace App\Controllers;

use App\Core\App;
use App\Core\Auth;

class PortfolioController
{
    private App $app;

    public function __construct(App $app)
    {
        $this->app = $app;
    }

    public function show(string $username): void
    {
        $db = $this->app->db();

        // Find user
        $user = $db->fetch("SELECT * FROM users WHERE username = ?", [$username]);
        if (!$user) {
            $this->app->abort(404);
            return;
        }

        // Get portfolio
        $portfolio = $db->fetch("SELECT * FROM portfolios WHERE user_id = ?", [$user['id']]);
        if (!$portfolio || !$portfolio['is_published']) {
            $this->app->abort(404);
            return;
        }

        // Increment page views
        $db->execute("UPDATE portfolios SET page_views = page_views + 1 WHERE user_id = ?", [$user['id']]);

        // Get links, projects, socials
        $links = $db->fetchAll("SELECT * FROM links WHERE user_id = ? AND is_active = 1 ORDER BY sort_order", [$user['id']]);
        $projects = $db->fetchAll("SELECT * FROM projects WHERE user_id = ? ORDER BY sort_order", [$user['id']]);
        $socials = $db->fetchAll("SELECT * FROM social_links WHERE user_id = ? ORDER BY sort_order", [$user['id']]);

        $template = $portfolio['template'] ?? 'starter';

        $this->app->render('portfolio/' . $template, [
            'user'      => $user,
            'portfolio' => $portfolio,
            'links'     => $links,
            'projects'  => $projects,
            'socials'   => $socials,
        ]);
    }

    public function trackClick(string $linkId): void
    {
        $this->app->db()->execute(
            "UPDATE links SET click_count = click_count + 1 WHERE id = ?",
            [$linkId]
        );

        $this->app->json(['success' => true]);
    }
}
