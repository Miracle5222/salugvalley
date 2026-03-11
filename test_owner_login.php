<?php
require_once 'config.php';

$email = 'dpwh@gmail.com';
$password = 'password';

$db = getPDO();

// Test owner login
echo "=== Testing Owner Login ===\n";
echo "Email: $email\n";
echo "Password: $password\n\n";

$stmt = $db->prepare("SELECT * FROM owner WHERE email = ? LIMIT 1");
$stmt->execute([$email]);
$owner = $stmt->fetch(PDO::FETCH_ASSOC);

if ($owner) {
    echo "✓ Owner found\n";
    echo "  Name: " . $owner['owner_name'] . "\n";
    echo "  Email: " . $owner['email'] . "\n";
    echo "  Password hash: " . substr($owner['password'], 0, 30) . "...\n\n";
    
    $verify = password_verify($password, $owner['password']);
    echo "Password verification: " . ($verify ? "✓ PASS" : "✗ FAIL") . "\n";
    
    if ($verify) {
        echo "\n✓ Owner login should work!\n";
    }
} else {
    echo "✗ Owner not found\n";
}
?>
