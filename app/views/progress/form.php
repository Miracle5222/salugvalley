<?php include __DIR__ . '/../layout/header.php'; ?>
<div class="flex">
  <?php include __DIR__ . '/../layout/sidebar.php'; ?>

  <div class="flex-1 p-6 bg-gray-50 overflow-auto">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md">
      <div class="px-6 py-4 border-b">
        <h1 class="text-2xl font-bold"><?php echo isset($report) ? 'Edit Progress Report' : 'Add Progress Report'; ?></h1>
      </div>
      <div class="p-6">
        <form method="POST" action="<?php echo isset($report) ? 'index.php?page=report_edit_submit' : 'index.php?page=report_create_submit'; ?>">
          <?php if (isset($report)): ?>
            <input type="hidden" name="report_id" value="<?php echo $report['report_id']; ?>">
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Project</label>
              <input type="text" value="<?php echo htmlspecialchars($report['contract_name'] ?? '') . ' - ' . htmlspecialchars($report['owner'] ?? ''); ?>" class="w-full border px-3 py-2 rounded bg-gray-100 text-gray-600" readonly>
            </div>
          <?php else: ?>
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Project *</label>
              <select name="project_id" class="w-full border px-3 py-2 rounded" required>
                <option value="">Select Project</option>
                <?php foreach ($projects as $p): ?>
                  <option value="<?php echo $p['project_id']; ?>"><?php echo htmlspecialchars($p['contract_name']); ?> - <?php echo htmlspecialchars($p['owner']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          <?php endif; ?>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Report Date</label>
            <input type="date" name="report_date" value="<?php echo htmlspecialchars($report['report_date'] ?? date('Y-m-d')); ?>" class="w-full border px-3 py-2 rounded" required>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Overall Progress %</label>
            <input type="number" name="overall_progress" value="<?php echo $report['overall_progress'] ?? 0; ?>" class="w-full border px-3 py-2 rounded" step="0.01" min="0" max="100" required>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Work Completed</label>
            <textarea name="work_completed" class="w-full border px-3 py-2 rounded h-24" required><?php echo htmlspecialchars($report['work_completed'] ?? ''); ?></textarea>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Issues Encountered</label>
            <textarea name="issues_encountered" class="w-full border px-3 py-2 rounded h-24"><?php echo htmlspecialchars($report['issues_encountered'] ?? ''); ?></textarea>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Safety Notes</label>
            <textarea name="safety_notes" class="w-full border px-3 py-2 rounded h-20"><?php echo htmlspecialchars($report['safety_notes'] ?? ''); ?></textarea>
          </div>

          <div class="mt-6 flex justify-end gap-2">
            <a href="index.php?page=progress&id=<?php echo isset($report) ? $report['project_id'] : $projectId; ?>" class="px-4 py-2 bg-gray-200 rounded">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save Report</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
</body>
</html>
