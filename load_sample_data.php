<?php
// Load sample data into the database
require_once __DIR__ . '/config.php';

echo "Loading sample data...\n";

try {
    // Read the sample data SQL file
    $sql = file_get_contents(__DIR__ . '/sql/sample_data.sql');
    
    // Split by semicolon and execute each statement
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    foreach ($statements as $statement) {
        if (!empty($statement)) {
            // Skip comments
            if (strpos(trim($statement), '--') === 0) {
                continue;
            }
            
            try {
                $pdo->exec($statement);
                echo "✓ Executed statement\n";
            } catch (PDOException $e) {
                // Check if it's a duplicate entry error (which is OK)
                if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                    echo "⚠ Skipped duplicate entry\n";
                } else {
                    echo "✗ Error: " . $e->getMessage() . "\n";
                }
            }
        }
    }
    
    echo "\n✓ Sample data loaded successfully!\n";
    echo "\nYou can now login with:\n";
    echo "Email: admin@salugvalley.com\n";
    echo "Password: password123\n";
    echo "\nOr other test users:\n";
    echo "- pm@salugvalley.com (Project Manager)\n";
    echo "- owner@salugvalley.com (Project Owner)\n";
    echo "- contractor@salugvalley.com (Contractor)\n";
    
} catch (Exception $e) {
    echo "Error loading sample data: " . $e->getMessage() . "\n";
    exit(1);
}
?>
