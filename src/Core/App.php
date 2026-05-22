<?php

namespace App\Core;

/**
 * Application bootstrap — wires together all core services and dispatches requests.
 */
class App
{
    private static ?self $instance = null;
    private array $config;
    private Router $router;
    private Database $db;
    private Session $session;

    public function __construct(array $config)
    {
        $this->config = $config;
        self::$instance = $this;
    }

    public static function getInstance(): self
    {
        return self::$instance;
    }

    public function config(string $key = null): mixed
    {
        if ($key === null) return $this->config;
        $keys = explode('.', $key);
        $value = $this->config;
        foreach ($keys as $k) {
            $value = $value[$k] ?? null;
        }
        return $value;
    }

    public function db(): Database
    {
        return $this->db;
    }

    public function session(): Session
    {
        return $this->session;
    }

    public function router(): Router
    {
        return $this->router;
    }

    public function boot(): void
    {
        // Initialize core services
        $this->db = new Database($this->config['db']);
        
        $appUrl = $this->config['app_url'] ?? 'http://localhost';
        $parsedUrl = parse_url($appUrl);
        $domain = $parsedUrl['host'] ?? null;
        if ($domain && $domain !== 'localhost') {
            $domain = '.' . ltrim($domain, '.');
        } elseif ($domain === 'localhost') {
            // For local development wildcard support, avoid using .localhost
            $domain = '';
        }

        $this->session = new Session($this->config['session_lifetime'] ?? 7200, $domain);
        $this->session->start();
        
        $this->router = new Router($this);

        // Register all routes
        $this->registerRoutes();

        // Dispatch the current request
        $request = new Request();

        $httpHost = $request->host();
        $domain = explode(':', $httpHost)[0]; // Remove port if present
        $appHost = parse_url($this->config['app_url'], PHP_URL_HOST) ?: 'localhost';

        // Check if the request is for a custom domain or subdomain
        if ($domain !== $appHost && $domain !== 'localhost') {
            // Is it a subdomain?
            if (str_ends_with($domain, '.' . $appHost)) {
                $username = substr($domain, 0, -strlen('.' . $appHost));
                $controller = new \App\Controllers\PortfolioController($this);
                $controller->show($username);
                return;
            }

            // Is it a custom domain?
            $customDomain = $this->db->fetch(
                "SELECT u.username FROM custom_domains cd JOIN users u ON cd.user_id = u.id WHERE cd.domain = ?",
                [$domain]
            );

            if ($customDomain) {
                $controller = new \App\Controllers\PortfolioController($this);
                $controller->show($customDomain['username']);
                return;
            }
        }

        $this->router->dispatch($request);
    }

    private function registerRoutes(): void
    {
        $r = $this->router;

        // Public routes
        $r->get('/', function() { $this->render('landing'); });
        $r->get('/u/{username}', ['App\Controllers\PortfolioController', 'show']);
        $r->post('/api/track/{linkId}', ['App\Controllers\PortfolioController', 'trackClick']);

        // Guest-only routes
        $r->get('/login', ['App\Controllers\AuthController', 'showLogin'], ['guest']);
        $r->post('/login', ['App\Controllers\AuthController', 'login'], ['guest']);
        $r->get('/register', ['App\Controllers\AuthController', 'showRegister'], ['guest']);
        $r->post('/register', ['App\Controllers\AuthController', 'register'], ['guest']);

        // Auth-required routes
        $r->post('/logout', ['App\Controllers\AuthController', 'logout'], ['auth']);

        // Dashboard
        $r->get('/dashboard', ['App\Controllers\DashboardController', 'index'], ['auth']);
        $r->get('/dashboard/profile', ['App\Controllers\DashboardController', 'profile'], ['auth']);
        $r->post('/dashboard/profile', ['App\Controllers\DashboardController', 'updateProfile'], ['auth']);
        $r->get('/dashboard/links', ['App\Controllers\DashboardController', 'links'], ['auth']);
        $r->post('/dashboard/links', ['App\Controllers\DashboardController', 'storeLink'], ['auth']);
        $r->post('/dashboard/links/{id}/delete', ['App\Controllers\DashboardController', 'deleteLink'], ['auth']);
        $r->post('/dashboard/links/reorder', ['App\Controllers\DashboardController', 'reorderLinks'], ['auth']);
        $r->get('/dashboard/projects', ['App\Controllers\DashboardController', 'projects'], ['auth']);
        $r->post('/dashboard/projects', ['App\Controllers\DashboardController', 'storeProject'], ['auth']);
        $r->post('/dashboard/projects/{id}/delete', ['App\Controllers\DashboardController', 'deleteProject'], ['auth']);
        $r->get('/dashboard/socials', ['App\Controllers\DashboardController', 'socials'], ['auth']);
        $r->post('/dashboard/socials', ['App\Controllers\DashboardController', 'updateSocials'], ['auth']);
        $r->get('/dashboard/templates', ['App\Controllers\TemplateController', 'index'], ['auth']);
        $r->post('/dashboard/templates', ['App\Controllers\TemplateController', 'update'], ['auth']);
        $r->get('/dashboard/domain', ['App\Controllers\DomainController', 'settings'], ['auth']);
        $r->post('/dashboard/domain', ['App\Controllers\DomainController', 'update'], ['auth']);
        $r->get('/dashboard/payments', ['App\Controllers\DashboardController', 'payments'], ['auth']);
        $r->post('/dashboard/payments', ['App\Controllers\DashboardController', 'updatePayments'], ['auth']);

        // Tickets
        $r->get('/dashboard/tickets', ['App\Controllers\TicketController', 'index'], ['auth']);
        $r->get('/dashboard/tickets/create', ['App\Controllers\TicketController', 'create'], ['auth']);
        $r->post('/dashboard/tickets', ['App\Controllers\TicketController', 'store'], ['auth']);
        $r->get('/dashboard/tickets/{uid}', ['App\Controllers\TicketController', 'show'], ['auth']);
        $r->post('/dashboard/tickets/{uid}/reply', ['App\Controllers\TicketController', 'reply'], ['auth']);

        // Messages
        $r->get('/dashboard/messages', ['App\Controllers\MessageController', 'inbox'], ['auth']);
        $r->get('/dashboard/messages/start', ['App\Controllers\MessageController', 'startConversation'], ['auth']);
        $r->get('/dashboard/messages/{id}', ['App\Controllers\MessageController', 'chat'], ['auth']);
        $r->post('/dashboard/messages/{id}', ['App\Controllers\MessageController', 'send'], ['auth']);
        $r->get('/api/messages/{id}/poll', ['App\Controllers\MessageController', 'pollNew'], ['auth']);
        $r->get('/api/messages/unread', ['App\Controllers\MessageController', 'unreadCount'], ['auth']);

        // Admin
        $r->get('/admin/users', ['App\Controllers\AdminController', 'users'], ['admin']);
        $r->post('/admin/tickets/{uid}/status', ['App\Controllers\TicketController', 'updateStatus'], ['admin']);
        $r->get('/admin/tickets', ['App\Controllers\AdminController', 'tickets'], ['admin']);
    }

    public function render(string $view, array $data = [], string $layout = null): void
    {
        extract($data);
        $app = $this;
        $auth = new Auth($this->session, $this->db);
        $currentUser = $auth->user();
        $flash = $this->session->getFlash();

        // Get unread message count for navbar badge
        $unreadMessages = 0;
        if ($currentUser) {
            $unreadMessages = $this->db->fetch(
                "SELECT COUNT(*) as cnt FROM messages m
                 JOIN conversations c ON m.conversation_id = c.id
                 WHERE m.is_read = 0 AND m.sender_id != ?
                 AND (c.user_a = ? OR c.user_b = ?)",
                [$currentUser['id'], $currentUser['id'], $currentUser['id']]
            )['cnt'] ?? 0;

            // Count open tickets for badge
            $openTickets = $this->db->fetch(
                "SELECT COUNT(*) as cnt FROM tickets WHERE (reporter_id = ? OR against_id = ?) AND status IN ('open','under_review','escalated')",
                [$currentUser['id'], $currentUser['id']]
            )['cnt'] ?? 0;
        }

        ob_start();
        $viewFile = $this->config['views_path'] . '/' . str_replace('.', '/', $view) . '.php';
        if (file_exists($viewFile)) {
            require $viewFile;
        }
        $content = ob_get_clean();

        if ($layout) {
            $layoutFile = $this->config['views_path'] . '/layouts/' . $layout . '.php';
            if (file_exists($layoutFile)) {
                require $layoutFile;
                return;
            }
        }

        echo $content;
    }

    public function redirect(string $path, int $status = 302): void
    {
        header("Location: {$path}", true, $status);
        exit;
    }

    public function json(mixed $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    public function abort(int $code = 404): void
    {
        http_response_code($code);
        echo "<h1>{$code} — Not Found</h1>";
        exit;
    }
}
