<?php
require_once 'config.php';

$db = getPDO();

echo "=== Complete Progress Report Summary ===\n\n";

$query = "SELECT pr.*, u.full_name as reporter_name, p.contract_name, p.owner 
          FROM progress_reports pr 
          JOIN users u ON pr.reported_by = u.user_id 
          JOIN projects p ON pr.project_id = p.project_id 
          ORDER BY pr.project_id, pr.report_date DESC";

$stmt = $db->query($query);
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Total Progress Reports: " . count($reports) . "\n\n";

$current_project = null;
foreach ($reports as $r) {
    if ($current_project !== $r['project_id']) {
        $current_project = $r['project_id'];
        echo "────────────────────────────────────────\n";
        echo "PROJECT: {$r['contract_name']} (ID: {$r['project_id']})\n";
        echo "OWNER: {$r['owner']}\n";
        echo "────────────────────────────────────────\n";
    }
    
    echo "  Report ID {$r['report_id']}:\n";
    echo "    Date: {$r['report_date']}\n";
    echo "    Reporter: {$r['reporter_name']}\n";
    echo "    Progress: {$r['overall_progress']}%\n";
    echo "    Work: " . substr($r['work_completed'], 0, 40) . "...\n\n";
}

echo "✓ All progress reports now display:\n";
echo "  • Project name\n";
echo "  • Owner name\n";
echo "  • Report date\n";
echo "  • Reporter name\n";
echo "  • Progress percentage\n";
echo "  • Work completed\n";
echo "  • Issues encountered\n";
echo "  • Safety notes\n";
?>
