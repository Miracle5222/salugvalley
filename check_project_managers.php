<?php
require 'config.php';

$pdo = getPDO();
$stmt = $pdo->prepare('SELECT user_id, full_name, role FROM users WHERE role = ?');
$stmt->execute(['project_manager']);
$pms = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Project Managers:\n";
if(empty($pms)) {
    echo "No project managers found\n";
} else {
    foreach($pms as $p) {
        echo "ID: " . $p['user_id'] . ", Name: " . $p['full_name'] . ", Role: " . $p['role'] . "\n";
    }
}
?>
