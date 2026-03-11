<?php
$this->layout('layouts/app');
$project = $data['project'] ?? null;
$phases = $data['phases'] ?? [];
$progressReports = $data['progressReports'] ?? [];
?>

<div class="sv-container mt-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-sv-primary">Progress: <?php echo htmlspecialchars($project['name']); ?></h1>
        <a href="?page=owner_dashboard" class="text-sv-primary hover:underline">← Back to Portfolio</a>
    </div>

    <!-- Overall Progress -->
    <div class="bg-white rounded shadow p-6 mb-6">
        <h2 class="text-xl font-bold text-sv-primary mb-4">Overall Project Progress</h2>
        <div class="flex items-center gap-4">
            <div class="flex-1">
                <div class="w-full bg-sv-muted rounded-full h-4">
                    <div class="bg-sv-primary h-4 rounded-full transition-all" style="width: <?php echo $project['completion_percent'] ?? 0; ?>%"></div>
                </div>
            </div>
            <span class="text-3xl font-bold text-sv-primary"><?php echo $project['completion_percent'] ?? 0; ?>%</span>
        </div>
    </div>

    <!-- Project Phases -->
    <div class="bg-white rounded shadow p-6 mb-6">
        <h2 class="text-xl font-bold text-sv-primary mb-4">Project Phases</h2>
        <div class="space-y-4">
            <?php foreach ($phases as $phase): ?>
            <div class="border border-sv-gray-300 rounded p-4">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="font-bold text-sv-gray-700"><?php echo htmlspecialchars($phase['name']); ?></h3>
                    <span class="px-3 py-1 rounded-full text-sm font-semibold bg-blue-100 text-blue-800">
                        <?php echo htmlspecialchars($phase['status']); ?>
                    </span>
                </div>
                <p class="text-sm text-sv-gray-600 mb-2"><?php echo htmlspecialchars($phase['description'] ?? ''); ?></p>
                <div class="grid grid-cols-2 gap-4 text-sm mb-2">
                    <div>
                        <span class="text-sv-gray-600">Start: </span>
                        <span class="font-semibold"><?php echo date('M d, Y', strtotime($phase['start_date'])); ?></span>
                    </div>
                    <div>
                        <span class="text-sv-gray-600">End: </span>
                        <span class="font-semibold"><?php echo date('M d, Y', strtotime($phase['end_date'])); ?></span>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <div class="flex-1 bg-sv-muted rounded-full h-2">
                        <div class="bg-sv-primary h-2 rounded-full" style="width: <?php echo $phase['completion_percent'] ?? 0; ?>%"></div>
                    </div>
                    <span class="text-sm font-bold"><?php echo $phase['completion_percent'] ?? 0; ?>%</span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($phases)): ?>
        <div class="text-center text-sv-gray-600 py-6">
            <p>No project phases defined yet.</p>
        </div>
        <?php endif; ?>
    </div>

    <!-- Progress Reports -->
    <div class="bg-white rounded shadow p-6">
        <h2 class="text-xl font-bold text-sv-primary mb-4">Progress Reports</h2>
        <div class="space-y-4">
            <?php foreach ($progressReports as $report): ?>
            <div class="border border-sv-gray-300 rounded p-4">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <h4 class="font-bold text-sv-gray-700"><?php echo date('M d, Y', strtotime($report['created_at'])); ?></h4>
                        <p class="text-sm text-sv-gray-600">Status: 
                            <span class="font-semibold uppercase"><?php echo htmlspecialchars($report['status']); ?></span>
                        </p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold 
                        <?php 
                        if ($report['status'] === 'on_track') echo 'bg-green-100 text-green-800';
                        elseif ($report['status'] === 'at_risk') echo 'bg-yellow-100 text-yellow-800';
                        else echo 'bg-red-100 text-red-800';
                        ?>">
                        <?php echo htmlspecialchars($report['status']); ?>
                    </span>
                </div>

                <div class="space-y-2 text-sm">
                    <div>
                        <p class="font-semibold text-sv-gray-700">Work Completed</p>
                        <p class="text-sv-gray-600"><?php echo htmlspecialchars($report['work_completed']); ?></p>
                    </div>
                    <?php if ($report['issues']): ?>
                    <div>
                        <p class="font-semibold text-sv-gray-700">Issues/Blockers</p>
                        <p class="text-sv-gray-600"><?php echo htmlspecialchars($report['issues']); ?></p>
                    </div>
                    <?php endif; ?>
                    <div>
                        <p class="font-semibold text-sv-gray-700">Next Steps</p>
                        <p class="text-sv-gray-600"><?php echo htmlspecialchars($report['next_steps']); ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($progressReports)): ?>
        <div class="text-center text-sv-gray-600 py-6">
            <p>No progress reports available yet.</p>
        </div>
        <?php endif; ?>
    </div>
</div>
