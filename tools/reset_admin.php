<?php
// Reset or create the admin user with a known password for recovery.
// After logging in, remove this file or secure it.
require_once __DIR__ . '/../config.php';
try {
    $pdo = getPDO();
    $username = 'admin@example.local';
    $password = 'adminpass';
    $role = 'admin';

    $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE password = VALUES(password), role = VALUES(role)");
    $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT), $role]);

    echo "Admin user ensured: <strong>$username</strong><br>Password: <strong>$password</strong><br>";
    echo "<a href='/salugvalley/public/index.php?page=login&role=admin'>Go to admin login</a>";
} catch (Exception $e) {
    echo 'Error: ' . htmlspecialchars($e->getMessage());
}
