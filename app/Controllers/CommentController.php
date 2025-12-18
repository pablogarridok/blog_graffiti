<?php

require_once __DIR__ . '/../Models/Comment.php';

class CommentController {
    private Comment $commentModel;
    
    public function __construct() {
        $this->commentModel = new Comment();
    }
    
    /**
     * Crear comentario
     */
    public function create(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /');
            exit;
        }
        
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = 'Debes iniciar sesión para comentar';
            header('Location: /login');
            exit;
        }
        
        $postId = (int)($_POST['post_id'] ?? 0);
        $contenido = trim($_POST['contenido'] ?? '');
        
        if ($postId && $contenido) {
            $this->commentModel->insert($postId, $_SESSION['user_id'], $contenido);
            $_SESSION['success'] = 'Comentario añadido correctamente';
        } else {
            $_SESSION['error'] = 'Error al añadir comentario';
        }
        
        header("Location: /post/$postId");
        exit;
    }
}