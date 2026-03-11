<?php
require_once 'config.php';

$db = getPDO();

echo "=== Progress Reports Diagnosis ===\n\n";

// 1. Check if progress_reports table exists
echo "1. Checking progress_reports table...\n";
$stmt = $db->query("SHOW TABLES LIKE 'progress_reports'");
$exists = $stmt->fetch();
if ($exists) {
    echo "   ✓ Table exists\n";
    
    // Check table structure
    $stmt = $db->query("DESCRIBE progress_reports");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "   Columns:\n";
    foreach ($columns as $col) {
        echo "      - {$col['Field']} ({$col['Type']})\n";
    }
} else {
    echo "   ✗ Table does not exist\n";
}

// 2. Check data in progress_reports
echo "\n2. Progress Reports Data:\n";
$stmt = $db->query("SELECT COUNT(*) as count FROM progress_reports");
$count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
echo "   Total progress reports: $count\n";

if ($count > 0) {
    $stmt = $db->query("SELECT pr.*, p.contract_name FROM progress_reports pr LEFT JOIN projects p ON pr.project_id = p.project_id LIMIT 20");
    $reports = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "   Sample reports:\n";
    foreach ($reports as $report) {
        $proj = $report['contract_name'] ?? 'No project';
        echo "      - Project: $proj (ID: {$report['project_id']}), Reported: {$report['report_date']}\n";
    }
}

// 3. Check specifically for project 4
echo "\n3. Progress Reports for Project ID 4:\n";
$stmt = $db->prepare("SELECT * FROM progress_reports WHERE project_id = ?");
$stmt->execute([4]);
$reports4 = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "   Count: " . count($reports4) . "\n";
if (count($reports4) > 0) {
    foreach ($reports4 as $r) {
        echo "      - Report ID: {$r['id']}, Date: {$r['report_date']}\n";
    }
} else {
    echo "   No progress reports for project 4\n";
}

// 4. Check project 4 exists and owner_id
echo "\n4. Project ID 4 Details:\n";
$stmt = $db->prepare("SELECT project_id, contract_name, owner_id FROM projects WHERE project_id = ?");
$stmt->execute([4]);
$project = $stmt->fetch(PDO::FETCH_ASSOC);
if ($project) {
    echo "   ✓ Project exists\n";
    echo "      Name: {$project['contract_name']}\n";
    echo "      Owner ID: {$project['owner_id']}\n";
} else {
    echo "   ✗ Project does not exist\n";
}

// 5. Check if there are ANY projects with progress reports
echo "\n5. Projects with Progress Reports:\n";
$stmt = $db->query("SELECT DISTINCT p.project_id, p.contract_name, COUNT(pr.id) as report_count 
                    FROM projects p 
                    LEFT JOIN progress_reports pr ON p.project_id = pr.project_id 
                    GROUP BY p.project_id 
                    ORDER BY report_count DESC");
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($projects as $p) {
    echo "   - Project {$p['project_id']}: {$p['contract_name']} ({$p['report_count']} reports)\n";
}

?>
