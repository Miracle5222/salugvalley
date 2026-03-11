<?php
// Test owner data isolation
require_once 'config.php';

$db = getPDO();

echo "=== Owner Data Isolation Test ===\n\n";

// 1. Check owner table
echo "1. Owner Table:\n";
$stmt = $db->query('SELECT ownerID, owner_name, email FROM owner');
$owners = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($owners as $owner) {
    echo "  - ID: {$owner['ownerID']}, Name: {$owner['owner_name']}, Email: {$owner['email']}\n";
}

// 2. Check projects and their owner_id assignments
echo "\n2. Projects and Owner Assignments:\n";
$stmt = $db->query('SELECT project_id, contract_name, owner, owner_id FROM projects');
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($projects as $project) {
    echo "  - Project ID: {$project['project_id']}, Name: {$project['contract_name']}, Owner: {$project['owner']}, Owner_ID: {$project['owner_id']}\n";
}

// 3. Test filtering for specific owner (simulate owner login)
echo "\n3. Test Owner Filtering (owner_id = 1):\n";
$stmt = $db->prepare('SELECT project_id, contract_name, owner, owner_id FROM projects WHERE owner_id = ?');
$stmt->execute([1]);
$filtered = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "  Projects visible to owner_id 1: " . count($filtered) . "\n";
foreach ($filtered as $project) {
    echo "    - {$project['contract_name']} (Owner_ID: {$project['owner_id']})\n";
}

// 4. Test filtering for specific owner (simulate owner login)
echo "\n4. Test Owner Filtering (owner_id = 2):\n";
$stmt = $db->prepare('SELECT project_id, contract_name, owner, owner_id FROM projects WHERE owner_id = ?');
$stmt->execute([2]);
$filtered = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "  Projects visible to owner_id 2: " . count($filtered) . "\n";
foreach ($filtered as $project) {
    echo "    - {$project['contract_name']} (Owner_ID: {$project['owner_id']})\n";
}

echo "\n=== Test Complete ===\n";
?>
