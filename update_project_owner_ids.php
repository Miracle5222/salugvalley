<?php
// Update existing projects with owner_id
require_once 'config.php';

$db = getPDO();

echo "Updating existing projects with owner_id...\n\n";

// Get all projects and their owner names
$stmt = $db->query('SELECT project_id, owner FROM projects WHERE owner IS NOT NULL AND owner != ""');
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

$updated = 0;
foreach ($projects as $project) {
    $owner_name = trim($project['owner']);
    
    // Find owner_id by owner_name
    $stmt2 = $db->prepare('SELECT ownerID FROM owner WHERE owner_name = ?');
    $stmt2->execute([$owner_name]);
    $owner = $stmt2->fetch(PDO::FETCH_ASSOC);
    
    if ($owner) {
        // Update project with owner_id
        $stmt3 = $db->prepare('UPDATE projects SET owner_id = ? WHERE project_id = ?');
        $stmt3->execute([$owner['ownerID'], $project['project_id']]);
        echo "Updated Project {$project['project_id']}: owner '{$owner_name}' -> owner_id {$owner['ownerID']}\n";
        $updated++;
    } else {
        echo "Warning: Project {$project['project_id']} has owner '{$owner_name}' but no matching owner in database\n";
    }
}

echo "\nTotal projects updated: $updated\n";

// Verify
echo "\nVerification:\n";
$stmt = $db->query('SELECT project_id, contract_name, owner, owner_id FROM projects WHERE owner_id IS NOT NULL');
$verified = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "Projects with owner_id set: " . count($verified) . "\n";
foreach ($verified as $p) {
    echo "  - {$p['contract_name']} (owner_id: {$p['owner_id']})\n";
}
?>
