<?php
$this->layout('layouts/app');
$progressReport = $data['progressReport'] ?? [];
?>

<div class="sv-container mt-6">
    <h1 class="text-3xl font-bold text-sv-primary mb-6">Progress Report</h1>

    <!-- Project Progress Summary -->
    <div class="bg-white rounded shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-sv-muted border-b border-sv-gray-300">
                <tr>
                    <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Project Name</th>
                    <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Status</th>
                    <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Total Phases</th>
                    <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Completed</th>
                    <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Progress</th>
                    <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Reports</th>
                    <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Latest Report</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($progressReport as $report): ?>
                <tr class="border-b border-sv-gray-200 hover:bg-sv-muted transition">
                    <td class="px-6 py-4 font-semibold"><?php echo htmlspecialchars($report['project_name']); ?></td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-sm font-semibold bg-blue-100 text-blue-800">
                            <?php echo htmlspecialchars($report['status']); ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center"><?php echo $report['total_phases'] ?? 0; ?></td>
                    <td class="px-6 py-4 text-center"><?php echo $report['completed_phases'] ?? 0; ?></td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <div class="w-40 bg-sv-muted rounded-full h-2">
                                <?php 
                                $totalPhases = $report['total_phases'] ?? 0;
                                $completedPhases = $report['completed_phases'] ?? 0;
                                $progressPercent = $totalPhases > 0 ? ($completedPhases / $totalPhases) * 100 : 0;
                                ?>
                                <div class="bg-sv-primary h-2 rounded-full transition-all" style="width: <?php echo $progressPercent; ?>%"></div>
                            </div>
                            <span class="text-sm font-semibold text-sv-gray-700"><?php echo number_format($progressPercent, 1); ?>%</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center"><?php echo $report['total_reports'] ?? 0; ?></td>
                    <td class="px-6 py-4 text-sm">
                        <?php echo $report['latest_report'] ? date('M d, Y', strtotime($report['latest_report'])) : '-'; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if (empty($progressReport)): ?>
    <div class="bg-sv-muted rounded p-6 text-center text-sv-gray-600 mt-6">
        <p>No progress reports available.</p>
    </div>
    <?php endif; ?>
</div>
