<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
$user = $_SESSION['user'];
$role = $user['role'];

function nav_items_for_role($role) {
    $common = [
      ['label' => 'Overview', 'href' => 'dashboard.php'],
      ['label' => 'Projects', 'href' => 'projects.php'],
      ['label' => 'Tasks', 'href' => '#'],
    ];
    if ($role === 'owner') {
        $common[] = ['label' => 'Financials', 'href' => '#'];
    }
    if ($role === 'pm') {
        $common[] = ['label' => 'Team', 'href' => '#'];
    }
    if ($role === 'admin') {
        $common[] = ['label' => 'User Management', 'href' => '#'];
        $common[] = ['label' => 'Settings', 'href' => '#'];
    }
    return $common;
}

$nav = nav_items_for_role($role);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo ucfirst($role); ?> Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100">
  <div class="flex">
    <aside class="w-64 bg-white h-screen border-r">
      <div class="p-4 border-b">
        <h2 class="font-semibold">SalugValley</h2>
        <div class="text-xs text-gray-500">Signed in as <?php echo htmlspecialchars($user['username']); ?></div>
      </div>
      <nav class="p-4 space-y-2">
        <?php foreach ($nav as $item): ?>
          <a href="<?php echo $item['href']; ?>" class="block p-2 rounded hover:bg-gray-50"><?php echo $item['label']; ?></a>
        <?php endforeach; ?>
      </nav>
    </aside>

    <main class="flex-1 p-6">
      <header class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold"><?php echo ucfirst($role); ?> Dashboard</h1>
        <div class="space-x-3">
          <a href="logout.php" class="text-sm text-red-600">Logout</a>
        </div>
      </header>

      <section class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-4 rounded shadow">
          <h3 class="font-medium">Welcome, <?php echo htmlspecialchars($user['username']); ?></h3>
          <p class="text-sm text-gray-600 mt-2">This is a starter dashboard. Expand with project lists, metrics, and integrations.</p>
        </div>

        <div class="bg-white p-4 rounded shadow">
          <h3 class="font-medium">Quick Links</h3>
          <ul class="mt-3 text-sm space-y-2">
            <?php foreach ($nav as $item): ?>
              <li><a class="text-blue-600 hover:underline" href="<?php echo $item['href']; ?>"><?php echo $item['label']; ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </section>
    </main>
  </div>
</body>
</html>
