<?php
require_once 'config.php';

$db = getPDO();

echo "=== Progress Reports Query Test ===\n\n";

// Test the exact query from OwnerController (fixed)
$projectId = 4;

echo "Testing query for project ID 4:\n";
$stmt = $db->prepare("SELECT pr.*, u.full_name as reporter_name FROM progress_reports pr 
                       JOIN users u ON pr.reported_by = u.user_id 
                       WHERE pr.project_id = ? ORDER BY pr.report_date DESC LIMIT 20");
$stmt->execute([$projectId]);
$reports = $stmt->fetchAll();
echo "Results: " . count($reports) . " progress reports\n\n";

// Try with a different project that has reports
echo "Testing with project ID 8 (which has reports):\n";
$stmt = $db->prepare("SELECT pr.*, u.full_name as reporter_name FROM progress_reports pr 
                       JOIN users u ON pr.reported_by = u.user_id 
                       WHERE pr.project_id = ? ORDER BY pr.report_date DESC LIMIT 20");
$stmt->execute([8]);
$reports = $stmt->fetchAll();
echo "Results: " . count($reports) . " progress reports\n";
if (count($reports) > 0) {
    foreach ($reports as $r) {
        echo "  - Report date: {$r['report_date']}, Progress: {$r['overall_progress']}%, Reporter: {$r['reporter_name']}\n";
    }
}

// Check if reported_by values actually exist in users table
echo "\n=== Users Table Check ===\n";
$stmt = $db->query("SELECT user_id, full_name FROM users LIMIT 10");
$users = $stmt->fetchAll();
echo "Users in system:\n";
foreach ($users as $u) {
    echo "  - ID: {$u['user_id']}, Name: {$u['full_name']}\n";
}

echo "\n=== Progress Reports reported_by Check ===\n";
$stmt = $db->query("SELECT DISTINCT reported_by FROM progress_reports");
$reported_by = $stmt->fetchAll();
echo "reported_by values in progress_reports:\n";
foreach ($reported_by as $r) {
    echo "  - {$r['reported_by']}\n";
}
?>
