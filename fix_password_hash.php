<?php
require_once 'config.php';

$conn = getPDO();

// The correct hash that should be stored
$correct_hash = '$2y$10$k69KJQuL8RJ6V7U9I0gpc.7N5eSu9WyUhcSEn2uN/ZRydXdaz8XuS';

// Update all users with the same password
$stmt = $conn->prepare("UPDATE users SET password_hash = ? WHERE user_id > 0");
$result = $stmt->execute([$correct_hash]);

if ($result) {
    echo "✓ Updated all user passwords\n";
    
    // Verify the update
    $verify = $conn->query("SELECT user_id, email, password_hash FROM users WHERE user_id = 2");
    $user = $verify->fetch();
    
    echo "\nVerification:\n";
    echo "User: " . $user['email'] . "\n";
    echo "Hash: " . $user['password_hash'] . "\n";
    echo "Hash matches correct hash: " . ($user['password_hash'] === $correct_hash ? "YES" : "NO") . "\n";
    
    // Test password verify
    $test = password_verify('password', $user['password_hash']);
    echo "password_verify('password', hash) = " . ($test ? "true" : "false") . "\n";
} else {
    echo "✗ Failed to update passwords\n";
}
?>
