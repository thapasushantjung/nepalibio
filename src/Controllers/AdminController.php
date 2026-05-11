<?php

namespace App\Controllers;

use App\Core\App;
use App\Core\Auth;

class AdminController
{
    private App $app;
    private Auth $auth;

    public function __construct(App $app)
    {
        $this->app = $app;
        $this->auth = new Auth($app->session(), $app->db());
    }

    public function users(): void
    {
        $db = $this->app->db();
        $users = $db->fetchAll("
            SELECT u.*, p.template, p.is_published, p.page_views,
                   (SELECT COUNT(*) FROM links WHERE user_id = u.id) as link_count
            FROM users u
            LEFT JOIN portfolios p ON p.user_id = u.id
            ORDER BY u.created_at DESC
        ");

        $totalUsers = count($users);
        $totalViews = array_sum(array_column($users, 'page_views'));

        $this->app->render('admin/users', [
            'users'      => $users,
            'totalUsers' => $totalUsers,
            'totalViews' => $totalViews,
        ], 'app');
    }

    public function tickets(): void
    {
        $db = $this->app->db();
        $status = $_GET['status'] ?? null;

        $sql = "SELECT t.*, u.username as reporter_name, u2.username as against_name
                FROM tickets t
                LEFT JOIN users u ON t.reporter_id = u.id
                LEFT JOIN users u2 ON t.against_id = u2.id";
        $params = [];

        if ($status) {
            $sql .= " WHERE t.status = ?";
            $params[] = $status;
        }

        $sql .= " ORDER BY FIELD(t.status, 'escalated', 'open', 'under_review', 'resolved', 'closed'), t.created_at DESC";
        $tickets = $db->fetchAll($sql, $params);

        $stats = [
            'open'         => $db->fetch("SELECT COUNT(*) as cnt FROM tickets WHERE status = 'open'")['cnt'],
            'escalated'    => $db->fetch("SELECT COUNT(*) as cnt FROM tickets WHERE status = 'escalated'")['cnt'],
            'under_review' => $db->fetch("SELECT COUNT(*) as cnt FROM tickets WHERE status = 'under_review'")['cnt'],
            'resolved'     => $db->fetch("SELECT COUNT(*) as cnt FROM tickets WHERE status = 'resolved'")['cnt'],
        ];

        $this->app->render('admin/tickets', [
            'tickets'       => $tickets,
            'stats'         => $stats,
            'currentStatus' => $status,
        ], 'app');
    }
}
