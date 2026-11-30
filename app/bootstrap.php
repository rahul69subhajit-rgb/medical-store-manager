<?php

declare(strict_types=1);

/**
 * Shared bootstrap for web and CLI entry points. Loads Core classes, the
 * helper functions, the .env file and error handling.
 */

use App\Core\Env;
use App\Core\Logger;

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
