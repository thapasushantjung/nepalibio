<?php

namespace App\Core;

/**
 * Simple regex-based router with middleware support.
 */
class Router
{
    private array $routes = [];
    private App $app;

    public function __construct(App $app)
    {
        $this->app = $app;
    }

    public function get(string $uri, callable|array $handler, array $middleware = []): void
    {
        $this->addRoute('GET', $uri, $handler, $middleware);
    }

    public function post(string $uri, callable|array $handler, array $middleware = []): void
    {
        $this->addRoute('POST', $uri, $handler, $middleware);
    }

    private function addRoute(string $method, string $uri, callable|array $handler, array $middleware): void
    {
        // Convert URI pattern to regex: /u/{username} → /u/(?P<username>[^/]+)
        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $uri);
        $pattern = '#^' . $pattern . '$#';

        $this->routes[] = [
            'method'     => $method,
            'pattern'    => $pattern,
            'handler'    => $handler,
            'middleware'  => $middleware,
        ];
    }

    public function dispatch(Request $request): void
    {
        $method = $request->method();
        $uri = $request->uri();

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) continue;

            if (preg_match($route['pattern'], $uri, $matches)) {
                // Extract named parameters
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                // Run middleware checks
                if (!$this->runMiddleware($route['middleware'])) {
                    return;
                }

                // Execute handler
                $handler = $route['handler'];
                if (is_callable($handler) && !is_array($handler)) {
                    call_user_func_array($handler, $params);
                } elseif (is_array($handler)) {
                    [$class, $method] = $handler;
                    $controller = new $class($this->app);
                    call_user_func_array([$controller, $method], $params);
                }
                return;
            }
        }

        // No route matched
        $this->app->abort(404);
    }

    private function runMiddleware(array $middleware): bool
    {
        $auth = new Auth($this->app->session(), $this->app->db());

        foreach ($middleware as $mw) {
            switch ($mw) {
                case 'auth':
                    if (!$auth->check()) {
                        $this->app->session()->flash('error', 'Please login to continue.');
                        $this->app->redirect('/login');
                        return false;
                    }
                    break;

                case 'guest':
                    if ($auth->check()) {
                        $redirect = $_GET['redirect'] ?? '/dashboard';
                        if (!str_starts_with($redirect, '/') || str_starts_with($redirect, '//')) {
                            $redirect = '/dashboard';
                        }
                        $this->app->redirect($redirect);
                        return false;
                    }
                    break;

                case 'admin':
                    if (!$auth->check() || !$auth->isAdmin()) {
                        $this->app->abort(403);
                        return false;
                    }
                    break;
            }
        }

        return true;
    }
}
