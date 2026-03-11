<?php
// Test login with detailed debugging
require_once 'config.php';
require_once 'app/models/User.php';

$username = 'pm@salugvalley.com';
$password = 'password';
$role = 'pm';

echo "=== Login Debug Test ===\n";
echo "Username: $username\n";
echo "Password: $password\n";
echo "Role: $role\n\n";

// Get database connection
$conn = getPDO();

if (!$conn) {
    echo "ERROR: Could not connect to database\n";
    exit(1);
}

echo "✓ Database connected\n\n";

// Step 1: Direct query to check if user exists
echo "Step 1: Direct database query\n";
$stmt = $conn->prepare("SELECT user_id, email, password_hash, role FROM users WHERE email = ? AND role = ?");
$stmt->execute([$username, 'project_manager']);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    echo "✓ User found\n";
    echo "  user_id: " . $user['user_id'] . "\n";
    echo "  email: " . $user['email'] . "\n";
    echo "  role: " . $user['role'] . "\n";
    echo "  password_hash: " . substr($user['password_hash'], 0, 20) . "...\n\n";
} else {
    echo "✗ User NOT found\n";
    echo "  Searching for email='$username' with role='project_manager'\n\n";
}

// Step 2: Test password verification
if ($user) {
    echo "Step 2: Password verification\n";
    $result = password_verify($password, $user['password_hash']);
    echo "password_verify(\"".$password."\", \"\"..\") = " . ($result ? "true" : "false") . "\n\n";
}

// Step 3: Test User::findByUsernameAndRole
echo "Step 3: User model findByUsernameAndRole\n";
$user_model = new User($conn);
$found_user = $user_model->findByUsernameAndRole($username, 'project_manager');

if ($found_user) {
    echo "✓ User model found user\n";
    echo json_encode($found_user, JSON_PRETTY_PRINT) . "\n\n";
} else {
    echo "✗ User model did NOT find user\n\n";
}

// Step 4: Test with role mapping
echo "Step 4: Test with role mapping (pm -> project_manager)\n";
$role_mapped = $role === 'pm' ? 'project_manager' : $role;
echo "Original role: '$role' -> Mapped role: '$role_mapped'\n";
$user_with_mapping = $user_model->findByUsernameAndRole($username, $role_mapped);

if ($user_with_mapping) {
    echo "✓ User model found user with mapped role\n";
    echo json_encode($user_with_mapping, JSON_PRETTY_PRINT) . "\n";
} else {
    echo "✗ User model did NOT find user with mapped role\n";
}
?>
