<?php
require_once 'config.php';

$db = getPDO();

echo "Projects Table Structure:\n";
$stmt = $db->query("DESCRIBE projects");
$columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($columns as $col) {
    echo "  - {$col['Field']} ({$col['Type']})\n";
}
?>
