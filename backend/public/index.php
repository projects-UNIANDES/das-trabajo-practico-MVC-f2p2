<?php

declare(strict_types=1);

/*
 * Front controller: every HTTP request enters here, gets routed to a
 * controller action, and the controller talks to the models.
 */

use App\Controllers\CategoryController;
use App\Controllers\ProductController;
use App\Core\Response;
use App\Core\Router;

define('BASE_PATH', dirname(__DIR__));

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }

    $relativePath = str_replace('\\', '/', substr($class, strlen($prefix)));
    $file = BASE_PATH . '/app/' . $relativePath . '.php';

    if (is_file($file)) {
        require $file;
    }
});

// CORS so the Angular dev server (http://localhost:4200) can call the API.
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$router = new Router();

$router->get('/api/categories', [CategoryController::class, 'index']);

$router->get('/api/products', [ProductController::class, 'index']);
$router->get('/api/products/{id}', [ProductController::class, 'show']);
$router->post('/api/products', [ProductController::class, 'store']);
$router->put('/api/products/{id}', [ProductController::class, 'update']);
$router->delete('/api/products/{id}', [ProductController::class, 'destroy']);

try {
    $router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
} catch (PDOException $e) {
    error_log((string) $e);
    Response::json(['message' => 'Error de base de datos. Revisa config/database.php y que MySQL esté encendido.'], 500);
} catch (Throwable $e) {
    error_log((string) $e);
    Response::json(['message' => 'Error interno del servidor.'], 500);
}
