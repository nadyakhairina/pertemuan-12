<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    /** @var array<string, array<string, callable|array{0: class-string, 1: string}>> */
    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    public function get(string $path, callable|array $handler): void
    {
        $this->routes['GET'][$this->normalize($path)] = $handler;
    }

    public function post(string $path, callable|array $handler): void
    {
        $this->routes['POST'][$this->normalize($path)] = $handler;
    }

    public function dispatch(string $method, string $uri): void
    {
        $httpMethod = strtoupper($method);
        $parsedPath = parse_url($uri, PHP_URL_PATH);
        $path = $this->normalize(is_string($parsedPath) ? $parsedPath : '/');

        // Jika diakses via /index.php/laptops atau /pertemuan-12/index.php
        if (str_contains($path, 'index.php')) {
            $parts = explode('index.php', $path, 2);
            $path = $this->normalize($parts[1] ?? '/');
        }

        $handler = $this->routes[$httpMethod][$path] ?? null;

        if ($handler === null) {
            http_response_code(404);
            echo '<h1>404 - Halaman Tidak Ditemukan</h1>';
            echo '<p>Route: ' . htmlspecialchars($httpMethod . ' ' . $path, ENT_QUOTES, 'UTF-8') . '</p>';
            return;
        }

        if (is_array($handler)) {
            [$controllerClass, $action] = $handler;
            $controller = new $controllerClass();
            $controller->{$action}();
            return;
        }

        $handler();
    }

    private function normalize(string $path): string
    {
        $trimmed = '/' . trim($path, '/');

        return $trimmed === '//' ? '/' : $trimmed;
    }
}
