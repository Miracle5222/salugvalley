<?php
require_once 'config.php';
require_once 'app/models/User.php';

$conn = getPDO();

// Simulate login attempt
$email = 'pm@salugvalley.com';
$password = 'password';
$role = 'pm';
$role_mapped = $role === 'pm' ? 'project_manager' : $role;

echo "=== Testing Login Flow ===\n";
echo "Email: $email\n";
echo "Password: $password\n";
echo "Role: $role -> $role_mapped\n\n";

// Step 1: Find user
$user_model = new User($conn);
$user = $user_model->findByUsernameAndRole($email, $role_mapped);

if (!$user) {
    echo "✗ FAILED: User not found\n";
    exit(1);
}

echo "✓ User found\n";
echo "  ID: " . $user['user_id'] . "\n";
echo "  Email: " . $user['email'] . "\n";
echo "  Full Name: " . $user['full_name'] . "\n";
echo "  Role: " . $user['role'] . "\n\n";

// Step 2: Verify password
if (!password_verify($password, $user['password_hash'])) {
    echo "✗ FAILED: Password verification failed\n";
    exit(1);
}

echo "✓ Password verified\n\n";

// Step 3: Simulate session creation
echo "✓ Login successful!\n";
echo "  Would create session:\n";
echo "    \$_SESSION['user_id'] = " . $user['user_id'] . "\n";
echo "    \$_SESSION['email'] = " . $user['email'] . "\n";
echo "    \$_SESSION['role'] = " . $user['role'] . "\n";
echo "    \$_SESSION['full_name'] = " . $user['full_name'] . "\n";
?>
