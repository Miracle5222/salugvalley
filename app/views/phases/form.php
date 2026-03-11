<?php include __DIR__ . '/../layout/header.php'; ?>
<div class="flex">
  <?php include __DIR__ . '/../layout/sidebar.php'; ?>

  <div class="flex-1 p-6 bg-gray-50 overflow-auto">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md">
      <div class="px-6 py-4 border-b">
        <h1 class="text-2xl font-bold"><?php echo isset($phase) ? 'Edit Phase' : 'Create Phase'; ?></h1>
      </div>
      <div class="p-6">
        <form method="POST" action="<?php echo isset($phase) ? 'index.php?page=phase_edit_submit' : 'index.php?page=phase_create_submit'; ?>">
          <?php if (isset($phase)): ?>
            <input type="hidden" name="phase_id" value="<?php echo $phase['phase_id']; ?>">
          <?php else: ?>
            <input type="hidden" name="project_id" value="<?php echo $projectId; ?>">
          <?php endif; ?>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Phase Name</label>
            <input type="text" name="phase_name" value="<?php echo htmlspecialchars($phase['phase_name'] ?? ''); ?>" class="w-full border px-3 py-2 rounded" required>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Description</label>
            <textarea name="phase_description" class="w-full border px-3 py-2 rounded h-24"><?php echo htmlspecialchars($phase['phase_description'] ?? ''); ?></textarea>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Sequence Order</label>
              <input type="number" name="sequence_order" value="<?php echo $phase['sequence_order'] ?? 1; ?>" class="w-full border px-3 py-2 rounded" min="1">
            </div>

            <?php if (isset($phase)): ?>
              <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <select name="status" class="w-full border px-3 py-2 rounded">
                  <option value="not_started" <?php echo ($phase['status'] ?? '') === 'not_started' ? 'selected' : ''; ?>>Not Started</option>
                  <option value="in_progress" <?php echo ($phase['status'] ?? '') === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                  <option value="completed" <?php echo ($phase['status'] ?? '') === 'completed' ? 'selected' : ''; ?>>Completed</option>
                  <option value="delayed" <?php echo ($phase['status'] ?? '') === 'delayed' ? 'selected' : ''; ?>>Delayed</option>
                </select>
              </div>
            <?php endif; ?>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Start Date</label>
              <input type="date" name="start_date" value="<?php echo htmlspecialchars($phase['start_date'] ?? ''); ?>" class="w-full border px-3 py-2 rounded">
            </div>
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">End Date</label>
              <input type="date" name="end_date" value="<?php echo htmlspecialchars($phase['end_date'] ?? ''); ?>" class="w-full border px-3 py-2 rounded">
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Estimated Budget</label>
              <input type="number" name="estimated_budget" value="<?php echo $phase['estimated_budget'] ?? 0; ?>" class="w-full border px-3 py-2 rounded" step="0.01" min="0">
            </div>

            <?php if (isset($phase)): ?>
              <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Completion %</label>
                <input type="number" name="completion_percentage" value="<?php echo $phase['completion_percentage'] ?? 0; ?>" class="w-full border px-3 py-2 rounded" step="0.01" min="0" max="100">
              </div>
            <?php endif; ?>
          </div>

          <?php if (isset($phase)): ?>
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Actual Cost</label>
              <input type="number" name="actual_cost" value="<?php echo $phase['actual_cost'] ?? 0; ?>" class="w-full border px-3 py-2 rounded" step="0.01" min="0">
            </div>
          <?php endif; ?>

          <div class="mt-6 flex justify-end gap-2">
            <a href="index.php?page=phases&id=<?php echo isset($phase) ? $phase['project_id'] : $projectId; ?>" class="px-4 py-2 bg-gray-200 rounded">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save Phase</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
</body>
</html>
