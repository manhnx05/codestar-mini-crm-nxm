<?php
declare(strict_types=1);

namespace App\Support;

final class Router
{
    private array $routes = [];

    public function add(string $method, string $path, string $target, array $middleware = []): void
    {
        $this->routes[strtoupper($method) . ' ' . $path] = [$target, $middleware];
    }

    public function dispatch(array $controllers): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $normalizedPath = rtrim($path, '/') ?: '/';
        $route = $this->routes[$method . ' ' . $normalizedPath] ?? null;
        if ($route === null) {
            http_response_code(404);
            echo '404 - Không tìm thấy trang';
            return;
        }

        [$target, $middleware] = $route;
        [$controllerName, $action] = explode('@', $target, 2);
        if (!isset($controllers[$controllerName]) || !is_callable([$controllers[$controllerName], $action])) {
            throw new \RuntimeException('Route controller action is not available.');
        }

        $next = static fn (): mixed => $controllers[$controllerName]->{$action}();
        foreach (array_reverse($middleware) as $middlewareClass) {
            $instance = new $middlewareClass();
            $previous = $next;
            $next = static fn (): mixed => $instance->handle($previous);
        }
        $next();
    }
}
