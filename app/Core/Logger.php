<?php

declare(strict_types=1);

namespace App\Core;

/**
 * File logger writing one line per event to storage/logs/app-YYYY-MM-DD.log.
 */
final class Logger
{
    public static function error(string $message, ?\Throwable $e = null): void
    {
        self::write('ERROR', $message, $e);
    }

    public static function info(string $message): void
    {
        self::write('INFO', $message, null);
    }

    private static function write(string $level, string $message, ?\Throwable $e): void
    {
        $dir = dirname(__DIR__, 2) . '/storage/logs';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $line = sprintf(
            "[%s] %s: %s\n",
            gmdate('Y-m-d H:i:s') . ' UTC',
            $level,
            $message
        );
        if ($e !== null) {
            $line .= sprintf(
                "    %s: %s in %s:%d\n    %s\n",
                get_class($e),
                $e->getMessage(),
                $e->getFile(),
                $e->getLine(),
                str_replace("\n", "\n    ", $e->getTraceAsString())
            );
        }
        file_put_contents($dir . '/app-' . gmdate('Y-m-d') . '.log', $line, FILE_APPEND | LOCK_EX);
    }
}
