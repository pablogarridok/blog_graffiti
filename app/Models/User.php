<?php

require_once __DIR__ . '/../../config/Database.php';

class User {
    private PDO $db;
    
    public function __construct() {
        $this->db = Database::getConnection();
    }
    
    /**
     * Obtener todos los usuarios
     */
    public function getAll(): array {
        $stmt = $this->db->query("SELECT id, nombre, email, rol, created_at FROM users ORDER BY id DESC");
        return $stmt->fetchAll();
    }
    
    /**
     * Buscar usuario por ID
     */
    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT id, nombre, email, rol, created_at FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    /**
     * Buscar usuario por email
     */
    public function findByEmail(string $email): ?array {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    /**
     * Crear nuevo usuario
     */
    public function insert(string $nombre, string $email, string $password, string $rol = 'user'): bool {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $this->db->prepare("
            INSERT INTO users (nombre, email, password, rol) 
            VALUES (?, ?, ?, ?)
        ");
        
        return $stmt->execute([$nombre, $email, $hashedPassword, $rol]);
    }
    
    /**
     * Verificar credenciales de login
     */
    public function login(string $email, string $password): ?array {
        $user = $this->findByEmail($email);
        
        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']); // No devolver el hash
            return $user;
        }
        
        return null;
    }
    
    /**
     * Actualizar usuario
     */
    public function update(int $id, array $data): bool {
        $fields = [];
        $values = [];
        
        foreach ($data as $key => $value) {
            if (in_array($key, ['nombre', 'email', 'rol'])) {
                $fields[] = "$key = ?";
                $values[] = $value;
            }
        }
        
        if (empty($fields)) {
            return false;
        }
        
        $values[] = $id;
        $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($values);
    }
    
    /**
     * Eliminar usuario
     */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$id]);
    }
}