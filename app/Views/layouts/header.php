<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? APP_NAME ?></title>
    <link rel="stylesheet" href="/css/styles.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <h1><a href="/"><?= APP_NAME ?></a></h1>
            <nav>
                <a href="/">Inicio</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span>Hola, <?= htmlspecialchars($_SESSION['nombre']) ?></span>
                    <a href="/logout">Cerrar sesión</a>
                <?php else: ?>
                    <a href="/login">Iniciar sesión</a>
                    <a href="/register">Registro</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($_SESSION['error']) ?>
            <?php unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($_SESSION['success']) ?>
            <?php unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>
    
    <main class="container">