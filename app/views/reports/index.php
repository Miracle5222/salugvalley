<?php include __DIR__ . '/../layout/header.php'; ?>

<style>
  @media print {
    body, * {
      background: transparent !important;
      color: black !important;
      text-shadow: none !important;
      box-shadow: none !important;
    }
    
    .no-print {
      display: none !important;
    }
    
    .print-only {
      display: block !important;
    }
    
    .page-break {
      page-break-after: always;
      margin-bottom: 2cm;
    }
    
    table {
      width: 100%;
      border-collapse: collapse;
    }
    
    th, td {
      border: 1px solid #000;
      padding: 8px;
      text-align: left;
    }
    
    th {
      background-color: #f3f4f6 !important;
      font-weight: bold;
    }
  }
  
  .print-only {
    display: none;
  }
</style>

<div class="flex">
  <?php include __DIR__ . '/../layout/sidebar.php'; ?>
  
  <main class="flex-1 overflow-auto">
    <div class="p-6 space-y-6">
      <!-- Header -->
      <div class="flex justify-between items-start no-print">
        <h1 class="text-3xl font-bold text-gray-800">Reports & Analytics</h1>
        <button onclick="window.print()" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
          🖨️ Print Report
        </button>
      </div>

      <!-- Report Title (Print Only) -->
      <div class="print-only text-center mb-4 border-b pb-4">
        <h1 class="text-2xl font-bold">SalugValley Project & Financial Report</h1>
        <p class="text-gray-600">Generated on: <?php echo date('F j, Y \a\t g:i A'); ?></p>
        <p class="text-gray-600">Prepared for: <?php echo htmlspecialchars($user['full_name'] ?? $user['email']); ?></p>
      </div>

      <!-- Executive Summary Section -->
      <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 pb-4 border-b">Executive Summary</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
          <div class="p-4 bg-blue-50 rounded">
            <div class="text-gray-600 text-sm font-semibold">Total Projects</div>
            <div class="text-3xl font-bold text-blue-600 mt-2"><?php echo $total_projects; ?></div>
          </div>
          
          <div class="p-4 bg-green-50 rounded">
            <div class="text-gray-600 text-sm font-semibold">Completed</div>
            <div class="text-3xl font-bold text-green-600 mt-2"><?php echo $completed_projects; ?></div>
          </div>
          
          <div class="p-4 bg-yellow-50 rounded">
            <div class="text-gray-600 text-sm font-semibold">Active</div>
            <div class="text-3xl font-bold text-yellow-600 mt-2"><?php echo $active_projects; ?></div>
          </div>
          
          <div class="p-4 bg-orange-50 rounded">
            <div class="text-gray-600 text-sm font-semibold">Pending</div>
            <div class="text-3xl font-bold text-orange-600 mt-2"><?php echo $pending_projects; ?></div>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div class="p-4 bg-purple-50 rounded border-l-4 border-purple-600">
            <div class="text-gray-600 text-sm font-semibold">Total Budget</div>
            <div class="text-2xl font-bold text-purple-600 mt-2">₱<?php echo number_format($total_budget, 0); ?></div>
          </div>
          
          <div class="p-4 bg-red-50 rounded border-l-4 border-red-600">
            <div class="text-gray-600 text-sm font-semibold">Total Expenses</div>
            <div class="text-2xl font-bold text-red-600 mt-2">₱<?php echo number_format($total_expenses, 0); ?></div>
          </div>
          
          <div class="p-4 bg-indigo-50 rounded border-l-4 border-indigo-600">
            <div class="text-gray-600 text-sm font-semibold">Remaining Budget</div>
            <div class="text-2xl font-bold text-indigo-600 mt-2">₱<?php echo number_format($remaining_budget, 0); ?></div>
          </div>
        </div>

        <?php if ($total_budget > 0): ?>
        <div class="mt-6">
          <div class="text-gray-600 text-sm font-semibold mb-2">Budget Utilization</div>
          <div class="w-full bg-gray-200 rounded-full h-6 overflow-hidden">
            <?php $percentage = ($total_expenses / $total_budget) * 100; ?>
            <div class="bg-gradient-to-r from-blue-600 to-blue-400 h-full flex items-center justify-center text-white text-xs font-bold" style="width: <?php echo min($percentage, 100); ?>%">
              <?php echo round($percentage, 1); ?>%
            </div>
          </div>
          <p class="text-xs text-gray-500 mt-1">Expenses: ₱<?php echo number_format($total_expenses, 0); ?> of ₱<?php echo number_format($total_budget, 0); ?></p>
        </div>
        <?php endif; ?>
      </div>

      <!-- Detailed Projects Report -->
      <div class="bg-white p-6 rounded-lg shadow page-break">
        <h2 class="text-2xl font-bold text-gray-800 mb-4 pb-4 border-b">Projects Overview</h2>
        
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="bg-gray-100 border-b">
              <tr>
                <th class="px-4 py-3 text-left">Contract ID</th>
                <th class="px-4 py-3 text-left">Project Name</th>
                <th class="px-4 py-3 text-left">Owner</th>
                <th class="px-4 py-3 text-left">Status</th>
                <th class="px-4 py-3 text-right">Budget</th>
                <th class="px-4 py-3 text-right">Expenses</th>
                <th class="px-4 py-3 text-right">Balance</th>
                <th class="px-4 py-3 text-left">Start Date</th>
              </tr>
            </thead>
            <tbody class="divide-y">
              <?php foreach ($projects as $project): ?>
              <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-mono text-gray-700"><?php echo htmlspecialchars($project['contract_id']); ?></td>
                <td class="px-4 py-3 text-gray-800"><?php echo htmlspecialchars($project['contract_name'] ?? 'N/A'); ?></td>
                <td class="px-4 py-3 text-gray-800"><?php echo htmlspecialchars($project['owner'] ?? 'N/A'); ?></td>
                <td class="px-4 py-3">
                  <?php 
                  $status_badges = [
                    'completed' => '✓ Completed',
                    'active' => '◐ Active',
                    'pending' => '⧗ Pending'
                  ];
                  echo $status_badges[$project['status']] ?? ucfirst($project['status']);
                  ?>
                </td>
                <td class="px-4 py-3 text-right font-semibold">₱<?php echo number_format($project['budget'] ?? 0, 0); ?></td>
                <td class="px-4 py-3 text-right font-semibold">₱<?php echo number_format($project_expenses[$project['project_id']] ?? 0, 0); ?></td>
                <td class="px-4 py-3 text-right font-semibold text-blue-600">
                  ₱<?php echo number_format(($project['budget'] ?? 0) - ($project_expenses[$project['project_id']] ?? 0), 0); ?>
                </td>
                <td class="px-4 py-3 text-gray-600"><?php echo $project['start_date'] ? date('M d, Y', strtotime($project['start_date'])) : 'N/A'; ?></td>
              </tr>
              <?php endforeach; ?>
              
              <!-- Total Row -->
              <tr class="bg-gray-100 font-bold">
                <td colspan="4" class="px-4 py-3">TOTAL</td>
                <td class="px-4 py-3 text-right">₱<?php echo number_format($total_budget, 0); ?></td>
                <td class="px-4 py-3 text-right">₱<?php echo number_format($total_expenses, 0); ?></td>
                <td class="px-4 py-3 text-right text-blue-600">₱<?php echo number_format($remaining_budget, 0); ?></td>
                <td class="px-4 py-3"></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Financial Details -->
      <div class="bg-white p-6 rounded-lg shadow page-break">
        <h2 class="text-2xl font-bold text-gray-800 mb-4 pb-4 border-b">Financial Details</h2>
        
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Expenses by Project</h3>
        <div class="overflow-x-auto mb-6">
          <table class="w-full text-sm">
            <thead class="bg-gray-100 border-b">
              <tr>
                <th class="px-4 py-3 text-left">Project</th>
                <th class="px-4 py-3 text-right">Budget</th>
                <th class="px-4 py-3 text-right">Spent</th>
                <th class="px-4 py-3 text-right">Remaining</th>
                <th class="px-4 py-3 text-right">% Used</th>
              </tr>
            </thead>
            <tbody class="divide-y">
              <?php foreach ($projects as $project): 
                $spent = $project_expenses[$project['project_id']] ?? 0;
                $budget = $project['budget'] ?? 0;
                $percent = $budget > 0 ? ($spent / $budget) * 100 : 0;
              ?>
              <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 text-gray-800"><?php echo htmlspecialchars($project['contract_name'] ?? 'N/A'); ?></td>
                <td class="px-4 py-3 text-right">₱<?php echo number_format($budget, 0); ?></td>
                <td class="px-4 py-3 text-right text-red-600">₱<?php echo number_format($spent, 0); ?></td>
                <td class="px-4 py-3 text-right text-green-600">₱<?php echo number_format($budget - $spent, 0); ?></td>
                <td class="px-4 py-3 text-right font-semibold">
                  <span class="<?php echo $percent > 90 ? 'text-red-600' : ($percent > 70 ? 'text-yellow-600' : 'text-green-600'); ?>">
                    <?php echo round($percent, 1); ?>%
                  </span>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <h3 class="text-lg font-semibold text-gray-700 mb-4 mt-6">Recent Expenses</h3>
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="bg-gray-100 border-b">
              <tr>
                <th class="px-4 py-3 text-left">Date</th>
                <th class="px-4 py-3 text-left">Category</th>
                <th class="px-4 py-3 text-left">Description</th>
                <th class="px-4 py-3 text-right">Amount</th>
                <th class="px-4 py-3 text-left">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y">
              <?php 
              $recent_exp = array_slice($expenses, 0, 20);
              foreach ($recent_exp as $exp): 
              ?>
              <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 text-gray-600"><?php echo date('M d, Y', strtotime($exp['transaction_date'])); ?></td>
                <td class="px-4 py-3 text-gray-800"><?php echo htmlspecialchars($exp['category'] ?? 'N/A'); ?></td>
                <td class="px-4 py-3 text-gray-800"><?php echo htmlspecialchars($exp['description'] ?? 'N/A'); ?></td>
                <td class="px-4 py-3 text-right font-semibold">₱<?php echo number_format($exp['amount'] ?? 0, 2); ?></td>
                <td class="px-4 py-3">
                  <span class="px-2 py-1 rounded text-xs font-semibold
                    <?php echo $exp['status'] === 'approved' ? 'bg-green-100 text-green-800' : 
                             ($exp['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'); ?>">
                    <?php echo ucfirst($exp['status'] ?? 'unknown'); ?>
                  </span>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Statistics Section -->
      <div class="bg-white p-6 rounded-lg shadow page-break">
        <h2 class="text-2xl font-bold text-gray-800 mb-4 pb-4 border-b">Project Statistics</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Status Breakdown</h3>
            <table class="w-full text-sm">
              <tr class="border-b">
                <td class="px-4 py-3 text-gray-700">✓ Completed Projects</td>
                <td class="px-4 py-3 text-right"><?php echo $completed_projects; ?> (<span class="text-green-600"><?php echo $total_projects > 0 ? round(($completed_projects/$total_projects)*100, 1) : 0; ?>%</span>)</td>
              </tr>
              <tr class="border-b">
                <td class="px-4 py-3 text-gray-700">◐ Active Projects</td>
                <td class="px-4 py-3 text-right"><?php echo $active_projects; ?> (<span class="text-blue-600"><?php echo $total_projects > 0 ? round(($active_projects/$total_projects)*100, 1) : 0; ?>%</span>)</td>
              </tr>
              <tr class="border-b">
                <td class="px-4 py-3 text-gray-700">⧗ Pending Projects</td>
                <td class="px-4 py-3 text-right"><?php echo $pending_projects; ?> (<span class="text-yellow-600"><?php echo $total_projects > 0 ? round(($pending_projects/$total_projects)*100, 1) : 0; ?>%</span>)</td>
              </tr>
            </table>
          </div>

          <div>
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Financial Summary</h3>
            <table class="w-full text-sm">
              <tr class="border-b">
                <td class="px-4 py-3 text-gray-700">Average Budget per Project</td>
                <td class="px-4 py-3 text-right font-semibold">₱<?php echo number_format($total_projects > 0 ? $total_budget / $total_projects : 0, 0); ?></td>
              </tr>
              <tr class="border-b">
                <td class="px-4 py-3 text-gray-700">Average Expense per Project</td>
                <td class="px-4 py-3 text-right font-semibold">₱<?php echo number_format($total_projects > 0 ? $total_expenses / $total_projects : 0, 0); ?></td>
              </tr>
              <tr class="border-b">
                <td class="px-4 py-3 text-gray-700">Budget Utilization Rate</td>
                <td class="px-4 py-3 text-right font-semibold"><?php echo round(($total_budget > 0 ? ($total_expenses / $total_budget) * 100 : 0), 1); ?>%</td>
              </tr>
              <tr>
                <td class="px-4 py-3 text-gray-700">Number of Transactions</td>
                <td class="px-4 py-3 text-right font-semibold"><?php echo count($expenses); ?></td>
              </tr>
            </table>
          </div>
        </div>
      </div>

      <!-- Footer (Print Only) -->
      <div class="print-only text-center border-t pt-4 mt-4 text-sm text-gray-600">
        <p>This report was automatically generated by SalugValley on <?php echo date('F j, Y \a\t g:i A'); ?></p>
        <p>For official use only. Please ensure data accuracy before use.</p>
      </div>
    </div>
  </main>
</div>

</body>
</html>
