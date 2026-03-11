<?php
require_once __DIR__ . '/../config.php';
if (!isset($_SESSION['user'])) { header('Location: index.php'); exit; }
$user = $_SESSION['user'];
$role = $user['role'];
if (!in_array($role, ['owner','pm','admin'])) { die('Unauthorized'); }

$pdo = getPDO();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $start_date = $_POST['start_date'] ?: null;
    $end_date = $_POST['end_date'] ?: null;

    if ($title === '') { $error = 'Title is required.'; }
    else {
        $stmt = $pdo->prepare('INSERT INTO projects (title, description, start_date, end_date, created_by) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$title, $description, $start_date, $end_date, $user['id'] ?? null]);
        header('Location: projects.php');
        exit;
    }
}

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Create Project</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100 flex items-start justify-center p-6">
  <div class="w-full max-w-2xl">
    <div class="bg-white p-6 rounded shadow">
      <h1 class="text-xl font-semibold mb-4">New Project</h1>
      <?php if ($error): ?><div class="text-red-600 mb-3"><?php echo $error; ?></div><?php endif; ?>
      <form method="post">
        <label class="block mb-2 text-sm">Title</label>
        <input name="title" class="w-full p-2 border rounded mb-3" required>

        <label class="block mb-2 text-sm">Description</label>
        <textarea name="description" class="w-full p-2 border rounded mb-3" rows="4"></textarea>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block mb-2 text-sm">Start Date</label>
            <input type="date" name="start_date" class="w-full p-2 border rounded">
          </div>
          <div>
            <label class="block mb-2 text-sm">End Date</label>
            <input type="date" name="end_date" class="w-full p-2 border rounded">
          </div>
        </div>

        <div class="mt-4">
          <button class="py-2 px-4 bg-blue-600 text-white rounded">Create</button>
          <a href="projects.php" class="ml-3 text-sm text-gray-600">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
