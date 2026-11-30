<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;

final class ErrorController
{
    public function notFound(): void
    {
        http_response_code(404);
        View::render('errors.404', ['pageTitle' => 'Page not found'], 'public');
    }

    /** @param array<string, mixed>|null $debug */
    public function serverError(?array $debug = null): void
    {
        http_response_code(500);
        View::render('errors.500', ['pageTitle' => 'Server error', 'debug' => $debug], 'public');
    }
}
