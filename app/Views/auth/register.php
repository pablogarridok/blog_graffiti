<?php 
$pageTitle = 'Crear cuenta';
require VIEWS_PATH . '/layouts/header.php'; 
?>

<div class="auth-container">
    <h1>Crear cuenta</h1>
    
    <form method="POST" action="/register" class="auth-form">
        <div class="form-group">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" required>
        </div>
        
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>
        
        <div class="form-group">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required minlength="6">
        </div>
        
        <button type="submit" class="btn btn-primary">Crear cuenta</button>
    </form>
    
    <p>¿Ya tienes cuenta? <a href="/login">Inicia sesión aquí</a></p>
</div>

<?php require VIEWS_PATH . '/layouts/footer.php'; ?>