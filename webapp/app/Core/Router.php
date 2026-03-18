<?php
declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, string $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, string $handler): void
    {
        $this->routes['POST'][$path] = $handler;
    }

    public function dispatch(string $uri, string $method): void
    {
        // Strip query string
        $path = parse_url($uri, PHP_URL_PATH);
        $path = rtrim($path, '/') ?: '/';

        $handler = $this->routes[$method][$path] ?? null;

        if (!$handler) {
            http_response_code(404);
            echo '<h1>404 Not Found</h1>';
            return;
        }

        [$controllerName, $action] = explode('@', $handler);
        $class = "App\\Controllers\\{$controllerName}";

        if (!class_exists($class)) {
            http_response_code(500);
            echo "<h1>Controller {$class} not found</h1>";
            return;
        }

        $controller = new $class();
        $controller->$action();
    }
}
