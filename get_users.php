<?php
require 'config.php';

$pdo = getPDO();
$stmt = $pdo->prepare('SELECT user_id, email, full_name, role FROM users ORDER BY user_id');
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Database Users:\n";
echo str_repeat("=", 70) . "\n";
foreach($users as $user) {
    echo $user['email'] . " [" . $user['role'] . "]\n";
    echo "  Name: " . $user['full_name'] . "\n";
    echo "  ID: " . $user['user_id'] . "\n\n";
}
?>
