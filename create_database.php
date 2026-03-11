<?php
// Simple database creation helper for the starter pack.
// Edit $host/$user/$pass if your MySQL credentials differ.
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db = 'salugvalley';

try {
    $pdo = new PDO("mysql:host=$host", $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    echo "Database '$db' created or already exists.<br>";
    echo "<a href='install.php'>Run installer to create tables and seed users</a>";
} catch (PDOException $e) {
    echo "Error creating database: " . htmlspecialchars($e->getMessage());
    echo "<br>Edit create_database.php to set correct DB credentials if necessary.";
}
