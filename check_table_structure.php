<?php
require 'config.php';
$pdo = getPDO();

$result = $pdo->query('DESCRIBE project_proposals');
echo "=== project_proposals Table Structure ===\n";
foreach($result as $row) {
    echo $row['Field'] . ' | ' . $row['Type'] . ' | ' . $row['Null'] . ' | ' . $row['Key'] . "\n";
}
