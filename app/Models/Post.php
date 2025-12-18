<?php

require_once __DIR__ . '/../../config/Database.php';

class Post {
    private PDO $db;
    
    public function __construct() {
        $this->db = Database::getConnection();
    }
    
    /**
     * Obtener todos los posts publicados
     */
    public function getAll(int $limit = 100): array {
        $stmt = $this->db->prepare("
            SELECT p.*, u.nombre as autor, c.nombre as categoria
            FROM posts p
            LEFT JOIN users u ON p.user_id = u.id
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.estado = 'published'
            ORDER BY p.created_at DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
    
    /**
     * Buscar post por ID
     */
    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("
            SELECT p.*, u.nombre as autor, u.id as autor_id, c.nombre as categoria
            FROM posts p
            LEFT JOIN users u ON p.user_id = u.id
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.id = ? AND p.estado = 'published'
        ");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    /**
     * Buscar post por slug
     */
    public function findBySlug(string $slug): ?array {
        $stmt = $this->db->prepare("
            SELECT p.*, u.nombre as autor, c.nombre as categoria
            FROM posts p
            LEFT JOIN users u ON p.user_id = u.id
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.slug = ? AND p.estado = 'published'
        ");
        $stmt->execute([$slug]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    /**
     * Crear nuevo post
     */
    public function insert(array $data): bool {
        $stmt = $this->db->prepare("
            INSERT INTO posts (titulo, slug, contenido, imagen, user_id, category_id, estado) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        
        return $stmt->execute([
            $data['titulo'],
            $this->generateSlug($data['titulo']),
            $data['contenido'],
            $data['imagen'] ?? null,
            $data['user_id'],
            $data['category_id'] ?? null,
            $data['estado'] ?? 'draft'
        ]);
    }
    
    /**
     * Actualizar post
     */
    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare("
            UPDATE posts 
            SET titulo = ?, contenido = ?, imagen = ?, category_id = ?, estado = ?
            WHERE id = ?
        ");
        
        return $stmt->execute([
            $data['titulo'],
            $data['contenido'],
            $data['imagen'] ?? null,
            $data['category_id'] ?? null,
            $data['estado'] ?? 'draft',
            $id
        ]);
    }
    
    /**
     * Eliminar post
     */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM posts WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    /**
     * Generar slug único
     */
    private function generateSlug(string $text): string {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $text)));
        
        // Verificar si existe
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM posts WHERE slug LIKE ?");
        $stmt->execute([$slug . '%']);
        $count = $stmt->fetchColumn();
        
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }
        
        return $slug;
    }
}