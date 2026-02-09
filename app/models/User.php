<?php

/**
 * User Model
 * Handles user database operations
 */

class User {
    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    /**
     * Create a new user
     */
    public function create($name, $email, $password) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (name, email, password, created_at, updated_at) 
                VALUES (:name, :email, :password, NOW(), NOW())";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':password' => $hashedPassword
            ]);

            return [
                // 'id' => $this->db->lastInsertId(),
                'id' => (int) $this->db->lastInsertId(),
                'name' => $name,
                'email' => $email
            ];
        } catch (PDOException $e) {
            // Check for duplicate email
            if ($e->getCode() == 23000) {
                return false;
            }
            throw $e;
        }
    }

    /**
     * Find user by email
     */
    public function findByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        
        return $stmt->fetch();
    }

    /**
     * Find user by ID
     */
    public function findById($id) {
        $sql = "SELECT id, name, email, created_at, updated_at FROM users WHERE id = :id LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        return $stmt->fetch();
    }

    /**
     * Verify user password
     */
    public function verifyPassword($password, $hashedPassword) {
        return password_verify($password, $hashedPassword);
    }

    /**
     * Get all users
     */
    public function getAll() {
        $sql = "SELECT id, name, email, created_at, updated_at FROM users";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}