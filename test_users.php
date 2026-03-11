<?php
require_once __DIR__ . '/config.php';

try {
    $pdo = getPDO();
    $stmt = $pdo->query('SELECT id, username, role FROM users');
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "===== Users in Database =====\n";
    if (!empty($users)) {
        foreach ($users as $u) {
            echo $u['username'] . ' (' . $u['role'] . ")\n";
        }
    } else {
        echo "No users found in database.\n";
        echo "\nSeeding test users...\n";
        
        // Insert test users
        $testUsers = [
            ['owner@example.local', 'ownerpass', 'owner'],
            ['pm@example.local', 'pmpass', 'pm'],
            ['admin@example.local', 'adminpass', 'admin']
        ];
        
        foreach ($testUsers as [$username, $password, $role]) {
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare('INSERT INTO users (username, password, role) VALUES (?, ?, ?)');
            $stmt->execute([$username, $hashedPassword, $role]);
            echo "✓ Created: $username ($role)\n";
        }
        
        echo "\nTest users created successfully!\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
