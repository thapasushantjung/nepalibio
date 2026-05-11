<?php

namespace App\Controllers;

use App\Core\App;
use App\Core\Auth;
use App\Core\Validator;

class DashboardController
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
        $db = $this->app->db();

        $portfolio = $db->fetch("SELECT * FROM portfolios WHERE user_id = ?", [$user['id']]);
        $totalClicks = $db->fetch("SELECT COALESCE(SUM(click_count),0) as total FROM links WHERE user_id = ?", [$user['id']])['total'];
        $totalLinks = $db->fetch("SELECT COUNT(*) as cnt FROM links WHERE user_id = ?", [$user['id']])['cnt'];
        $totalProjects = $db->fetch("SELECT COUNT(*) as cnt FROM projects WHERE user_id = ?", [$user['id']])['cnt'];

        $this->app->render('dashboard/index', [
            'portfolio'     => $portfolio,
            'totalClicks'   => $totalClicks,
            'totalLinks'    => $totalLinks,
            'totalProjects' => $totalProjects,
            'pageViews'     => $portfolio['page_views'] ?? 0,
        ], 'app');
    }

    public function profile(): void
    {
        $user = $this->auth->user();
        $portfolio = $this->app->db()->fetch("SELECT * FROM portfolios WHERE user_id = ?", [$user['id']]);

        $this->app->render('dashboard/profile', [
            'portfolio' => $portfolio,
        ], 'app');
    }

    public function updateProfile(): void
    {
        if (!verify_csrf()) {
            $this->app->session()->flash('error', 'Invalid security token.');
            $this->app->redirect('/dashboard/profile');
            return;
        }

        $user = $this->auth->user();
        $db = $this->app->db();

        // Handle avatar upload
        $avatarUrl = null;
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $avatarUrl = handleUpload('avatar', $user['id'], 'images');
        }

        $updates = [
            'headline'      => trim($_POST['headline'] ?? ''),
            'bio'           => trim($_POST['bio'] ?? ''),
            'location'      => trim($_POST['location'] ?? ''),
            'contact_email' => trim($_POST['contact_email'] ?? ''),
            'contact_phone' => trim($_POST['contact_phone'] ?? ''),
            'accent_color'  => $_POST['accent_color'] ?? '#6C63FF',
            'is_published'  => isset($_POST['is_published']) ? 1 : 0,
        ];

        $sql = "UPDATE portfolios SET headline=?, bio=?, location=?, contact_email=?, contact_phone=?, accent_color=?, is_published=?";
        $params = array_values($updates);

        if ($avatarUrl) {
            $sql .= ", avatar_url=?";
            $params[] = $avatarUrl;
        }

        $sql .= " WHERE user_id=?";
        $params[] = $user['id'];

        $db->execute($sql, $params);

        // Update user's full name
        $fullName = trim($_POST['full_name'] ?? '');
        if ($fullName) {
            $db->execute("UPDATE users SET full_name=? WHERE id=?", [$fullName, $user['id']]);
        }

        $this->app->session()->flash('success', 'Profile updated successfully! ✨');
        $this->app->redirect('/dashboard/profile');
    }

    public function links(): void
    {
        $user = $this->auth->user();
        $links = $this->app->db()->fetchAll(
            "SELECT * FROM links WHERE user_id = ? ORDER BY sort_order ASC",
            [$user['id']]
        );

        $this->app->render('dashboard/links', ['links' => $links], 'app');
    }

    public function storeLink(): void
    {
        if (!verify_csrf()) {
            $this->app->session()->flash('error', 'Invalid security token.');
            $this->app->redirect('/dashboard/links');
            return;
        }

        $user = $this->auth->user();
        $title = trim($_POST['title'] ?? '');
        $url = trim($_POST['url'] ?? '');
        $icon = trim($_POST['icon'] ?? 'link');

        if (!$title || !$url) {
            $this->app->session()->flash('error', 'Title and URL are required.');
            $this->app->redirect('/dashboard/links');
            return;
        }

        // Get next sort order
        $maxOrder = $this->app->db()->fetch(
            "SELECT COALESCE(MAX(sort_order),0) as max_order FROM links WHERE user_id = ?",
            [$user['id']]
        )['max_order'];

        $this->app->db()->execute(
            "INSERT INTO links (user_id, title, url, icon, sort_order) VALUES (?, ?, ?, ?, ?)",
            [$user['id'], $title, $url, $icon, $maxOrder + 1]
        );

        $this->app->session()->flash('success', 'Link added! 🔗');
        $this->app->redirect('/dashboard/links');
    }

    public function deleteLink(string $id): void
    {
        if (!verify_csrf()) {
            $this->app->session()->flash('error', 'Invalid security token.');
            $this->app->redirect('/dashboard/links');
            return;
        }

        $user = $this->auth->user();
        $this->app->db()->execute(
            "DELETE FROM links WHERE id = ? AND user_id = ?",
            [$id, $user['id']]
        );

        $this->app->session()->flash('success', 'Link removed.');
        $this->app->redirect('/dashboard/links');
    }

    public function reorderLinks(): void
    {
        $user = $this->auth->user();
        $input = json_decode(file_get_contents('php://input'), true);
        $order = $input['order'] ?? [];

        foreach ($order as $index => $linkId) {
            $this->app->db()->execute(
                "UPDATE links SET sort_order = ? WHERE id = ? AND user_id = ?",
                [$index, $linkId, $user['id']]
            );
        }

        $this->app->json(['success' => true]);
    }

    public function projects(): void
    {
        $user = $this->auth->user();
        $projects = $this->app->db()->fetchAll(
            "SELECT * FROM projects WHERE user_id = ? ORDER BY sort_order ASC",
            [$user['id']]
        );

        $this->app->render('dashboard/projects', ['projects' => $projects], 'app');
    }

    public function storeProject(): void
    {
        if (!verify_csrf()) {
            $this->app->session()->flash('error', 'Invalid security token.');
            $this->app->redirect('/dashboard/projects');
            return;
        }

        $user = $this->auth->user();
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $projectUrl = trim($_POST['project_url'] ?? '');
        $techStack = trim($_POST['tech_stack'] ?? '');

        if (!$title) {
            $this->app->session()->flash('error', 'Project title is required.');
            $this->app->redirect('/dashboard/projects');
            return;
        }

        // Handle image upload
        $imageUrl = handleUpload('image', $user['id'], 'images');

        $maxOrder = $this->app->db()->fetch(
            "SELECT COALESCE(MAX(sort_order),0) as max_order FROM projects WHERE user_id = ?",
            [$user['id']]
        )['max_order'];

        $this->app->db()->execute(
            "INSERT INTO projects (user_id, title, description, image_url, project_url, tech_stack, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?)",
            [$user['id'], $title, $description, $imageUrl, $projectUrl, $techStack, $maxOrder + 1]
        );

        $this->app->session()->flash('success', 'Project added! 🚀');
        $this->app->redirect('/dashboard/projects');
    }

    public function deleteProject(string $id): void
    {
        if (!verify_csrf()) {
            $this->app->session()->flash('error', 'Invalid security token.');
            $this->app->redirect('/dashboard/projects');
            return;
        }

        $user = $this->auth->user();
        $this->app->db()->execute(
            "DELETE FROM projects WHERE id = ? AND user_id = ?",
            [$id, $user['id']]
        );

        $this->app->session()->flash('success', 'Project removed.');
        $this->app->redirect('/dashboard/projects');
    }

    public function socials(): void
    {
        $user = $this->auth->user();
        $socials = $this->app->db()->fetchAll(
            "SELECT * FROM social_links WHERE user_id = ? ORDER BY sort_order ASC",
            [$user['id']]
        );

        $platforms = ['facebook', 'instagram', 'tiktok', 'youtube', 'github', 'linkedin', 'twitter', 'viber', 'whatsapp'];

        $this->app->render('dashboard/socials', [
            'socials'   => $socials,
            'platforms' => $platforms,
        ], 'app');
    }

    public function updateSocials(): void
    {
        if (!verify_csrf()) {
            $this->app->session()->flash('error', 'Invalid security token.');
            $this->app->redirect('/dashboard/socials');
            return;
        }

        $user = $this->auth->user();
        $db = $this->app->db();

        // Delete existing
        $db->execute("DELETE FROM social_links WHERE user_id = ?", [$user['id']]);

        // Insert new
        $platforms = $_POST['platform'] ?? [];
        $urls = $_POST['social_url'] ?? [];

        $order = 0;
        foreach ($platforms as $i => $platform) {
            $url = trim($urls[$i] ?? '');
            if ($platform && $url) {
                $db->execute(
                    "INSERT INTO social_links (user_id, platform, url, sort_order) VALUES (?, ?, ?, ?)",
                    [$user['id'], $platform, $url, $order++]
                );
            }
        }

        $this->app->session()->flash('success', 'Social links updated! 📱');
        $this->app->redirect('/dashboard/socials');
    }
    public function payments(): void
    {
        $user = $this->auth->user();
        $portfolio = $this->app->db()->fetch("SELECT * FROM portfolios WHERE user_id = ?", [$user['id']]);

        $this->app->render('dashboard/payments', [
            'portfolio' => $portfolio,
        ], 'app');
    }

    public function updatePayments(): void
    {
        if (!verify_csrf()) {
            $this->app->session()->flash('error', 'Invalid security token.');
            $this->app->redirect('/dashboard/payments');
            return;
        }

        $user = $this->auth->user();
        $db = $this->app->db();
        $portfolio = $db->fetch("SELECT * FROM portfolios WHERE user_id = ?", [$user['id']]);

        $updates = [
            'esewa_id'  => trim($_POST['esewa_id'] ?? ''),
            'khalti_id' => trim($_POST['khalti_id'] ?? ''),
        ];

        // Handle eSewa QR upload
        if (isset($_FILES['esewa_qr']) && $_FILES['esewa_qr']['error'] === UPLOAD_ERR_OK) {
            $updates['esewa_qr_url'] = handleUpload('esewa_qr', $user['id'], 'images');
        } elseif (isset($_POST['remove_esewa_qr']) && $_POST['remove_esewa_qr'] == '1') {
            $updates['esewa_qr_url'] = null;
        } else {
            $updates['esewa_qr_url'] = $portfolio['esewa_qr_url'] ?? null;
        }

        // Handle Khalti QR upload
        if (isset($_FILES['khalti_qr']) && $_FILES['khalti_qr']['error'] === UPLOAD_ERR_OK) {
            $updates['khalti_qr_url'] = handleUpload('khalti_qr', $user['id'], 'images');
        } elseif (isset($_POST['remove_khalti_qr']) && $_POST['remove_khalti_qr'] == '1') {
            $updates['khalti_qr_url'] = null;
        } else {
            $updates['khalti_qr_url'] = $portfolio['khalti_qr_url'] ?? null;
        }

        $db->execute(
            "UPDATE portfolios SET esewa_id=?, khalti_id=?, esewa_qr_url=?, khalti_qr_url=? WHERE user_id=?",
            [$updates['esewa_id'], $updates['khalti_id'], $updates['esewa_qr_url'], $updates['khalti_qr_url'], $user['id']]
        );

        $this->app->session()->flash('success', 'Payment options updated! 💸');
        $this->app->redirect('/dashboard/payments');
    }
}
