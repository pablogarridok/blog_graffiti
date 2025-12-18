<?php

require_once __DIR__ . '/../Models/User.php';

class UserController {
    private User $userModel;
    
    public function __construct() {
        $this->userModel = new User();
    }
    
    /**
     * Mostrar formulario de login
     */
    public function showLogin(): void {
        if (isset($_SESSION['user_id'])) {
            header('Location: /');
            exit;
        }
        
        require VIEWS_PATH . '/auth/login.php';
    }
    
    /**
     * Procesar login
     */
    public function login(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /login');
            exit;
        }
        
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        
        $user = $this->userModel->login($email, $password);
        
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nombre'] = $user['nombre'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['rol'] = $user['rol'];
            
            header('Location: /');
            exit;
        }
        
        $_SESSION['error'] = 'Credenciales incorrectas';
        header('Location: /login');
        exit;
    }
    
    /**
     * Mostrar formulario de registro
     */
    public function showRegister(): void {
        if (isset($_SESSION['user_id'])) {
            header('Location: /');
            exit;
        }
        
        require VIEWS_PATH . '/auth/register.php';
    }
    
    /**
     * Procesar registro
     */
    public function register(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /register');
            exit;
        }
        
        $nombre = trim($_POST['nombre'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        
        // Validaciones básicas
        if (empty($nombre) || empty($email) || empty($password)) {
            $_SESSION['error'] = 'Todos los campos son obligatorios';
            header('Location: /register');
            exit;
        }
        
        if ($this->userModel->findByEmail($email)) {
            $_SESSION['error'] = 'El email ya está registrado';
            header('Location: /register');
            exit;
        }
        
        if ($this->userModel->insert($nombre, $email, $password)) {
            $_SESSION['success'] = 'Cuenta creada correctamente. Ya puedes iniciar sesión.';
            header('Location: /login');
            exit;
        }
        
        $_SESSION['error'] = 'Error al crear la cuenta';
        header('Location: /register');
        exit;
    }
    
    /**
     * Cerrar sesión
     */
    public function logout(): void {
        session_destroy();
        header('Location: /');
        exit;
    }
}