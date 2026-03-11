<?php
require_once __DIR__ . '/config.php';
$pdo = getPDO();

try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(255) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('owner','pm','admin') NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS projects (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        start_date DATE NULL,
        end_date DATE NULL,
        created_by INT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    $seed = [
        ['username' => 'owner@example.local', 'password' => 'ownerpass', 'role' => 'owner'],
        ['username' => 'pm@example.local', 'password' => 'pmpass', 'role' => 'pm'],
        ['username' => 'admin@example.local', 'password' => 'adminpass', 'role' => 'admin'],
    ];

    $stmt = $pdo->prepare("INSERT IGNORE INTO users (username, password, role) VALUES (?, ?, ?)");
    foreach ($seed as $u) {
        $stmt->execute([$u['username'], password_hash($u['password'], PASSWORD_DEFAULT), $u['role']]);
    }

    echo "Installation completed. Tables created and users seeded.<br>";
    echo "<a href='index.php'>Go to site</a>";
} catch (Exception $e) {
    echo 'Error during install: ' . $e->getMessage();
}
