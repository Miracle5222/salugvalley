<?php
require_once 'config.php';

$db = getPDO();

echo "=== Owner's Projects ===\n\n";

// Get owner id 1's projects
$stmt = $db->prepare("SELECT project_id, contract_name, status, owner FROM projects WHERE owner_id = ? ORDER BY created_at DESC");
$stmt->execute([1]);
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($projects as $p) {
    echo "Project: {$p['contract_name']}\n";
    echo "  ID: {$p['project_id']}\n";
    echo "  Status: {$p['status']}\n";
    echo "  Owner: {$p['owner']}\n\n";
}
?>
