<?php
require_once 'config.php';

$db = getPDO();

echo "=== Project Details ===\n\n";

// Get all projects with their PM and owner info
$stmt = $db->query("
    SELECT p.project_id, p.contract_name, p.owner_id, p.project_manager_id, 
           o.owner_name, 
           COUNT(pr.report_id) as report_count
    FROM projects p
    LEFT JOIN owner o ON p.owner_id = o.ownerID
    LEFT JOIN progress_reports pr ON p.project_id = pr.project_id
    GROUP BY p.project_id
    ORDER BY p.project_id
");

$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($projects as $p) {
    echo "Project {$p['project_id']}: {$p['contract_name']}\n";
    echo "  Owner: {$p['owner_name']} (ID: {$p['owner_id']})\n";
    echo "  PM ID: {$p['project_manager_id']}\n";
    echo "  Progress Reports: {$p['report_count']}\n";
    
    if ($p['project_manager_id']) {
        $stmt2 = $db->prepare("SELECT full_name FROM users WHERE user_id = ?");
        $stmt2->execute([$p['project_manager_id']]);
        $pm = $stmt2->fetch(PDO::FETCH_ASSOC);
        echo "  PM Name: {$pm['full_name']}\n";
    }
    echo "\n";
}

echo "===== Users ====\n";
$stmt = $db->query("SELECT user_id, full_name, role FROM users ORDER BY user_id");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($users as $u) {
    echo "{$u['user_id']}: {$u['full_name']} ({$u['role']})\n";
}
?>
