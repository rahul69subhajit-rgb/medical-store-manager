<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Small path based router supporting {param} placeholders and per-route
 * middleware callables.
 */
final class Router
{
    /** @var array<string, array<string, array{handler: array{0: class-string, 1: string}, middleware: array<callable>}>> */
    private array $routes = [];

    private string $fallback = '';

    public function get(string $path, array $handler, callable ...$middleware): void
    {
        $this->map('GET', $path, $handler, $middleware);
    }

    public function post(string $path, array $handler, callable ...$middleware): void
    {
        $this->map('POST', $path, $handler, $middleware);
    }

    public function setFallback(string $handler): void
    {
        $this->fallback = $handler;
    }

    private function map(string $method, string $path, array $handler, array $middleware): void
    {
        $path = '/' . trim($path, '/');
        $this->routes[$method][$path] = ['handler' => $handler, 'middleware' => $middleware];
    }

    /**
     * Dispatches the current request. Returns true when a route matched.
     */
    public function dispatch(string $method, string $uri): bool
    {
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';
        $base = Session::basePath();
        if ($base !== '') {
            if ($path === $base) {
                $path = '/';
            } elseif (str_starts_with($path, $base . '/')) {
                $path = substr($path, strlen($base));
            }
        }
        $path = '/' . trim($path, '/');
        if ($path !== '/') {
            $path = rtrim($path, '/');
        }

        foreach ($this->routes[$method] ?? [] as $route => $routeDef) {
            $params = $this->matchRoute($route, $path);
            if ($params === null) {
                continue;
            }
            foreach ($routeDef['middleware'] as $middleware) {
                $middleware();
            }
            $this->invoke($routeDef['handler'], $params);
            return true;
        }

        if ($this->fallback !== '') {
            [$class, $action] = explode('@', $this->fallback);
            (new $class())->$action();
            return true;
        }

        return false;
    }

    /**
     * @return array<string, string>|null
     */
    private function matchRoute(string $route, string $path): ?array
    {
        $routeParts = explode('/', trim($route, '/'));
        $pathParts = explode('/', trim($path, '/'));
        if (count($routeParts) !== count($pathParts)) {
            return null;
        }

        $params = [];
        foreach ($routeParts as $i => $routePart) {
            if (preg_match('/^\{([a-zA-Z_]+)\}$/', $routePart, $m) === 1) {
                $params[$m[1]] = urldecode($pathParts[$i]);
                continue;
            }
            if ($routePart !== $pathParts[$i]) {
                return null;
            }
        }
        return $params;
    }

    /**
     * @param array{0: class-string, 1: string} $handler
     * @param array<string, string> $params
     */
    private function invoke(array $handler, array $params): void
    {
        [$class, $action] = $handler;
        $controller = new $class();
        $controller->$action(...array_values($params));
    }
}
