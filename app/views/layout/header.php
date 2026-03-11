<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SalugValley</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="/salugvalley/public/assets/theme.css">
  <script defer src="/salugvalley/public/assets/theme.js"></script>
</head>
<body class="min-h-screen sv-body">
  <div class="sv-overlay"></div>

  <!-- Top header: shows user info, notifications and logout when logged in -->
  <header class="w-full bg-blue-600 shadow-sm z-40 no-print">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-14">
        <div class="flex items-center gap-3">
          <button id="sv-toggle-sidebar" class="md:hidden p-1 rounded text-white sv-btn" title="Toggle menu">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>
          <a href="index.php" class="flex items-center gap-3">
            <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-blue-700 rounded flex items-center justify-center text-white font-bold">SV</div>
            <span class="font-semibold text-white">SalugValley</span>
          </a>
        </div>

        <div class="flex items-center gap-4">
          <?php if (!empty($_SESSION['user'])): ?>
            <?php $user = $_SESSION['user']; ?>

            <!-- Profile dropdown -->
            <div class="relative">
              <button id="profileBtn" class="flex items-center gap-2 p-1  rounded hover:bg-blue-500/10">
                <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center text-sm font-semibold text-blue-600"><?php echo strtoupper(substr($user['first_name'] ?? $user['email'] ?? '',0,1)); ?></div>
                <span class="hidden sm:inline text-white font-medium"><?php echo htmlspecialchars((trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) ?: ($user['email'] ?? ''))); ?></span>
                <svg class="h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
              </button>

              <div id="profileMenu" class="hidden absolute right-0 mt-2 w-44 bg-white border rounded shadow-lg py-2 z-50">
                <a href="index.php?page=profile" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Profile</a>
                <div class="border-t my-1"></div>
                <a href="index.php?page=logout" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Logout</a>
              </div>
            </div>

          <?php else: ?>
            <a href="index.php?page=login" class="px-4 py-1 text-sm bg-white text-blue-600 rounded">Sign in</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </header>

  <script>
    // Profile dropdown toggle
    document.addEventListener('click', function(e){
      const btn = document.getElementById('profileBtn');
      const menu = document.getElementById('profileMenu');
      if (!btn || !menu) return;
      if (btn.contains(e.target)) {
        menu.classList.toggle('hidden');
      } else if (!menu.contains(e.target)) {
        menu.classList.add('hidden');
      }
    });
  </script>
