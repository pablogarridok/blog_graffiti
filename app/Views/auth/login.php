<?php 
$pageTitle = 'Iniciar sesión';
require VIEWS_PATH . '/layouts/header.php'; 
?>

<div class="auth-container">
    <h1>Iniciar sesión</h1>
    
    <form method="POST" action="/login" class="auth-form">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>
        
        <div class="form-group">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required>
        </div>
        
        <button type="submit" class="btn btn-primary">Entrar</button>
    </form>
    
    <p>¿No tienes cuenta? <a href="/register">Regístrate aquí</a></p>
</div>

<?php require VIEWS_PATH . '/layouts/footer.php'; ?>