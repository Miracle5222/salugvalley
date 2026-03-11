<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/app/models/User.php';

echo "===== Testing Login =====\n\n";

$testCases = [
    ['admin@example.local', 'adminpass', 'admin'],
    ['pm@example.local', 'pmpass', 'pm'],
    ['owner@example.local', 'ownerpass', 'owner']
];

foreach ($testCases as [$username, $password, $role]) {
    echo "Testing: $username ($role)\n";
    $user = User::findByUsernameAndRole($username, $role);
    
    if ($user) {
        echo "  ✓ User found\n";
        $passVerify = password_verify($password, $user['password']);
        echo "  " . ($passVerify ? "✓" : "✗") . " Password verification: " . ($passVerify ? "MATCH" : "NO MATCH") . "\n";
    } else {
        echo "  ✗ User not found\n";
    }
    echo "\n";
}
