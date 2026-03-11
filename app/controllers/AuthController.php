<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    public static function login() {
        $role = $_GET['role'] ?? null;
        $error = '';
        
        // Map short role names to full role names
        $roleMap = [
            'pm' => 'project_manager',
            'admin' => 'admin',
            'owner' => 'owner'
        ];
        
        $mappedRole = isset($roleMap[$role]) ? $roleMap[$role] : $role;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $role) {
            // authenticate by email (username column removed)
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            require_once __DIR__ . '/../models/User.php';
            
            // Special handling for owner role - check owner table
            if ($mappedRole === 'owner') {
                $db = getPDO();
                $stmt = $db->prepare("SELECT * FROM owner WHERE email = ? LIMIT 1");
                $stmt->execute([$email]);
                $owner = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($owner) {
                    if (password_verify($password, $owner['password'])) {
                        $_SESSION['user'] = [
                            'user_id' => $owner['ownerID'],
                            'id' => $owner['ownerID'],
                            'email' => $owner['email'],
                            'full_name' => $owner['owner_name'] ?? null,
                            'role' => 'owner'
                        ];
                        header('Location: index.php?page=dashboard');
                        exit;
                    } else {
                        $error = 'Invalid password.';
                    }
                } else {
                    $error = 'User not found for owner.';
                }
            } else {
                // For other roles, use users table
                $u = User::findByUsernameAndRole($email, $mappedRole);
                
                if ($u) {
                    if (password_verify($password, $u['password_hash'])) {
                        $_SESSION['user'] = ['id' => $u['user_id'], 'email' => $u['email'], 'full_name' => $u['full_name'] ?? null, 'role' => $u['role']];
                        header('Location: index.php?page=dashboard');
                        exit;
                    } else {
                        $error = 'Invalid password.';
                    }
                } else {
                    $error = 'User not found for ' . htmlspecialchars($mappedRole) . '.';
                }
            }
        }
        include __DIR__ . '/../views/auth/login.php';
    }

    public static function logout() {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        session_destroy();
        header('Location: index.php');
        exit;
    }
}
