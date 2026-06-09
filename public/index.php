<?php
/**
 * Front Controller – Entry point for all requests
 * Sets up constants, autoloads classes, and dispatches routes.
 */

// ── 1. Define root path ───────────────────────────────────────────
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH',  ROOT_PATH . '/app');

// ── 2. Load configuration ─────────────────────────────────────────
$appConfig = require ROOT_PATH . '/config/app.php';

// ── 3. Error handling ─────────────────────────────────────────────
if ($appConfig['debug']) {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}

// ── 4. Autoloader ─────────────────────────────────────────────────
spl_autoload_register(function (string $className): void {
    $searchDirs = [
        APP_PATH . '/models/',
        APP_PATH . '/controllers/',
        APP_PATH . '/services/',
    ];
    foreach ($searchDirs as $dir) {
        $file = $dir . $className . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// ── 5. Routing ────────────────────────────────────────────────────
$routes = require ROOT_PATH . '/config/routes.php';

// Get the URL path (strip base path if running in subdirectory)
$requestUri    = $_SERVER['REQUEST_URI'] ?? '/';
$scriptDir     = dirname(dirname($_SERVER['SCRIPT_NAME']));  // e.g. /project-ss
$path          = str_replace($scriptDir, '', parse_url($requestUri, PHP_URL_PATH));
$path          = '/' . trim($path, '/');
if ($path === '/') { $path = '/'; }

$method        = $_SERVER['REQUEST_METHOD'];
$routeKey      = "{$method} {$path}";

// Match route
if (isset($routes[$routeKey])) {
    [$controllerClass, $action] = $routes[$routeKey];
    $controller = new $controllerClass();
    $controller->$action();
} else {
    // 404
    http_response_code(404);
    $title       = '404 – Page Not Found';
    $description = 'The requested page does not exist.';
    $content     = APP_PATH . '/views/errors/404.php';
    // Fallback: redirect to home
    header('Location: ' . $scriptDir . '/');
    exit;
}
