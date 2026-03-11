<?php
require_once __DIR__ . '/../config.php';

$role = isset($_GET['role']) ? $_GET['role'] : null;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $role) {
  $username = $_POST['username'] ?? '';
  $password = $_POST['password'] ?? '';

  try {
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? AND role = ? LIMIT 1');
    $stmt->execute([$username, $role]);
    $u = $stmt->fetch();
    if ($u && password_verify($password, $u['password'])) {
      $_SESSION['user'] = ['id' => $u['id'], 'username' => $u['username'], 'role' => $u['role']];
      header('Location: dashboard.php');
      exit;
    } else {
      $error = 'Invalid credentials for ' . htmlspecialchars($role);
    }
  } catch (Exception $e) {
    $error = 'Login error: ' . $e->getMessage();
  }
}

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - <?php echo $role ? ucfirst($role) : 'Portal'; ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center">
  <div class="w-full max-w-md p-6">
    <div class="bg-white rounded shadow p-6">
      <h2 class="text-xl font-semibold mb-4"><?php echo $role ? ucfirst($role) : 'Select Portal'; ?> Login</h2>

      <?php if (!$role): ?>
        <p class="mb-4">Choose a portal:</p>
        <div class="space-y-2">
          <a class="block p-3 bg-blue-50 rounded" href="login.php?role=owner">Owner Portal</a>
          <a class="block p-3 bg-blue-50 rounded" href="login.php?role=pm">Project Manager Portal</a>
          <a class="block p-3 bg-blue-50 rounded" href="login.php?role=admin">Admin Portal</a>
        </div>
      <?php else: ?>
        <?php if ($error): ?><div class="text-red-600 mb-3"><?php echo $error; ?></div><?php endif; ?>
        <form method="post" action="?role=<?php echo htmlspecialchars($role); ?>">
          <label class="block mb-2 text-sm">Username</label>
          <input name="username" class="w-full p-2 border rounded mb-3" placeholder="username@example.local" required>

          <label class="block mb-2 text-sm">Password</label>
          <input name="password" type="password" class="w-full p-2 border rounded mb-4" required>

          <button class="w-full py-2 bg-blue-600 text-white rounded">Sign in as <?php echo ucfirst($role); ?></button>
        </form>

        <p class="mt-4 text-sm text-gray-600">Sample credentials (starter):</p>
        <ul class="text-xs text-gray-700 mt-2 space-y-1">
          <li>Owner: owner@example.local / ownerpass</li>
          <li>Project Manager: pm@example.local / pmpass</li>
          <li>Admin: admin@example.local / adminpass</li>
        </ul>
      <?php endif; ?>

    </div>
    <p class="text-center text-xs mt-4 text-gray-500"><a href="index.php" class="underline">Back to portals</a></p>
  </div>
</body>
</html>
