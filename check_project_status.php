<?php
require_once 'config.php';

$db = getPDO();

echo "=== Project Status Field ===\n\n";

// Check the ENUM values for status field
$stmt = $db->query("SELECT COLUMN_TYPE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'projects' AND COLUMN_NAME = 'status'");
$result = $stmt->fetch(PDO::FETCH_ASSOC);
echo "Status field type: " . $result['COLUMN_TYPE'] . "\n\n";

// Get all unique statuses currently in database
$stmt = $db->query("SELECT DISTINCT status FROM projects");
$statuses = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "Current statuses in database:\n";
foreach ($statuses as $s) {
    echo "  - " . $s['status'] . "\n";
}

echo "\nProject statuses available: proposed, approved, ongoing, on_hold, completed, cancelled, pending, disapproved\n";
?>
