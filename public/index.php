<?php
/**
 * Hamrobio — Front Controller
 * All requests are routed through this file.
 */

declare(strict_types=1);

// Error reporting based on environment
error_reporting(E_ALL);

// PSR-4-style autoloader (no Composer)
spl_autoload_register(function (string $class): void {
    // Namespace prefix → base directory
    $prefix = 'App\\';
    $baseDir = dirname(__DIR__) . '/src/';

    // Does the class use the namespace prefix?
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    // Get relative class name and convert to file path
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

// Load configuration
$config = require dirname(__DIR__) . '/config.php';

// Set error display based on debug mode
ini_set('display_errors', $config['app_debug'] ? '1' : '0');

// Load helpers
require dirname(__DIR__) . '/src/Helpers/csrf.php';
require dirname(__DIR__) . '/src/Helpers/nepali.php';
require dirname(__DIR__) . '/src/Helpers/upload.php';

// Boot the application
$app = new App\Core\App($config);
$app->boot();
