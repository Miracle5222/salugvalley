<?php
require_once 'config.php';

$db = getPDO();

echo "=== Progress Report Access Control Test ===\n\n";

// Simulate different user roles and check access
echo "1. Admin Access Test:\n";
$_SESSION['user'] = [
    'user_id' => 1,
    'role' => 'admin'
];
echo "   Admin user (ID: 1) attempting to access Project 4...\n";
echo "   ✓ Should have access (admin can access all projects)\n\n";

// Check project 4 details
$stmt = $db->prepare("SELECT project_id, contract_name, owner_id, project_manager_id FROM projects WHERE project_id = ?");
$stmt->execute([4]);
$project = $stmt->fetch(PDO::FETCH_ASSOC);
echo "Project 4 Details:\n";
echo "   - Name: {$project['contract_name']}\n";
echo "   - Owner ID: {$project['owner_id']}\n";
echo "   - Project Manager ID: {$project['project_manager_id']}\n\n";

echo "2. Project Manager Access Test:\n";
$_SESSION['user'] = [
    'user_id' => 2,
    'role' => 'project_manager'
];
echo "   PM user (ID: 2) attempting to access Project 4...\n";
if ($project['project_manager_id'] == 2) {
    echo "   ✓ Should have access (assigned as PM to this project)\n";
} else {
    echo "   ✗ Should NOT have access (not assigned as PM)\n";
}
echo "\n";

echo "3. Owner Access Test:\n";
$_SESSION['user'] = [
    'user_id' => 1,
    'role' => 'owner'
];
echo "   Owner user (ID: 1) attempting to access Project 4...\n";
if ($project['owner_id'] == 1) {
    echo "   ✓ Should have access (owner of this project)\n";
} else {
    echo "   ✗ Should NOT have access (not owner of this project)\n";
}
echo "\n";

echo "4. Progress Reports for Project 4:\n";
$stmt = $db->prepare("SELECT COUNT(*) as count FROM progress_reports WHERE project_id = ?");
$stmt->execute([4]);
$count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
echo "   Progress reports: $count\n\n";

echo "5. Check other projects for progress reports:\n";
$stmt = $db->query("SELECT p.project_id, p.contract_name, COUNT(pr.report_id) as report_count FROM projects p LEFT JOIN progress_reports pr ON p.project_id = pr.project_id GROUP BY p.project_id HAVING report_count > 0");
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($results as $r) {
    echo "   - Project {$r['project_id']}: {$r['contract_name']} ({$r['report_count']} reports)\n";
}

echo "\n=== Test Complete ===\n";
?>
