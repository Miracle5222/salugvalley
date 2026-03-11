<?php include __DIR__ . '/../layout/header.php'; ?>
<div class="flex">
  <?php include __DIR__ . '/../layout/sidebar.php'; ?>

  <div class="flex-1 p-6 bg-gray-50 overflow-auto">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md">
      <div class="px-6 py-4 border-b">
        <h1 class="text-2xl font-bold"><?php echo isset($task) ? 'Edit Task' : 'Create Task'; ?></h1>
      </div>
      <div class="p-6">
        <form method="POST" action="<?php echo isset($task) ? 'index.php?page=task_edit_submit' : 'index.php?page=task_create_submit'; ?>">
          <?php if (isset($task)): ?>
            <input type="hidden" name="task_id" value="<?php echo $task['task_id']; ?>">
          <?php else: ?>
            <input type="hidden" name="project_id" value="<?php echo $projectId; ?>">
          <?php endif; ?>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Task Name</label>
            <input type="text" name="task_name" value="<?php echo htmlspecialchars($task['task_name'] ?? ''); ?>" class="w-full border px-3 py-2 rounded" required>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Description</label>
            <textarea name="description" class="w-full border px-3 py-2 rounded h-24"><?php echo htmlspecialchars($task['description'] ?? ''); ?></textarea>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Phase (Optional)</label>
            <select name="phase_id" class="w-full border px-3 py-2 rounded">
              <option value="">Select Phase</option>
              <?php foreach ($phases as $phase): ?>
                <option value="<?php echo $phase['phase_id']; ?>" <?php echo ($task['phase_id'] ?? '') == $phase['phase_id'] ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($phase['phase_name']); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Priority</label>
              <select name="priority" class="w-full border px-3 py-2 rounded">
                <option value="low" <?php echo ($task['priority'] ?? '') === 'low' ? 'selected' : ''; ?>>Low</option>
                <option value="medium" <?php echo ($task['priority'] ?? '') === 'medium' ? 'selected' : ''; ?>>Medium</option>
                <option value="high" <?php echo ($task['priority'] ?? '') === 'high' ? 'selected' : ''; ?>>High</option>
              </select>
            </div>

            <?php if (isset($task)): ?>
              <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <select name="status" class="w-full border px-3 py-2 rounded">
                  <option value="todo" <?php echo ($task['status'] ?? '') === 'todo' ? 'selected' : ''; ?>>To Do</option>
                  <option value="in_progress" <?php echo ($task['status'] ?? '') === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                  <option value="review" <?php echo ($task['status'] ?? '') === 'review' ? 'selected' : ''; ?>>Review</option>
                  <option value="completed" <?php echo ($task['status'] ?? '') === 'completed' ? 'selected' : ''; ?>>Completed</option>
                  <option value="blocked" <?php echo ($task['status'] ?? '') === 'blocked' ? 'selected' : ''; ?>>Blocked</option>
                </select>
              </div>
            <?php endif; ?>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Assign To (Optional)</label>
            <select name="assigned_to" class="w-full border px-3 py-2 rounded">
              <option value="">Select User</option>
              <!-- Will be populated from database -->
            </select>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Start Date</label>
              <input type="date" name="start_date" value="<?php echo htmlspecialchars($task['start_date'] ?? ''); ?>" class="w-full border px-3 py-2 rounded">
            </div>
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Due Date</label>
              <input type="date" name="due_date" value="<?php echo htmlspecialchars($task['due_date'] ?? ''); ?>" class="w-full border px-3 py-2 rounded">
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Estimated Hours</label>
              <input type="number" name="estimated_hours" value="<?php echo $task['estimated_hours'] ?? 0; ?>" class="w-full border px-3 py-2 rounded" step="0.5" min="0">
            </div>

            <?php if (isset($task)): ?>
              <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Actual Hours</label>
                <input type="number" name="actual_hours" value="<?php echo $task['actual_hours'] ?? 0; ?>" class="w-full border px-3 py-2 rounded" step="0.5" min="0">
              </div>
            <?php endif; ?>
          </div>

          <?php if (isset($task)): ?>
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Completion %</label>
              <input type="number" name="completion_percentage" value="<?php echo $task['completion_percentage'] ?? 0; ?>" class="w-full border px-3 py-2 rounded" step="1" min="0" max="100">
            </div>
          <?php endif; ?>

          <div class="mt-6 flex justify-end gap-2">
            <a href="index.php?page=tasks&id=<?php echo isset($task) ? $task['project_id'] : $projectId; ?>" class="px-4 py-2 bg-gray-200 rounded">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save Task</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
</body>
</html>
