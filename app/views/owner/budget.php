<?php
$this->layout('layouts/app');
$project = $data['project'] ?? null;
$budgetBreakdown = $data['budgetBreakdown'] ?? [];
$expenses = $data['expenses'] ?? [];
?>

<div class="sv-container mt-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-sv-primary">Budget: <?php echo htmlspecialchars($project['name']); ?></h1>
        <a href="?page=owner_dashboard" class="text-sv-primary hover:underline">← Back to Portfolio</a>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded shadow p-6">
            <p class="text-sv-gray-600 text-sm font-semibold">Total Budget</p>
            <p class="text-3xl font-bold text-sv-primary">$<?php echo number_format($project['total_budget'], 2); ?></p>
        </div>
        <div class="bg-white rounded shadow p-6">
            <p class="text-sv-gray-600 text-sm font-semibold">Total Spent</p>
            <?php $totalSpent = array_sum(array_column($expenses, 'amount')); ?>
            <p class="text-3xl font-bold text-red-600">$<?php echo number_format($totalSpent, 2); ?></p>
        </div>
        <div class="bg-white rounded shadow p-6">
            <p class="text-sv-gray-600 text-sm font-semibold">Remaining</p>
            <p class="text-3xl font-bold text-green-600">$<?php echo number_format($project['total_budget'] - $totalSpent, 2); ?></p>
        </div>
    </div>

    <!-- Budget Allocation by Category -->
    <div class="bg-white rounded shadow p-6 mb-6">
        <h2 class="text-xl font-bold text-sv-primary mb-4">Budget Allocation by Category</h2>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-sv-muted">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Category</th>
                        <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Allocated</th>
                        <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Spent</th>
                        <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Remaining</th>
                        <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Usage %</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($budgetBreakdown as $category): ?>
                    <tr class="border-b border-sv-gray-200 hover:bg-sv-muted transition">
                        <td class="px-6 py-4 font-semibold"><?php echo htmlspecialchars($category['category']); ?></td>
                        <td class="px-6 py-4">$<?php echo number_format($category['allocated'], 2); ?></td>
                        <td class="px-6 py-4">$<?php echo number_format($category['spent'], 2); ?></td>
                        <td class="px-6 py-4 font-semibold <?php echo ($category['allocated'] - $category['spent']) >= 0 ? 'text-green-600' : 'text-red-600'; ?>">
                            $<?php echo number_format($category['allocated'] - $category['spent'], 2); ?>
                        </td>
                        <td class="px-6 py-4">
                            <?php $percent = $category['allocated'] > 0 ? ($category['spent'] / $category['allocated']) * 100 : 0; ?>
                            <div class="flex items-center gap-2">
                                <div class="w-24 bg-sv-muted rounded-full h-2">
                                    <div class="bg-sv-primary h-2 rounded-full" style="width: <?php echo min($percent, 100); ?>%"></div>
                                </div>
                                <span class="text-sm font-semibold"><?php echo number_format($percent, 0); ?>%</span>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Expenses -->
    <div class="bg-white rounded shadow p-6">
        <h2 class="text-xl font-bold text-sv-primary mb-4">Recent Expenses</h2>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-sv-muted">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Date</th>
                        <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Description</th>
                        <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Category</th>
                        <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($expenses as $expense): ?>
                    <tr class="border-b border-sv-gray-200 hover:bg-sv-muted transition">
                        <td class="px-6 py-4"><?php echo date('M d, Y', strtotime($expense['expense_date'])); ?></td>
                        <td class="px-6 py-4"><?php echo htmlspecialchars($expense['description']); ?></td>
                        <td class="px-6 py-4"><?php echo htmlspecialchars($expense['category']); ?></td>
                        <td class="px-6 py-4 font-semibold">$<?php echo number_format($expense['amount'], 2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if (empty($expenses)): ?>
        <div class="text-center text-sv-gray-600 py-6">
            <p>No expenses recorded yet.</p>
        </div>
        <?php endif; ?>
    </div>
</div>
