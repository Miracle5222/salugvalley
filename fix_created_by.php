<?php
require 'config.php';
$pdo = getPDO();

$pdo->query('UPDATE project_proposals SET created_by = 1 WHERE created_by IS NULL');

echo "✓ Updated proposals with created_by = 1 (Admin User)\n";

// Verify
$result = $pdo->query('SELECT proposal_id, proposal_title, created_by FROM project_proposals');
foreach($result as $row) {
    echo "ID: " . $row['proposal_id'] . " | Title: " . $row['proposal_title'] . " | Created By User ID: " . $row['created_by'] . "\n";
}
