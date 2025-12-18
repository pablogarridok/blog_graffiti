<?php

require_once __DIR__ . '/../../config/Database.php';

class Category {
    private PDO $db;
    
    public function __construct() {
        $this->db = Database::getConnection();
    }
    
    /**
     * Obtener todas las categorías
     */
    public function getAll(): array {
        $stmt = $this->db->query("SELECT * FROM categories ORDER BY nombre");
        return $stmt->fetchAll();
    }
    
    /**
     * Buscar categoría por ID
     */
    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
}