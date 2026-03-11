<?php
require 'config.php';

$pdo = getPDO();

try {
    echo "Creating owner table...\n";
    
    $createTableSQL = "CREATE TABLE IF NOT EXISTS owner (
        ownerID int(11) AUTO_INCREMENT PRIMARY KEY,
        owner_name varchar(45) NOT NULL,
        phone_number varchar(45),
        address varchar(45),
        email varchar(45),
        password varchar(255),
        status varchar(45) DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $pdo->exec($createTableSQL);
    echo "✓ Owner table created successfully\n";
} catch(Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
