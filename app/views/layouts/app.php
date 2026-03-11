<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salug Valley - Project Management</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
    <style>
        :root {
            --sv-primary: #0066cc;
            --sv-secondary: #004d99;
            --sv-muted: #f0f0f0;
            --sv-gray-300: #d0d0d0;
            --sv-gray-600: #666666;
            --sv-gray-700: #333333;
            --sv-gray-900: #111111;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f9f9f9;
        }
        
        .sv-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .sv-primary { color: var(--sv-primary); }
        .sv-secondary { color: var(--sv-secondary); }
        .sv-muted { background-color: var(--sv-muted); }
        .sv-gray-600 { color: var(--sv-gray-600); }
        .sv-gray-700 { color: var(--sv-gray-700); }
        
        .bg-sv-primary { background-color: var(--sv-primary); }
        .bg-sv-secondary { background-color: var(--sv-secondary); }
        .bg-sv-muted { background-color: var(--sv-muted); }
        
        .text-sv-primary { color: var(--sv-primary); }
        .text-sv-secondary { color: var(--sv-secondary); }
        .text-sv-gray-600 { color: var(--sv-gray-600); }
        .text-sv-gray-700 { color: var(--sv-gray-700); }
        .text-sv-gray-900 { color: var(--sv-gray-900); }
        
        .border-sv-primary { border-color: var(--sv-primary); }
        .border-sv-gray-300 { border-color: var(--sv-gray-300); }
        .border-sv-gray-200 { border-color: #e0e0e0; }
        
        .hover\:bg-sv-primary:hover { background-color: var(--sv-primary); }
        .hover\:bg-sv-muted:hover { background-color: var(--sv-muted); }
        .hover\:bg-sv-secondary:hover { background-color: var(--sv-secondary); }
        
        /* Navigation */
        nav {
            background-color: var(--sv-primary);
            padding: 15px 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        nav a {
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            display: inline-block;
            font-weight: 500;
            transition: background-color 0.3s;
        }
        
        nav a:hover {
            background-color: var(--sv-secondary);
        }
        
        nav a.active {
            background-color: var(--sv-secondary);
            border-bottom: 3px solid #fff;
        }
        
        /* Header */
        header {
            background-color: #fff;
            border-bottom: 1px solid #e0e0e0;
            padding: 20px 0;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="sv-container flex justify-between items-center">
            <div class="text-white font-bold text-xl">
                <a href="?page=home" class="no-underline text-white">SV Project Manager</a>
            </div>
            <div>
                <?php if (isset($_SESSION['user'])): ?>
                    <a href="?page=dashboard">Dashboard</a>
                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                        <a href="?page=admin_dashboard">Admin</a>
                    <?php elseif ($_SESSION['user']['role'] === 'project_manager'): ?>
                        <a href="?page=pm_dashboard">PM</a>
                    <?php elseif ($_SESSION['user']['role'] === 'owner'): ?>
                        <a href="?page=owner_dashboard">Portfolio</a>
                    <?php endif; ?>
                    <a href="?page=logout" style="float: right;">Logout</a>
                <?php else: ?>
                    <a href="?page=login">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Header Section -->
    <header>
        <div class="sv-container">
            <div class="flex justify-between items-center">
                <div>
                    <?php if (isset($_SESSION['user'])): ?>
                        <p class="text-sv-gray-700">
                            Welcome, <strong><?php echo htmlspecialchars($_SESSION['user']['full_name'] ?? $_SESSION['user']['name'] ?? 'User'); ?></strong>
                        </p>
                        <p class="text-xs text-sv-gray-600">Role: <?php echo htmlspecialchars($_SESSION['user']['role']); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="py-6">
        <?php echo $content ?? ''; ?>
    </main>

    <!-- Footer -->
    <footer class="bg-sv-muted border-t border-sv-gray-300 mt-12 py-6">
        <div class="sv-container text-center text-sv-gray-600 text-sm">
            <p>&copy; 2024 Salug Valley Project Management System. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
