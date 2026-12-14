<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    /** @var array<int, array{method: string, pattern: string, handler: array{0: class-string, 1: string}}> */
    private array $routes = [];

    public function get(string $path, array $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, array $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    public function put(string $path, array $handler): void
    {
        $this->add('PUT', $path, $handler);
    }

    public function delete(string $path, array $handler): void
    {
        $this->add('DELETE', $path, $handler);
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = $this->normalizePath($uri);
        $pathExists = false;

        foreach ($this->routes as $route) {
            if (!preg_match($route['pattern'], $path, $matches)) {
                continue;
            }

            $pathExists = true;
            if ($route['method'] !== $method) {
                continue;
            }


            $params = array_map('intval', array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY));

            [$controllerClass, $action] = $route['handler'];
            (new $controllerClass())->$action(...$params);
            return;
        }

        $pathExists
            ? Response::json(['message' => 'Método no permitido.'], 405)
            : Response::json(['message' => 'Ruta no encontrada.'], 404);
    }

    private function add(string $method, string $path, array $handler): void
    {
        $pattern = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>\d+)', $path) . '$#';

        $this->routes[] = ['method' => $method, 'pattern' => $pattern, 'handler' => $handler];
    }


    private function normalizePath(string $uri): string
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';

        $apiPosition = strpos($path, '/api');
        if ($apiPosition !== false) {
            $path = substr($path, $apiPosition);
        }

        return rtrim($path, '/') ?: '/';
    }
}
