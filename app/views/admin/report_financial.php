<?php
$this->layout('layouts/app');
$financialReport = $data['financialReport'] ?? [];
$budgetByCategory = $data['budgetByCategory'] ?? [];
?>

<div class="sv-container mt-6">
    <h1 class="text-3xl font-bold text-sv-primary mb-6">Financial Report</h1>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <?php
        $totalBudget = array_sum(array_column($financialReport, 'total_budget'));
        $totalAllocated = array_sum(array_column($financialReport, 'allocated'));
        $totalSpent = array_sum(array_column($financialReport, 'spent'));
        ?>
        <div class="bg-white rounded shadow p-6">
            <p class="text-sv-gray-600 text-sm font-semibold">Total Budget</p>
            <p class="text-3xl font-bold text-sv-primary">$<?php echo number_format($totalBudget, 2); ?></p>
        </div>
        <div class="bg-white rounded shadow p-6">
            <p class="text-sv-gray-600 text-sm font-semibold">Total Allocated</p>
            <p class="text-3xl font-bold text-blue-600">$<?php echo number_format($totalAllocated, 2); ?></p>
        </div>
        <div class="bg-white rounded shadow p-6">
            <p class="text-sv-gray-600 text-sm font-semibold">Total Spent</p>
            <p class="text-3xl font-bold text-red-600">$<?php echo number_format($totalSpent, 2); ?></p>
        </div>
    </div>

    <!-- Budget by Category -->
    <div class="bg-white rounded shadow p-6 mb-6">
        <h2 class="text-xl font-bold text-sv-primary mb-4">Budget by Category</h2>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-sv-muted">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Category</th>
                        <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Allocated</th>
                        <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Spent</th>
                        <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Variance</th>
                        <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">% Used</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($budgetByCategory as $category): ?>
                    <tr class="border-b border-sv-gray-200 hover:bg-sv-muted transition">
                        <td class="px-6 py-4"><?php echo htmlspecialchars($category['category']); ?></td>
                        <td class="px-6 py-4">$<?php echo number_format($category['allocated'], 2); ?></td>
                        <td class="px-6 py-4">$<?php echo number_format($category['spent'], 2); ?></td>
                        <td class="px-6 py-4 font-semibold <?php echo ($category['allocated'] - $category['spent']) >= 0 ? 'text-green-600' : 'text-red-600'; ?>">
                            $<?php echo number_format($category['allocated'] - $category['spent'], 2); ?>
                        </td>
                        <td class="px-6 py-4">
                            <?php $percent = $category['allocated'] > 0 ? ($category['spent'] / $category['allocated']) * 100 : 0; ?>
                            <div class="w-full bg-sv-muted rounded-full h-2">
                                <div class="bg-sv-primary h-2 rounded-full" style="width: <?php echo min($percent, 100); ?>%"></div>
                            </div>
                            <p class="text-xs text-sv-gray-600 mt-1"><?php echo number_format($percent, 1); ?>%</p>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Project Financial Details -->
    <div class="bg-white rounded shadow p-6">
        <h2 class="text-xl font-bold text-sv-primary mb-4">Project Budget Summary</h2>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-sv-muted">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Project</th>
                        <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Total Budget</th>
                        <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Allocated</th>
                        <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Spent</th>
                        <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Remaining</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($financialReport as $report): ?>
                    <tr class="border-b border-sv-gray-200 hover:bg-sv-muted transition">
                        <td class="px-6 py-4 font-semibold"><?php echo htmlspecialchars($report['project_name']); ?></td>
                        <td class="px-6 py-4">$<?php echo number_format($report['total_budget'], 2); ?></td>
                        <td class="px-6 py-4">$<?php echo number_format($report['allocated'], 2); ?></td>
                        <td class="px-6 py-4">$<?php echo number_format($report['spent'], 2); ?></td>
                        <td class="px-6 py-4 font-semibold <?php echo $report['remaining'] >= 0 ? 'text-green-600' : 'text-red-600'; ?>">
                            $<?php echo number_format($report['remaining'], 2); ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
