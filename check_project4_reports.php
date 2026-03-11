<?php
require_once 'config.php';

$db = getPDO();

echo "=== Direct Database Query Test ===\n\n";

// Test the exact query for Project 4
$query = "SELECT pr.*, u.full_name as reporter_name, p.contract_name, p.owner FROM progress_reports pr 
          JOIN users u ON pr.reported_by = u.user_id 
          JOIN projects p ON pr.project_id = p.project_id 
          WHERE pr.project_id = ? ORDER BY pr.report_date DESC";

echo "Query for Project ID 4:\n";
$stmt = $db->prepare($query);
$stmt->execute([4]);
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "Results: " . count($reports) . "\n";

if (count($reports) > 0) {
    foreach ($reports as $r) {
        echo "  - Date: {$r['report_date']}, Project: {$r['contract_name']}, Owner: {$r['owner']}, Progress: {$r['overall_progress']}%\n";
    }
}

// Check raw progress_reports table for project 4
echo "\nRaw progress_reports table for project 4:\n";
$stmt = $db->prepare("SELECT * FROM progress_reports WHERE project_id = ?");
$stmt->execute([4]);
$raw = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "Count: " . count($raw) . "\n";

if (count($raw) > 0) {
    foreach ($raw as $r) {
        echo "  - ID: {$r['report_id']}, Date: {$r['report_date']}, Progress: {$r['overall_progress']}%\n";
    }
}
?>
