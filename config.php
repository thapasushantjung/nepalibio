<?php
/**
 * Hamrobio — Application Configuration
 * Loads environment from .env file or falls back to Docker env vars.
 */

// Load .env file if it exists
$envFile = __DIR__ . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (str_starts_with(trim($line), '#')) continue;
        if (str_contains($line, '=')) {
            [$key, $value] = explode('=', $line, 2);
            $_ENV[trim($key)] = trim($value);
        }
    }
}

function env(string $key, mixed $default = null): mixed {
    return $_ENV[$key] ?? getenv($key) ?: $default;
}

return [
    // Application
    'app_name'    => env('APP_NAME', 'Hamrobio'),
    'app_url'     => env('APP_URL', 'http://localhost:8080'),
    'app_env'     => env('APP_ENV', 'development'),
    'app_debug'   => env('APP_DEBUG', 'true') === 'true',

    // Database (MySQL)
    'db' => [
        'host'     => env('DB_HOST', 'mysql'),
        'port'     => env('DB_PORT', '3306'),
        'database' => env('DB_NAME', 'hamrobio'),
        'username' => env('DB_USER', 'hamrobio'),
        'password' => env('DB_PASS', 'secret'),
        'charset'  => 'utf8mb4',
    ],

    // Uploads
    'upload_dir'      => __DIR__ . '/public/assets/uploads',
    'upload_max_size' => (int) env('UPLOAD_MAX_SIZE', 10485760), // 10MB
    'allowed_images'  => ['jpg', 'jpeg', 'png', 'webp', 'gif'],
    'allowed_docs'    => ['pdf', 'jpg', 'jpeg', 'png', 'webp'],

    // Session
    'session_lifetime' => (int) env('SESSION_LIFETIME', 7200), // 2 hours

    // Paths
    'base_path'  => __DIR__,
    'views_path' => __DIR__ . '/views',
    'src_path'   => __DIR__ . '/src',
];
