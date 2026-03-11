<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
$user = $_SESSION['user'];
$role = $user['role'];

require_once 'config.php';
require_once 'app/models/Project.php';
require_once 'app/models/Expense.php';

$db = getPDO();
$project_model = new Project($db);
$expense_model = new Expense($db);

// Get all projects
$all_projects = $project_model->all();

// Calculate metrics
$total_projects = count($all_projects);
$completed_projects = count(array_filter($all_projects, fn($p) => $p['status'] === 'completed'));
$active_projects = count(array_filter($all_projects, fn($p) => $p['status'] === 'active'));
$pending_projects = count(array_filter($all_projects, fn($p) => $p['status'] === 'pending'));

$total_budget = array_sum(array_map(fn($p) => $p['budget'] ?? 0, $all_projects));

// Get all expenses
try {
    $all_expenses = $expense_model->getAll();
} catch (Exception $e) {
    $all_expenses = [];
}

$total_expenses = array_sum(array_map(fn($e) => $e['amount'] ?? 0, $all_expenses));

// Get status distribution for pie chart
$status_distribution = [];
foreach ($all_projects as $p) {
    $status = $p['status'] ?? 'unknown';
    $status_distribution[$status] = ($status_distribution[$status] ?? 0) + 1;
}

// Get monthly expenses for bar chart (last 6 months)
$monthly_expenses = [];
$monthly_labels = [];
for ($i = 5; $i >= 0; $i--) {
    $date = date('Y-m', strtotime("-$i months"));
    $monthly_labels[] = date('M Y', strtotime($date . '-01'));
    $monthly_expenses[$date] = 0;
}

foreach ($all_expenses as $e) {
    if (!empty($e['transaction_date'])) {
        $month = date('Y-m', strtotime($e['transaction_date']));
        if (isset($monthly_expenses[$month])) {
            $monthly_expenses[$month] += $e['amount'] ?? 0;
        }
    }
}

$monthly_expense_values = array_values($monthly_expenses);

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
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="min-h-screen bg-gray-100">
  <div class="flex">
    <aside class="w-64 bg-white h-screen border-r overflow-y-auto">
      <div class="p-4 border-b">
        <h2 class="font-semibold text-lg">SalugValley</h2>
        <div class="text-xs text-gray-500">Signed in as <?php echo htmlspecialchars($user['email']); ?></div>
        <div class="text-xs text-gray-400 mt-1">Role: <?php echo ucfirst($user['role']); ?></div>
      </div>
      <nav class="p-4 space-y-2">
        <?php foreach ($nav as $item): ?>
          <a href="<?php echo $item['href']; ?>" class="block p-2 rounded hover:bg-gray-100 transition"><?php echo $item['label']; ?></a>
        <?php endforeach; ?>
      </nav>
      <div class="p-4 border-t mt-4">
        <a href="profile.php" class="block p-2 rounded hover:bg-gray-100 transition text-sm">My Profile</a>
        <a href="logout.php" class="block p-2 rounded hover:bg-red-50 text-red-600 transition text-sm mt-1">Logout</a>
      </div>
    </aside>

    <main class="flex-1 overflow-auto">
      <header class="bg-white border-b p-6 sticky top-0 z-10">
        <div class="flex items-center justify-between">
          <h1 class="text-3xl font-bold text-gray-800"><?php echo ucfirst($role); ?> Dashboard</h1>
          <div class="text-sm text-gray-600">
            <?php echo date('l, F j, Y'); ?>
          </div>
        </div>
      </header>

      <div class="p-6 space-y-6">
        <!-- Key Metrics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
          <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
            <div class="text-gray-500 text-sm font-semibold">Total Projects</div>
            <div class="text-3xl font-bold text-blue-600 mt-2"><?php echo $total_projects; ?></div>
            <div class="text-xs text-gray-400 mt-2">All projects</div>
          </div>

          <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
            <div class="text-gray-500 text-sm font-semibold">Active Projects</div>
            <div class="text-3xl font-bold text-green-600 mt-2"><?php echo $active_projects; ?></div>
            <div class="text-xs text-gray-400 mt-2">In progress</div>
          </div>

          <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
            <div class="text-gray-500 text-sm font-semibold">Total Budget</div>
            <div class="text-3xl font-bold text-purple-600 mt-2">₱<?php echo number_format($total_budget, 0); ?></div>
            <div class="text-xs text-gray-400 mt-2">All projects</div>
          </div>

          <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
            <div class="text-gray-500 text-sm font-semibold">Total Expenses</div>
            <div class="text-3xl font-bold text-red-600 mt-2">₱<?php echo number_format($total_expenses, 0); ?></div>
            <div class="text-xs text-gray-400 mt-2"><?php echo count($all_expenses); ?> transactions</div>
          </div>
        </div>

        <!-- Charts Row 1 -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
          <!-- Project Status Pie Chart -->
          <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="font-semibold text-lg text-gray-800 mb-4">Project Status Distribution</h3>
            <canvas id="statusChart" class="max-h-80"></canvas>
          </div>

          <!-- Monthly Expenses Bar Chart -->
          <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="font-semibold text-lg text-gray-800 mb-4">Monthly Expenses (Last 6 Months)</h3>
            <canvas id="expenseChart" class="max-h-80"></canvas>
          </div>
        </div>

        <!-- Charts Row 2 -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
          <!-- Budget vs Actual -->
          <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="font-semibold text-lg text-gray-800 mb-4">Budget vs Actual Spending</h3>
            <canvas id="budgetChart" class="max-h-80"></canvas>
          </div>

          <!-- Expense Category Breakdown -->
          <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="font-semibold text-lg text-gray-800 mb-4">Expenses by Category</h3>
            <canvas id="categoryChart" class="max-h-80"></canvas>
          </div>
        </div>

        <!-- Recent Projects Table -->
        <div class="bg-white p-6 rounded-lg shadow">
          <h3 class="font-semibold text-lg text-gray-800 mb-4">Recent Projects</h3>
          <div class="overflow-x-auto">
            <table class="w-full text-sm">
              <thead class="bg-gray-50 border-b">
                <tr>
                  <th class="px-4 py-3 text-left font-semibold text-gray-700">Contract ID</th>
                  <th class="px-4 py-3 text-left font-semibold text-gray-700">Project Name</th>
                  <th class="px-4 py-3 text-left font-semibold text-gray-700">Owner</th>
                  <th class="px-4 py-3 text-left font-semibold text-gray-700">Status</th>
                  <th class="px-4 py-3 text-left font-semibold text-gray-700">Budget</th>
                  <th class="px-4 py-3 text-left font-semibold text-gray-700">Start Date</th>
                </tr>
              </thead>
              <tbody class="divide-y">
                <?php 
                $recent = array_slice($all_projects, 0, 8);
                foreach ($recent as $project): 
                  $status_colors = [
                    'completed' => 'bg-green-100 text-green-800',
                    'active' => 'bg-blue-100 text-blue-800',
                    'pending' => 'bg-yellow-100 text-yellow-800',
                  ];
                  $status_class = $status_colors[$project['status']] ?? 'bg-gray-100 text-gray-800';
                ?>
                <tr class="hover:bg-gray-50">
                  <td class="px-4 py-3 text-gray-800 font-mono"><?php echo htmlspecialchars($project['contract_id']); ?></td>
                  <td class="px-4 py-3 text-gray-800"><?php echo htmlspecialchars($project['contract_name'] ?? 'N/A'); ?></td>
                  <td class="px-4 py-3 text-gray-800"><?php echo htmlspecialchars($project['owner'] ?? 'N/A'); ?></td>
                  <td class="px-4 py-3">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold <?php echo $status_class; ?>">
                      <?php echo ucfirst($project['status'] ?? 'unknown'); ?>
                    </span>
                  </td>
                  <td class="px-4 py-3 text-gray-800">₱<?php echo number_format($project['budget'] ?? 0, 0); ?></td>
                  <td class="px-4 py-3 text-gray-600">
                    <?php echo $project['start_date'] ? date('M d, Y', strtotime($project['start_date'])) : 'N/A'; ?>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
            <?php if (empty($recent)): ?>
            <div class="text-center py-8 text-gray-500">
              No projects yet. <a href="projects.php" class="text-blue-600 hover:underline">Create one now</a>
            </div>
            <?php endif; ?>
          </div>
        </div>

        <!-- Recent Expenses Table -->
        <div class="bg-white p-6 rounded-lg shadow">
          <h3 class="font-semibold text-lg text-gray-800 mb-4">Recent Expenses</h3>
          <div class="overflow-x-auto">
            <table class="w-full text-sm">
              <thead class="bg-gray-50 border-b">
                <tr>
                  <th class="px-4 py-3 text-left font-semibold text-gray-700">Date</th>
                  <th class="px-4 py-3 text-left font-semibold text-gray-700">Category</th>
                  <th class="px-4 py-3 text-left font-semibold text-gray-700">Description</th>
                  <th class="px-4 py-3 text-left font-semibold text-gray-700">Amount</th>
                  <th class="px-4 py-3 text-left font-semibold text-gray-700">Status</th>
                </tr>
              </thead>
              <tbody class="divide-y">
                <?php 
                $recent_expenses = array_slice($all_expenses, 0, 8);
                foreach ($recent_expenses as $exp): 
                  $status_colors = [
                    'approved' => 'bg-green-100 text-green-800',
                    'pending' => 'bg-yellow-100 text-yellow-800',
                    'rejected' => 'bg-red-100 text-red-800',
                  ];
                  $exp_status_class = $status_colors[$exp['status']] ?? 'bg-gray-100 text-gray-800';
                ?>
                <tr class="hover:bg-gray-50">
                  <td class="px-4 py-3 text-gray-600">
                    <?php echo date('M d, Y', strtotime($exp['transaction_date'])); ?>
                  </td>
                  <td class="px-4 py-3 text-gray-800 font-medium"><?php echo htmlspecialchars($exp['category'] ?? 'N/A'); ?></td>
                  <td class="px-4 py-3 text-gray-800"><?php echo htmlspecialchars($exp['description'] ?? 'N/A'); ?></td>
                  <td class="px-4 py-3 text-gray-800 font-semibold">₱<?php echo number_format($exp['amount'] ?? 0, 2); ?></td>
                  <td class="px-4 py-3">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold <?php echo $exp_status_class; ?>">
                      <?php echo ucfirst($exp['status'] ?? 'unknown'); ?>
                    </span>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
            <?php if (empty($recent_expenses)): ?>
            <div class="text-center py-8 text-gray-500">
              No expenses yet.
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </main>
  </div>

  <script>
    // Chart.js configuration
    Chart.defaults.font.family = "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif";
    
    // Project Status Pie Chart
    const statusCtx = document.getElementById('statusChart');
    if (statusCtx) {
      new Chart(statusCtx, {
        type: 'doughnut',
        data: {
          labels: <?php echo json_encode(array_map('ucfirst', array_keys($status_distribution))); ?>,
          datasets: [{
            data: <?php echo json_encode(array_values($status_distribution)); ?>,
            backgroundColor: [
              '#10b981', // green for completed
              '#3b82f6', // blue for active
              '#f59e0b', // amber for pending
              '#8b5cf6'  // purple for others
            ],
            borderColor: '#ffffff',
            borderWidth: 2
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: true,
          plugins: {
            legend: {
              position: 'bottom',
              labels: { padding: 15, usePointStyle: true }
            }
          }
        }
      });
    }

    // Monthly Expenses Bar Chart
    const expenseCtx = document.getElementById('expenseChart');
    if (expenseCtx) {
      new Chart(expenseCtx, {
        type: 'bar',
        data: {
          labels: <?php echo json_encode($monthly_labels); ?>,
          datasets: [{
            label: 'Expenses',
            data: <?php echo json_encode($monthly_expense_values); ?>,
            backgroundColor: '#ef4444',
            borderColor: '#dc2626',
            borderWidth: 1
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: true,
          plugins: {
            legend: { display: true, labels: { padding: 15 } }
          },
          scales: {
            y: {
              beginAtZero: true,
              ticks: { callback: function(value) { return '₱' + value.toLocaleString(); } }
            }
          }
        }
      });
    }

    // Budget vs Actual Chart
    const budgetCtx = document.getElementById('budgetChart');
    if (budgetCtx) {
      const projectData = <?php echo json_encode($all_projects); ?>;
      const topProjects = projectData.slice(0, 5);
      
      const budgetAmounts = topProjects.map(p => p.budget || 0);
      const spentAmounts = topProjects.map(p => {
        const projectExpenses = <?php echo json_encode($all_expenses); ?>.filter(e => e.project_id === p.project_id);
        return projectExpenses.reduce((sum, e) => sum + (e.amount || 0), 0);
      });
      
      new Chart(budgetCtx, {
        type: 'bar',
        data: {
          labels: topProjects.map(p => p.contract_name || 'Project'),
          datasets: [
            {
              label: 'Budget',
              data: budgetAmounts,
              backgroundColor: '#10b981'
            },
            {
              label: 'Spent',
              data: spentAmounts,
              backgroundColor: '#ef4444'
            }
          ]
        },
        options: {
          responsive: true,
          maintainAspectRatio: true,
          plugins: {
            legend: { labels: { padding: 15 } }
          },
          scales: {
            y: {
              beginAtZero: true,
              ticks: { callback: function(value) { return '₱' + value.toLocaleString(); } }
            }
          }
        }
      });
    }

    // Expense Category Chart
    const categoryCtx = document.getElementById('categoryChart');
    if (categoryCtx) {
      const categoryData = <?php echo json_encode($all_expenses); ?>;
      const categories = {};
      
      categoryData.forEach(exp => {
        const cat = exp.category || 'Other';
        categories[cat] = (categories[cat] || 0) + (exp.amount || 0);
      });
      
      new Chart(categoryCtx, {
        type: 'bar',
        data: {
          labels: Object.keys(categories),
          datasets: [{
            label: 'Amount',
            data: Object.values(categories),
            backgroundColor: '#8b5cf6',
            borderColor: '#7c3aed',
            borderWidth: 1
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: true,
          indexAxis: 'y',
          plugins: {
            legend: { display: true, labels: { padding: 15 } }
          },
          scales: {
            x: {
              beginAtZero: true,
              ticks: { callback: function(value) { return '₱' + value.toLocaleString(); } }
            }
          }
        }
      });
    }
  </script>
</body>
</html>
