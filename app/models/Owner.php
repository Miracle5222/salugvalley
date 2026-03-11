<?php

class Owner {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    public function all() {
        $query = "SELECT * FROM owner ORDER BY ownerID DESC";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id) {
        $query = 'SELECT * FROM owner WHERE ownerID = ?';
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $query = 'INSERT INTO owner (owner_name, phone_number, address, email, password, status) 
                  VALUES (?, ?, ?, ?, ?, ?)';
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            $data['owner_name'] ?? null,
            $data['phone_number'] ?? null,
            $data['address'] ?? null,
            $data['email'] ?? null,
            !empty($data['password']) ? password_hash($data['password'], PASSWORD_BCRYPT) : null,
            $data['status'] ?? 'active',
        ]);
    }

    public function update($id, $data) {
        $updateFields = [];
        $params = [];

        if (isset($data['owner_name'])) {
            $updateFields[] = 'owner_name = ?';
            $params[] = $data['owner_name'];
        }
        if (isset($data['phone_number'])) {
            $updateFields[] = 'phone_number = ?';
            $params[] = $data['phone_number'];
        }
        if (isset($data['address'])) {
            $updateFields[] = 'address = ?';
            $params[] = $data['address'];
        }
        if (isset($data['email'])) {
            $updateFields[] = 'email = ?';
            $params[] = $data['email'];
        }
        if (isset($data['password']) && !empty($data['password'])) {
            $updateFields[] = 'password = ?';
            $params[] = password_hash($data['password'], PASSWORD_BCRYPT);
        }
        if (isset($data['status'])) {
            $updateFields[] = 'status = ?';
            $params[] = $data['status'];
        }

        if (empty($updateFields)) {
            return false;
        }

        $params[] = $id;
        $query = 'UPDATE owner SET ' . implode(', ', $updateFields) . ' WHERE ownerID = ?';
        $stmt = $this->db->prepare($query);
        return $stmt->execute($params);
    }

    public function delete($id) {
        $query = 'DELETE FROM owner WHERE ownerID = ?';
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id]);
    }
}
?>
