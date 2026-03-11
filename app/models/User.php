<?php
require_once __DIR__ . '/../../config.php';

class User {
    public static function findByUsernameAndRole($username, $role) {
        $pdo = getPDO();
        // legacy name kept: this now looks up by email (username removed from schema)
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? AND role = ? LIMIT 1');
        $stmt->execute([$username, $role]);
        return $stmt->fetch();
    }

    public static function getAll() {
        $pdo = getPDO();
        $stmt = $pdo->query('SELECT * FROM users ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }

    public static function findById($userId) {
        $pdo = getPDO();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE user_id = ? LIMIT 1');
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }

    /**
     * Create a new user.
     */
    public static function create($email, $password, $role, $full_name, $phone = null) {
        $pdo = getPDO();
        $stmt = $pdo->prepare('INSERT INTO users (username, email, password_hash, role, full_name, phone, is_active) VALUES (?, ?, ?, ?, ?, ?, 1)');
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);
        $username = explode('@', $email)[0]; // Generate username from email
        return $stmt->execute([$username, $email, $passwordHash, $role, $full_name, $phone]);
    }

    public static function update($userId, $email, $role, $full_name, $phone = null) {
        $pdo = getPDO();
        $stmt = $pdo->prepare('UPDATE users SET email = ?, role = ?, full_name = ?, phone = ? WHERE user_id = ?');
        return $stmt->execute([$email, $role, $full_name, $phone, $userId]);
    }

    public static function delete($userId) {
        $pdo = getPDO();
        $stmt = $pdo->prepare('DELETE FROM users WHERE user_id = ?');
        return $stmt->execute([$userId]);
    }
}

