<?php

class ProfileController {
    private $pdo;

    public function __construct($database) {
        $this->pdo = $database;
    }

    public function view() {
        // Check if user is logged in
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $userId = $_SESSION['user']['id'] ?? null;
        if (!$userId) {
            header('Location: index.php?page=login');
            exit;
        }

        // Load User model
        require_once __DIR__ . '/../models/User.php';
        $user = User::findById($userId);

        if (!$user) {
            header('Location: index.php?page=login');
            exit;
        }

        $error = null;
        $success = null;

        require_once __DIR__ . '/../views/profile.php';
    }

    public function update() {
        // Check if user is logged in
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=profile');
            exit;
        }

        $userId = $_SESSION['user']['id'] ?? null;
        $email = $_POST['email'] ?? null;
        $fullName = $_POST['full_name'] ?? null;
        $phone = $_POST['phone'] ?? null;
        $role = $_POST['role'] ?? null;
        $password = $_POST['password'] ?? null;

        // Validation
        if (!$email || !$fullName || !$role) {
            $_SESSION['profile_error'] = 'Email, full name, and role are required.';
            header('Location: index.php?page=profile');
            exit;
        }

        // Load User model and update
        require_once __DIR__ . '/../models/User.php';
        
        try {
            if ($password) {
                // Update password
                $pdo = $this->pdo;
                $stmt = $pdo->prepare('UPDATE users SET email = ?, full_name = ?, phone = ?, role = ?, password_hash = ? WHERE user_id = ?');
                $passwordHash = password_hash($password, PASSWORD_BCRYPT);
                $success = $stmt->execute([$email, $fullName, $phone, $role, $passwordHash, $userId]);
            } else {
                $pdo = $this->pdo;
                $stmt = $pdo->prepare('UPDATE users SET email = ?, full_name = ?, phone = ?, role = ? WHERE user_id = ?');
                $success = $stmt->execute([$email, $fullName, $phone, $role, $userId]);
            }

            if ($success && $stmt->rowCount() > 0) {
                // Reload user from database to verify update
                $updatedUser = User::findById($userId);
                if ($updatedUser) {
                    // Update session with fresh data
                    $_SESSION['user']['email'] = $updatedUser['email'];
                    $_SESSION['user']['full_name'] = $updatedUser['full_name'];
                    $_SESSION['user']['role'] = $updatedUser['role'];
                    $_SESSION['user']['phone'] = $updatedUser['phone'] ?? null;
                    $_SESSION['profile_success'] = 'Profile updated successfully.';
                } else {
                    $_SESSION['profile_error'] = 'Update completed but failed to reload data.';
                }
            } else {
                $_SESSION['profile_error'] = 'Failed to update profile. No rows were affected. Please try again.';
            }
        } catch (Exception $e) {
            $_SESSION['profile_error'] = 'Database error: ' . $e->getMessage();
        }

        header('Location: index.php?page=profile');
        exit;
    }
}
