<?php
require 'config.php';

$pdo = getPDO();

try {
    echo "Rebuilding projects table...\n";
    
    // Disable foreign key checks
    $pdo->exec('SET FOREIGN_KEY_CHECKS=0');
    echo "✓ Disabled foreign key checks\n";
    
    // Drop existing table
    $pdo->exec('DROP TABLE IF EXISTS projects');
    echo "✓ Dropped old projects table\n";
    
    // Create new projects table with correct schema
    $createTableSQL = "CREATE TABLE IF NOT EXISTS projects (
        project_id INT PRIMARY KEY AUTO_INCREMENT,
        contract_id VARCHAR(20) UNIQUE,
        contract_name VARCHAR(200) NOT NULL,
        description TEXT,
        owner VARCHAR(200),
        participation_percentage DECIMAL(5,2) DEFAULT 0,
        dimension VARCHAR(255),
        dimension_unit VARCHAR(50) DEFAULT 'sqft',
        start_date DATE,
        completion_date DATE,
        budget DECIMAL(15,2) NOT NULL,
        cost_per_work_category JSON,
        status ENUM('proposed', 'approved', 'ongoing', 'on_hold', 'completed', 'cancelled') DEFAULT 'proposed',
        priority ENUM('low', 'medium', 'high', 'critical') DEFAULT 'medium',
        project_manager_id INT,
        created_by INT,
        approval_date DATE,
        notes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (project_manager_id) REFERENCES users(user_id),
        FOREIGN KEY (created_by) REFERENCES users(user_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $pdo->exec($createTableSQL);
    echo "✓ Created new projects table with correct schema\n";
    
    // Re-enable foreign key checks
    $pdo->exec('SET FOREIGN_KEY_CHECKS=1');
    echo "✓ Re-enabled foreign key checks\n";
    
    echo "✓ Database schema update complete!\n";
} catch(Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
