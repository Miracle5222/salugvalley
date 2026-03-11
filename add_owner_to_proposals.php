<?php
require 'config.php';
$pdo = getPDO();

try {
    // Add owner_id column to project_proposals
    $pdo->query('ALTER TABLE project_proposals ADD COLUMN owner_id INT DEFAULT NULL AFTER project_id');
    
    // Add foreign key constraint
    $pdo->query('ALTER TABLE project_proposals ADD CONSTRAINT fk_proposal_owner FOREIGN KEY (owner_id) REFERENCES owner(ownerID) ON DELETE SET NULL');
    
    echo "✓ Successfully added owner_id column to project_proposals table\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
