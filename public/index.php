<?php

/**
 * Entry point for the application.
 * This file orchestrates the bootstrapping process, including class autoloading,
 * environment configuration, error handling, and the request-response lifecycle.
 */

use PiamStudio\Light\Core\Router;

/**
 * Registers a PSR-4 compliant autoloader to dynamically map namespaces
 * to the corresponding file paths within the 'src/' directory.
 */
spl_autoload_register(function ($class) {
    $prefix = 'PiamStudio\\Light\\';
    $base_dir = __DIR__ . '/../src/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) require $file;
});

header('Content-Type: application/json');

/**
 * Loads environment variables from the root-level .env file and populates
 * the system environment to provide configuration for database and services.
 */
if (file_exists(__DIR__ . '/../.env')) {
    $lines = file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        list($name, $value) = explode('=', $line, 2);
        putenv(sprintf('%s=%s', trim($name), trim($value)));
    }
}

/**
 * Sets up global error and exception handlers to catch runtime issues
 * and convert them into standardized JSON error responses.
 */
set_exception_handler([\PiamStudio\Light\Core\ErrorHandler::class, 'handleException']);
set_error_handler([\PiamStudio\Light\Core\ErrorHandler::class, 'handleError']);

$router = new Router();

/**
 * Includes the API route definitions, populating the router registry
 * with available endpoints and their mapped handlers.
 */
require_once __DIR__ . '/../routes/api.php';

$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

/**
 * Resolves the current HTTP request through the router and executes
 * the associated middleware stack before dispatching to the target controller.
 */
$route = $router->resolve($method, $uri);

if ($route) {
    foreach ($route['middlewares'] as $middlewareClass) {
        $middleware = new $middlewareClass();
        $middleware->handle();
    }

    $handler = $route['handler'];
    $params = $route['params'];

    $controllerName = $handler[0];
    $methodName = $handler[1];

    $controller = new $controllerName();
    $controller->$methodName($params);
} else {
    throw new \Exception("Route not found", 404);
}
