<?php
require 'config.php';
$pdo = getPDO();

echo "=== Checking Proposals Created_By Values ===\n";
$result = $pdo->query('SELECT proposal_id, proposal_title, created_by FROM project_proposals LIMIT 5');
foreach($result as $row) {
    echo 'ID: ' . $row['proposal_id'] . ' | Title: ' . $row['proposal_title'] . ' | Created By: ' . ($row['created_by'] ?? 'NULL') . "\n";
}

echo "\n=== Checking Users in Database ===\n";
$result = $pdo->query('SELECT user_id, email, full_name FROM users LIMIT 5');
foreach($result as $row) {
    echo 'user_id: ' . $row['user_id'] . ' | Email: ' . $row['email'] . ' | Name: ' . $row['full_name'] . "\n";
}

echo "\n=== Check Session Structure ===\n";
session_start();
echo "SESSION user keys: " . json_encode(array_keys($_SESSION['user'] ?? [])) . "\n";
