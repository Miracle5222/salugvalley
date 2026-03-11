<?php
// DB config and helper
// Session is started by the public front controller (public/index.php)
function getPDO() {
    // Localhost credentials (commented out)
    $host = '127.0.0.1';
    $db   = 'salugvalley';
    $user = 'root';
    $pass = '';
        $charset = 'utf8mb4';
    // InfinityFree hosting credentials
    // $host = 'sql204.infinityfree.com';
    // $db   = 'if0_41125868_salugvalley';
    // $user = 'if0_41125868';
    // $pass = 'Tmjj4s2K0mQt30';
    // $charset = 'utf8mb4';

    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    try {
        $pdo = new PDO($dsn, $user, $pass, $options);

        // Ensure required tables exist; if not, create them and seed default users.
        try {
            $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
            $hasUsers = $stmt->fetch();
        } catch (Exception $e) {
            $hasUsers = false;
        }

        if (!$hasUsers) {
            // Create tables
            $pdo->exec("CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(255) UNIQUE NOT NULL,
                password VARCHAR(255) NOT NULL,
                role ENUM('owner','pm','admin') NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

            $pdo->exec("CREATE TABLE IF NOT EXISTS projects (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(255) NOT NULL,
                description TEXT,
                start_date DATE NULL,
                end_date DATE NULL,
                created_by INT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

            // Seed default users
            $seed = [
                ['username' => 'owner@example.local', 'password' => 'ownerpass', 'role' => 'owner'],
                ['username' => 'pm@example.local', 'password' => 'pmpass', 'role' => 'pm'],
                ['username' => 'admin@example.local', 'password' => 'adminpass', 'role' => 'admin'],
            ];
            $stmtIns = $pdo->prepare("INSERT IGNORE INTO users (username, password, role) VALUES (?, ?, ?)");
            foreach ($seed as $u) {
                $stmtIns->execute([$u['username'], password_hash($u['password'], PASSWORD_DEFAULT), $u['role']]);
            }
        }

        return $pdo;
    } catch (PDOException $e) {
        // If the database doesn't exist (SQLSTATE[HY000] [1049]) try to create it and reconnect.
        $msg = $e->getMessage();
        if (strpos($msg, "1049") !== false || stripos($msg, 'Unknown database') !== false) {
            try {
                // connect without database and create it
                $pdo = new PDO("mysql:host=$host", $user, $pass, $options);
                $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET $charset COLLATE ${charset}_general_ci");
                // retry connection
                $pdo2 = new PDO($dsn, $user, $pass, $options);
                // same table-check + creation on fresh DB
                try {
                    $stmt = $pdo2->query("SHOW TABLES LIKE 'users'");
                    $hasUsers = $stmt->fetch();
                } catch (Exception $e) {
                    $hasUsers = false;
                }
                if (!$hasUsers) {
                    $pdo2->exec("CREATE TABLE IF NOT EXISTS users (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        username VARCHAR(255) UNIQUE NOT NULL,
                        password VARCHAR(255) NOT NULL,
                        role ENUM('owner','pm','admin') NOT NULL,
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
                    $pdo2->exec("CREATE TABLE IF NOT EXISTS projects (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        title VARCHAR(255) NOT NULL,
                        description TEXT,
                        start_date DATE NULL,
                        end_date DATE NULL,
                        created_by INT NULL,
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
                    $seed = [
                        ['username' => 'owner@example.local', 'password' => 'ownerpass', 'role' => 'owner'],
                        ['username' => 'pm@example.local', 'password' => 'pmpass', 'role' => 'pm'],
                        ['username' => 'admin@example.local', 'password' => 'adminpass', 'role' => 'admin'],
                    ];
                    $stmtIns = $pdo2->prepare("INSERT IGNORE INTO users (username, password, role) VALUES (?, ?, ?)");
                    foreach ($seed as $u) {
                        $stmtIns->execute([$u['username'], password_hash($u['password'], PASSWORD_DEFAULT), $u['role']]);
                    }
                }
                return $pdo2;
            } catch (PDOException $e2) {
                die('Failed to create database: ' . $e2->getMessage());
            }
        }
        die('Database connection failed: ' . $e->getMessage());
    }
}
