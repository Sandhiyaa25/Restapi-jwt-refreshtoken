<?php
class User {
    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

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

    public function findByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        
        return $stmt->fetch();
    }

    
    public function findById($id) {
        $sql = "SELECT id, name, email, created_at, updated_at FROM users WHERE id = :id LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        return $stmt->fetch();
    }

   
    public function verifyPassword($password, $hashedPassword) {
        return password_verify($password, $hashedPassword);
    }

    public function getAll() {
        $sql = "SELECT id, name, email, created_at, updated_at FROM users";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function incrementTokenVersion($userId) {
    $sql = "UPDATE users SET token_version = token_version + 1 WHERE id = :id";
    $stmt = $this->db->prepare($sql);
    return $stmt->execute([':id' => $userId]);
}

public function getTokenVersion($userId) {
    $sql = "SELECT token_version FROM users WHERE id = :id LIMIT 1";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([':id' => $userId]);
    $result = $stmt->fetch();
    return $result ? $result['token_version'] : null;
}

public function storeRefreshToken($userId, $hashedToken) {
    $sql = "INSERT INTO refresh_tokens (user_id, token_hash, expires_at)
            VALUES (:user_id, :token_hash, DATE_ADD(NOW(), INTERVAL 7 DAY))";

    $stmt = $this->db->prepare($sql);
    return $stmt->execute([
        ':user_id' => $userId,
        ':token_hash' => $hashedToken
    ]);
}

public function findRefreshToken($hashedToken) {
    $sql = "SELECT * FROM refresh_tokens 
            WHERE token_hash = :token_hash 
            AND expires_at > NOW() LIMIT 1";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([':token_hash' => $hashedToken]);
    return $stmt->fetch();
}

public function deleteRefreshTokens($userId) {
    $sql = "DELETE FROM refresh_tokens WHERE user_id = :user_id";
    $stmt = $this->db->prepare($sql);
    return $stmt->execute([':user_id' => $userId]);
}

}