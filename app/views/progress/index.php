<?php include __DIR__ . '/../layout/header.php'; ?>
<div class="flex">
  <?php include __DIR__ . '/../layout/sidebar.php'; ?>

  <div class="flex-1 p-6 bg-gray-50 overflow-auto">
    <div class="max-w-6xl mx-auto">
      <?php if (!$project): ?>
        <div class="bg-white rounded-lg shadow p-8 text-center">
          <p class="text-red-600">Project not found</p>
        </div>
      <?php else: ?>
      <div class="mb-6 flex justify-between items-center">
        <div>
          <h1 class="text-3xl font-bold text-gray-900">Progress Reports</h1>
          <p class="text-sm text-gray-500 mt-1"><?php echo htmlspecialchars($project['contract_name'] ?? $project['project_name'] ?? ''); ?></p>
        </div>
        <?php if (($_SESSION['user']['role'] ?? null) === 'admin' || ($_SESSION['user']['role'] ?? null) === 'project_manager'): ?>
          <a href="index.php?page=report_create&id=<?php echo $projectId; ?>" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">+ Add Report</a>
        <?php endif; ?>
      </div>

      <?php if (empty($reports)): ?>
        <div class="bg-white rounded-lg shadow p-8 text-center">
          <p class="text-gray-500">No progress reports found. 
            <?php if (($_SESSION['user']['role'] ?? null) === 'admin' || ($_SESSION['user']['role'] ?? null) === 'project_manager'): ?>
              <a href="index.php?page=report_create&id=<?php echo $projectId; ?>" class="text-blue-600 hover:underline">Create one</a>
            <?php endif; ?>
          </p>
        </div>
      <?php else: ?>
        <div class="grid grid-cols-1 gap-4">
          <?php foreach ($reports as $report): ?>
            <div class="bg-white rounded-lg shadow p-6">
              <div class="flex justify-between items-start mb-4">
                <div>
                  <div class="mb-2">
                    <p class="text-xs text-gray-500 uppercase tracking-wide">Project</p>
                    <p class="text-sm font-semibold text-gray-900"><?php echo htmlspecialchars($report['contract_name'] ?? $report['project_name'] ?? ''); ?></p>
                    <p class="text-xs text-gray-600">Owner: <?php echo htmlspecialchars($report['owner'] ?? 'N/A'); ?></p>
                  </div>
                  <h3 class="text-lg font-semibold text-gray-900 mt-3">Report - <?php echo $report['report_date']; ?></h3>
                  <p class="text-sm text-gray-600">By <?php echo htmlspecialchars($report['reporter_name']); ?></p>
                </div>
                <div class="flex gap-2">
                  <?php if (($_SESSION['user']['role'] ?? null) === 'admin' || ($_SESSION['user']['role'] ?? null) === 'project_manager'): ?>
                    <a href="index.php?page=report_edit&id=<?php echo $report['report_id']; ?>" class="px-3 py-1 bg-blue-100 text-blue-600 rounded hover:bg-blue-200 text-sm">Edit</a>
                    <a href="index.php?page=report_delete&id=<?php echo $report['report_id']; ?>" class="px-3 py-1 bg-red-100 text-red-600 rounded hover:bg-red-200 text-sm" onclick="return confirm('Delete this report?')">Delete</a>
                  <?php endif; ?>
                </div>
              </div>

              <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                  <p class="text-sm text-gray-500">Overall Progress</p>
                  <p class="text-2xl font-bold text-gray-900"><?php echo round($report['overall_progress'], 1); ?>%</p>
                </div>
                <div>
                  <p class="text-sm text-gray-500">Reported</p>
                  <p class="text-2xl font-bold text-gray-900"><?php echo $report['report_date']; ?></p>
                </div>
              </div>

              <div class="border-t pt-4">
                <h4 class="font-semibold text-gray-900 mb-2">Work Completed</h4>
                <p class="text-gray-600 text-sm mb-4"><?php echo htmlspecialchars($report['work_completed']); ?></p>

                <?php if ($report['issues_encountered']): ?>
                  <h4 class="font-semibold text-gray-900 mb-2">Issues Encountered</h4>
                  <p class="text-gray-600 text-sm mb-4"><?php echo htmlspecialchars($report['issues_encountered']); ?></p>
                <?php endif; ?>

                <?php if ($report['safety_notes']): ?>
                  <h4 class="font-semibold text-gray-900 mb-2">Safety Notes</h4>
                  <p class="text-gray-600 text-sm"><?php echo htmlspecialchars($report['safety_notes']); ?></p>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <div class="mt-6">
        <a href="index.php?page=projects" class="text-blue-600 hover:underline">← Back to Projects</a>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>
</body>
</html>
