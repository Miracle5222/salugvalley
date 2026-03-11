<?php
require 'config.php';

$pdo = getPDO();

try {
    echo "Updating projects table schema...\n";
    
    // Check if owner column needs updating from owner_id
    $result = $pdo->query("SHOW COLUMNS FROM projects;")->fetchAll(PDO::FETCH_ASSOC);
    $columns = array_column($result, 'Field');
    
    // Drop foreign key and column owner_id if it exists, add owner text column
    if (in_array('owner_id', $columns)) {
        // Drop foreign key constraint first
        $pdo->exec("ALTER TABLE projects DROP FOREIGN KEY projects_ibfk_1");
        $pdo->exec("ALTER TABLE projects DROP COLUMN owner_id");
        echo "✓ Removed owner_id column\n";
    }
    
    if (!in_array('owner', $columns)) {
        $pdo->exec("ALTER TABLE projects ADD COLUMN owner VARCHAR(200)");
        echo "✓ Added owner text column\n";
    } else {
        echo "✓ Owner column already exists\n";
    }
    
    echo "\n✓ Schema update complete!\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
