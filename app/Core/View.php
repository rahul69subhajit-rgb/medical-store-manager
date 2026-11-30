<?php

declare(strict_types=1);

namespace App\Core;

use Throwable;

/**
 * Renders PHP view files inside optional layouts. Views receive an extracted
 * variables array and must escape all output through the e() helper.
 */
final class View
{
    /**
     * @param array<string, mixed> $data
     */
    public static function render(string $view, array $data = [], ?string $layout = null): void
    {
        $viewFile = dirname(__DIR__, 2) . '/views/' . str_replace('.', '/', $view) . '.php';
        if (!is_file($viewFile)) {
            throw new \RuntimeException('View not found: ' . $view);
        }

        extract($data, EXTR_SKIP);

        ob_start();
        try {
            include $viewFile;
        } catch (Throwable $e) {
            ob_end_clean();
            throw $e;
        }
        $content = (string) ob_get_clean();

        if ($layout !== null) {
            $layoutFile = dirname(__DIR__, 2) . '/views/layouts/' . $layout . '.php';
            include $layoutFile;
            return;
        }

        echo $content;
    }

    /**
     * Renders a view fragment to string, for partials used inside other views.
     *
     * @param array<string, mixed> $data
     */
    public static function partial(string $view, array $data = []): string
    {
        $viewFile = dirname(__DIR__, 2) . '/views/' . str_replace('.', '/', $view) . '.php';
        extract($data, EXTR_SKIP);
        ob_start();
        include $viewFile;
        return (string) ob_get_clean();
    }
}
