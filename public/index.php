<?php

declare(strict_types=1);

/**
 * Front controller. All HTTP requests enter through this file.
 */

use App\Core\Env;
use App\Core\Logger;
use App\Core\Router;
use App\Core\Session;
use App\Core\View;

require dirname(__DIR__) . '/app/bootstrap.php';

$isProduction = Env::get('APP_ENV', 'local') === 'production';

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
