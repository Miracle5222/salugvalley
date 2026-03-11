<?php
require 'config.php';

$pdo = getPDO();
$stmt = $pdo->prepare('SELECT project_id, contract_id, contract_name FROM projects LIMIT 10');
$stmt->execute();
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Projects in database:\n";
if(empty($projects)) {
    echo "No projects found\n";
} else {
    foreach($projects as $p) {
        echo "ID: " . $p['project_id'] . ", Contract ID: " . $p['contract_id'] . ", Name: " . $p['contract_name'] . "\n";
    }
}
?>
