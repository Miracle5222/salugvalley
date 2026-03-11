<?php
require 'config.php';

$pdo = getPDO();

try {
    echo "Creating sample project...\n";
    
    $query = "INSERT INTO projects 
    (project_id, contract_id, contract_name, owner, participation_percentage, dimension, dimension_unit, start_date, completion_date, budget, status, created_by, created_at) 
    VALUES 
    (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
    
    $stmt = $pdo->prepare($query);
    $result = $stmt->execute([
        1,
        '10j00001',
        'Building Construction',
        'John Smith',
        100,
        '5000',
        'sqft',
        '2026-02-10',
        '2026-12-31',
        150000.00,
        'proposed',
        1
    ]);
    
    if($result) {
        echo "✓ Sample project created successfully with ID 1\n";
    } else {
        echo "✗ Failed to create project\n";
    }
} catch(Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}
?>
