<?php
require_once 'config.php';

$correct_hash = '$2y$10$k69KJQuL8RJ6V7U9I0gpc.7N5eSu9WyUhcSEn2uN/ZRydXdaz8XuS';

$db = getPDO();

echo "Fixing owner password hash...\n";

// Use prepared statement to fix the hash
$stmt = $db->prepare("UPDATE owner SET password = ? WHERE ownerID > 0");
$result = $stmt->execute([$correct_hash]);

if ($result) {
    echo "✓ Owner password updated\n\n";
    
    // Verify
    $verify_stmt = $db->prepare("SELECT ownerID, owner_name, email, password FROM owner");
    $verify_stmt->execute();
    $owner = $verify_stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "Verification:\n";
    echo "  Name: " . $owner['owner_name'] . "\n";
    echo "  Email: " . $owner['email'] . "\n";
    echo "  Hash: " . $owner['password'] . "\n";
    echo "  Hash matches: " . ($owner['password'] === $correct_hash ? "YES" : "NO") . "\n\n";
    
    // Test password verify
    $test = password_verify('password', $owner['password']);
    echo "password_verify('password', hash) = " . ($test ? "true ✓" : "false ✗") . "\n";
} else {
    echo "✗ Failed to update\n";
}
?>
