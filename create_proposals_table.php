<?php
require 'config.php';

$pdo = getPDO();

try {
    echo "Creating project_proposals table...\n";
    
    $createTableSQL = "CREATE TABLE IF NOT EXISTS project_proposals (
        proposal_id INT PRIMARY KEY AUTO_INCREMENT,
        project_id INT NOT NULL,
        proposal_title VARCHAR(255) NOT NULL,
        proposal_description TEXT,
        status ENUM('draft', 'submitted', 'under_review', 'approved', 'rejected') DEFAULT 'draft',
        created_by INT,
        reviewed_by INT,
        file_path VARCHAR(255),
        submission_date DATETIME,
        review_date DATETIME,
        notes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (project_id) REFERENCES projects(project_id) ON DELETE CASCADE,
        FOREIGN KEY (created_by) REFERENCES users(user_id),
        FOREIGN KEY (reviewed_by) REFERENCES users(user_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $pdo->exec($createTableSQL);
    echo "✓ project_proposals table created successfully\n";
} catch(Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
