<?php
// Run SQL schema file to create database tables.
require_once __DIR__ . '/../config.php';

try {
    $pdo = getPDO();
    $sqlFile = __DIR__ . '/../sql/schema.sql';
    if (!file_exists($sqlFile)) {
        throw new Exception('Schema file not found: ' . $sqlFile);
    }
    $sql = file_get_contents($sqlFile);

    // Attempt to adapt schema foreign-key references to existing DB if older tables use `id` as PK.
    // For each table that already exists with column `id`, replace occurrences like `table(col_id)` in the SQL with `table(id)`.
    $tablesToCheck = ['users','projects','project_phases','budget_allocations','expenses','progress_reports','documents','tasks','notifications','audit_log'];
    foreach ($tablesToCheck as $t) {
        try {
            $stmt = $pdo->prepare("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = 'id'");
            $stmt->execute([$t]);
            $hasId = (bool) $stmt->fetchColumn();
            if ($hasId) {
                // Replace references like `table(some_id)` with `table(id)` across the schema SQL
                $sql = preg_replace('/' . preg_quote($t, '/') . '\s*\(\s*[a-z0-9_]+\s*\)/i', $t . '(id)', $sql);
            }
        } catch (Exception $e) {
            // ignore detection errors and continue
        }
    }

    // Disable foreign key checks during creation
    $pdo->exec('SET FOREIGN_KEY_CHECKS=0');

    // Split statements by semicolon followed by newline to avoid splitting inside definitions.
    $stmts = preg_split('/;\s*\n/', $sql);
    $count = 0;
    foreach ($stmts as $stmt) {
        $stmt = trim($stmt);
        if ($stmt === '') continue;
        try {
            $pdo->exec($stmt . ';');
            $count++;
        } catch (PDOException $e) {
            echo "Error executing statement: " . htmlspecialchars($e->getMessage()) . "\n";
        }
    }

    // Re-enable foreign key checks
    $pdo->exec('SET FOREIGN_KEY_CHECKS=1');

    echo "Executed $count statements from schema.sql\n";
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage();
}
