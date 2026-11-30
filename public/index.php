<?php

declare(strict_types=1);

/**
 * Front controller. All HTTP requests enter through this file.
 */

use App\Core\Database;
use App\Core\Env;
use App\Core\Logger;
use App\Core\Router;
use App\Core\Session;
use App\Core\View;

define('APP_ROOT', dirname(__DIR__));

require APP_ROOT . '/app/Core/Env.php';
require APP_ROOT . '/app/Core/Logger.php';
require APP_ROOT . '/app/Core/Database.php';
require APP_ROOT . '/app/Core/Router.php';
require APP_ROOT . '/app/Core/Session.php';
require APP_ROOT . '/app/Core/Csrf.php';
require APP_ROOT . '/app/Core/Flash.php';
require APP_ROOT . '/app/Core/Auth.php';
require APP_ROOT . '/app/Core/RateLimiter.php';
require APP_ROOT . '/app/Core/OldInput.php';
require APP_ROOT . '/app/Core/View.php';
require APP_ROOT . '/app/Helpers/functions.php';

spl_autoload_register(static function (string $class): void {
    if (!str_starts_with($class, 'App\\')) {
        return;
    }
    $relative = str_replace('\\', '/', substr($class, 4));
    $file = APP_ROOT . '/app/' . $relative . '.php';
    if (is_file($file)) {
        require $file;
    }
});

Env::load(APP_ROOT . '/.env');

$isProduction = Env::get('APP_ENV', 'local') === 'production';
ini_set('display_errors', $isProduction ? '0' : '1');
ini_set('log_errors', '1');
error_reporting(E_ALL);
date_default_timezone_set('UTC');

set_exception_handler(static function (Throwable $e) use ($isProduction): void {
    Logger::error('Unhandled exception', $e);
    http_response_code(500);
    if ($isProduction) {
        View::render('errors.500', ['pageTitle' => 'Server error']);
    } else {
        View::render('errors.500', [
            'pageTitle' => 'Server error',
            'debug' => [
                'message' => $e->getMessage(),
                'file' => $e->getFile() . ':' . $e->getLine(),
            ],
        ]);
    }
});

set_error_handler(static function (int $severity, string $message, string $file, int $line): bool {
    if (!(error_reporting() & $severity)) {
        return false;
    }
    throw new ErrorException($message, 0, $severity, $file, $line);
});

Session::start();

$router = new Router();
(require APP_ROOT . '/app/routes.php')($router);

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uri = $_SERVER['REQUEST_URI'] ?? '/';

try {
    $matched = $router->dispatch($method, $uri);
    if (!$matched) {
        http_response_code(404);
        View::render('errors.404', ['pageTitle' => 'Page not found']);
    }
} catch (PDOException $e) {
    Logger::error('Database error', $e);
    http_response_code(500);
    View::render('errors.500', [
        'pageTitle' => 'Server error',
        'debug' => $isProduction ? null : ['message' => 'Database error: ' . $e->getMessage()],
    ]);
}
