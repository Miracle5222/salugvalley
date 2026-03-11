<?php
$this->layout('layouts/app');
$projects = $data['projects'] ?? [];
$budgetOverview = $data['budgetOverview'] ?? [];
$upcomingDeadlines = $data['upcomingDeadlines'] ?? [];
?>

<div class="sv-container mt-6">
    <h1 class="text-3xl font-bold text-sv-primary mb-6">Project Manager Dashboard</h1>

    <!-- Budget Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded shadow p-6">
            <p class="text-sv-gray-600 text-sm font-semibold">Assigned Projects</p>
            <p class="text-3xl font-bold text-sv-primary"><?php echo count($projects); ?></p>
        </div>
        <div class="bg-white rounded shadow p-6">
            <p class="text-sv-gray-600 text-sm font-semibold">Total Budget</p>
            <?php $totalBudget = array_sum(array_column($budgetOverview, 'budget')); ?>
            <p class="text-3xl font-bold text-blue-600">$<?php echo number_format($totalBudget, 2); ?></p>
        </div>
        <div class="bg-white rounded shadow p-6">
            <p class="text-sv-gray-600 text-sm font-semibold">Total Spent</p>
            <?php $totalSpent = array_sum(array_column($budgetOverview, 'spent')); ?>
            <p class="text-3xl font-bold text-red-600">$<?php echo number_format($totalSpent, 2); ?></p>
        </div>
    </div>

    <!-- Upcoming Deadlines -->
    <?php if (!empty($upcomingDeadlines)): ?>
    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6 rounded">
        <h2 class="text-lg font-bold text-yellow-800 mb-3">📅 Upcoming Deadlines</h2>
        <div class="space-y-2">
            <?php foreach ($upcomingDeadlines as $project): ?>
            <div class="flex justify-between items-center bg-white p-3 rounded">
                <span class="font-semibold text-sv-gray-700"><?php echo htmlspecialchars($project['name'] ?? $project['project_name']); ?></span>
                <span class="text-sm text-yellow-600 font-semibold">
                    <?php echo date('M d, Y', strtotime($project['target_end_date'] ?? $project['deadline'])); ?>
                </span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Budget vs Actual -->
    <div class="bg-white rounded shadow p-6 mb-6">
        <h2 class="text-xl font-bold text-sv-primary mb-4">Budget vs Actual by Project</h2>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-sv-muted">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Project</th>
                        <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Budget</th>
                        <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Allocated</th>
                        <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Spent</th>
                        <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Variance</th>
                        <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">% Used</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($budgetOverview as $item): ?>
                    <tr class="border-b border-sv-gray-200 hover:bg-sv-muted transition">
                        <td class="px-6 py-4 font-semibold"><?php echo htmlspecialchars($item['project_name']); ?></td>
                        <td class="px-6 py-4">$<?php echo number_format($item['budget'], 2); ?></td>
                        <td class="px-6 py-4">$<?php echo number_format($item['allocated'], 2); ?></td>
                        <td class="px-6 py-4">$<?php echo number_format($item['spent'], 2); ?></td>
                        <td class="px-6 py-4 font-semibold <?php echo ($item['budget'] - $item['spent']) >= 0 ? 'text-green-600' : 'text-red-600'; ?>">
                            $<?php echo number_format($item['budget'] - $item['spent'], 2); ?>
                        </td>
                        <td class="px-6 py-4">
                            <?php $percent = $item['budget'] > 0 ? ($item['spent'] / $item['budget']) * 100 : 0; ?>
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

    <!-- Assigned Projects -->
    <div class="bg-white rounded shadow p-6">
        <h2 class="text-xl font-bold text-sv-primary mb-4">Assigned Projects</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php foreach ($projects as $project): ?>
            <div class="border border-sv-gray-300 rounded p-4 hover:shadow-lg transition">
                <h3 class="font-bold text-sv-primary mb-2"><?php echo htmlspecialchars($project['name'] ?? $project['project_name']); ?></h3>
                <p class="text-sm text-sv-gray-600 mb-2"><?php echo htmlspecialchars(substr($project['description'] ?? '', 0, 100)); ?>...</p>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-sv-gray-700">Owner: <?php echo htmlspecialchars($project['owner_name'] ?? '-'); ?></span>
                    <a href="?page=pm_project_detail&id=<?php echo $project['id']; ?>" class="text-sv-primary font-semibold hover:underline">View →</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($projects)): ?>
        <div class="text-center text-sv-gray-600 py-6">
            <p>No projects assigned yet.</p>
        </div>
        <?php endif; ?>
    </div>
</div>
