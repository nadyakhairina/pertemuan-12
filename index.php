<?php

declare(strict_types=1);

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/app/';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});

use App\Controllers\InfoController;
use App\Controllers\LaptopController;
use App\Core\Router;

$router = new Router();

// Route GET
$router->get('/', [LaptopController::class, 'index']);
$router->get('/laptops', [LaptopController::class, 'index']);
$router->get('/laptops/create', [LaptopController::class, 'createForm']);
$router->get('/laptops/edit', [LaptopController::class, 'editForm']);
$router->get('/about', [InfoController::class, 'about']);

// Route POST untuk proses form
$router->post('/laptops/store', [LaptopController::class, 'store']);
$router->post('/laptops/update', [LaptopController::class, 'update']);
$router->post('/laptops/delete', [LaptopController::class, 'destroy']);
$router->post('/laptops/reset', [LaptopController::class, 'resetData']);

$route = (string) ($_GET['route'] ?? '/');
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $route);
