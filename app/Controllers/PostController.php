<?php

require_once __DIR__ . '/../Models/Post.php';
require_once __DIR__ . '/../Models/Comment.php';
require_once __DIR__ . '/../Models/Category.php';

class PostController {
    private Post $postModel;
    private Comment $commentModel;
    private Category $categoryModel;
    
    public function __construct() {
        $this->postModel = new Post();
        $this->commentModel = new Comment();
        $this->categoryModel = new Category();
    }
    
    /**
     * Mostrar página principal con lista de posts
     */
    public function index(): void {
        $posts = $this->postModel->getAll();
        $categories = $this->categoryModel->getAll();
        
        require VIEWS_PATH . '/home.php';
    }
    
    /**
     * Mostrar detalle de un post
     */
    public function show(int $id): void {
        $post = $this->postModel->findById($id);
        
        if (!$post) {
            http_response_code(404);
            echo "Post no encontrado";
            return;
        }
        
        $comments = $this->commentModel->getByPostId($id);
        
        require VIEWS_PATH . '/post/detail.php';
    }
    
    /**
     * Crear comentario en un post
     */
    public function addComment(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /');
            exit;
        }
        
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        
        $postId = (int)($_POST['post_id'] ?? 0);
        $contenido = trim($_POST['contenido'] ?? '');
        
        if ($postId && $contenido) {
            $this->commentModel->insert($postId, $_SESSION['user_id'], $contenido);
        }
        
        header("Location: /post/$postId");
        exit;
    }
}