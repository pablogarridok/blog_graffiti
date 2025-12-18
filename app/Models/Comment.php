<?php

require_once __DIR__ . '/../../config/Database.php';

class Comment {
    private PDO $db;
    
    public function __construct() {
        $this->db = Database::getConnection();
    }
    
    /**
     * Obtener comentarios de un post
     */
    public function getByPostId(int $postId): array {
        $stmt = $this->db->prepare("
            SELECT c.*, u.nombre as autor
            FROM comments c
            JOIN users u ON c.user_id = u.id
            WHERE c.post_id = ?
            ORDER BY c.created_at DESC
        ");
        $stmt->execute([$postId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Crear nuevo comentario
     */
    public function insert(int $postId, int $userId, string $contenido): bool {
        $stmt = $this->db->prepare("
            INSERT INTO comments (post_id, user_id, contenido) 
            VALUES (?, ?, ?)
        ");
        
        return $stmt->execute([$postId, $userId, $contenido]);
    }
    
    /**
     * Eliminar comentario
     */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM comments WHERE id = ?");
        return $stmt->execute([$id]);
    }
}