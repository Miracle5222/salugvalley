<?php
require_once __DIR__ . '/../config.php';
if (!isset($_SESSION['user'])) { header('Location: index.php'); exit; }
$user = $_SESSION['user'];
$role = $user['role'];

$pdo = getPDO();
$projects = $pdo->query('SELECT p.*, u.username AS creator FROM projects p LEFT JOIN users u ON p.created_by = u.id ORDER BY p.created_at DESC')->fetchAll();

function can_modify($role) {
    return in_array($role, ['owner', 'pm', 'admin']);
}

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Projects</title>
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
        <a href="dashboard.php" class="block p-2 rounded hover:bg-gray-50">Overview</a>
        <a href="projects.php" class="block p-2 rounded bg-gray-50">Projects</a>
        <a href="logout.php" class="block p-2 rounded">Logout</a>
      </nav>
    </aside>

    <main class="flex-1 p-6">
      <header class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold">Projects</h1>
        <?php if (can_modify($role)): ?>
          <a href="project_create.php" class="py-2 px-3 bg-blue-600 text-white rounded">New Project</a>
        <?php endif; ?>
      </header>

      <section>
        <?php if (empty($projects)): ?>
          <div class="bg-white p-4 rounded shadow">No projects yet.</div>
        <?php else: ?>
          <div class="grid gap-4">
            <?php foreach ($projects as $p): ?>
              <div class="bg-white p-4 rounded shadow flex justify-between items-start">
                <div>
                  <h3 class="font-medium"><?php echo htmlspecialchars($p['title']); ?></h3>
                  <div class="text-xs text-gray-500">By <?php echo htmlspecialchars($p['creator'] ?? 'Unknown'); ?> • <?php echo htmlspecialchars($p['created_at']); ?></div>
                  <p class="text-sm mt-2 text-gray-700"><?php echo nl2br(htmlspecialchars($p['description'])); ?></p>
                </div>
                <div class="space-x-2">
                  <?php if (can_modify($role)): ?>
                    <a href="project_edit.php?id=<?php echo $p['id']; ?>" class="text-sm text-blue-600">Edit</a>
                    <a href="project_delete.php?id=<?php echo $p['id']; ?>" class="text-sm text-red-600" onclick="return confirm('Delete project?')">Delete</a>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </section>
    </main>
  </div>
</body>
</html>
