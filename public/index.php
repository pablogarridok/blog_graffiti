<?php

// Cargar configuración
require_once __DIR__ . '/../config/config.php';

// Cargar controladores
require_once __DIR__ . '/../app/Controllers/PostController.php';
require_once __DIR__ . '/../app/Controllers/UserController.php';
require_once __DIR__ . '/../app/Controllers/CommentController.php';

// Obtener la ruta solicitada
$requestUri = $_SERVER['REQUEST_URI'];
$requestUri = strtok($requestUri, '?'); // Eliminar query string
$requestUri = rtrim($requestUri, '/'); // Eliminar trailing slash
$requestUri = $requestUri ?: '/'; // Si está vacío, es la raíz

// Router simple
switch (true) {
    // Ruta principal
    case $requestUri === '/':
        $controller = new PostController();
        $controller->index();
        break;
    
    // Detalle de post: /post/1, /post/2, etc.
    case preg_match('/^\/post\/(\d+)$/', $requestUri, $matches):
        $controller = new PostController();
        $controller->show((int)$matches[1]);
        break;
    
    // Login
    case $requestUri === '/login':
        $controller = new UserController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->login();
        } else {
            $controller->showLogin();
        }
        break;
    
    // Register
    case $requestUri === '/register':
        $controller = new UserController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->register();
        } else {
            $controller->showRegister();
        }
        break;
    
    // Logout
    case $requestUri === '/logout':
        $controller = new UserController();
        $controller->logout();
        break;
    
    // Crear comentario
    case $requestUri === '/comment/create':
        $controller = new CommentController();
        $controller->create();
        break;
    
    // 404 Not Found
    default:
        http_response_code(404);
        echo "<h1>404 - Página no encontrada</h1>";
        break;
}