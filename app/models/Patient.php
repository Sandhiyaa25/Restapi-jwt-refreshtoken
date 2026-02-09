<?php

/**
 * Patient Model
 * Handles patient database operations
 */

class Patient {
    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    /**
     * Get all patients
     */
    public function getAll() {
        $sql = "SELECT * FROM patients ORDER BY created_at DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Get patient by ID
     */
    public function findById($id) {
        $sql = "SELECT * FROM patients WHERE id = :id LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        return $stmt->fetch();
    }

    /**
     * Create a new patient
     */
    public function create($data) {
        $sql = "INSERT INTO patients (name, age, gender, phone, address, created_at, updated_at) 
                VALUES (:name, :age, :gender, :phone, :address, NOW(), NOW())";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':name' => $data['name'],
            ':age' => $data['age'],
            ':gender' => $data['gender'],
            ':phone' => $data['phone'],
            ':address' => $data['address']
        ]);

        return [
            'id' => $this->db->lastInsertId(),
            'name' => $data['name'],
            'age' => $data['age'],
            'gender' => $data['gender'],
            'phone' => $data['phone'],
            'address' => $data['address']
        ];
    }

    /**
     * Update patient
     * 
     */
public function update($id, $data) {
    $fields = [];
    $params = [':id' => $id];

    foreach ($data as $key => $value) {
        $fields[] = "$key = :$key";
        $params[":$key"] = $value;
    }

    if (empty($fields)) {
        return false;
    }

    $sql = "UPDATE patients SET " . implode(', ', $fields) . ", updated_at = NOW() WHERE id = :id";

    $stmt = $this->db->prepare($sql);

    return $stmt->execute($params);
}



    // public function update($id, $data) {
    //     $sql = "UPDATE patients 
    //             SET name = :name, age = :age, gender = :gender, 
    //                 phone = :phone, address = :address, updated_at = NOW()
    //             WHERE id = :id";

    //     $stmt = $this->db->prepare($sql);
    //     $result = $stmt->execute([
    //         ':id' => $id,
    //         ':name' => $data['name'],
    //         ':age' => $data['age'],
    //         ':gender' => $data['gender'],
    //         ':phone' => $data['phone'],
    //         ':address' => $data['address']
    //     ]);

    //     return $result;
    // }

    /**
     * Delete patient
     */
    public function delete($id) {
        $sql = "DELETE FROM patients WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}