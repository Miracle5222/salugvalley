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
          <h1 class="text-3xl font-bold text-gray-900">Project Tasks</h1>
          <p class="text-sm text-gray-500 mt-1"><?php echo htmlspecialchars($project['contract_name'] ?? $project['project_name'] ?? ''); ?></p>
        </div>
        <a href="index.php?page=task_create&id=<?php echo $projectId; ?>" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">+ Add Task</a>
      </div>

      <?php if (empty($tasks)): ?>
        <div class="bg-white rounded-lg shadow p-8 text-center">
          <p class="text-gray-500">No tasks found. <a href="index.php?page=task_create&id=<?php echo $projectId; ?>" class="text-blue-600 hover:underline">Create one</a></p>
        </div>
      <?php else: ?>
        <div class="bg-white rounded-lg shadow overflow-hidden">
          <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
              <tr>
                <th class="px-6 py-3 text-left font-semibold text-gray-700">Task Name</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-700">Assigned To</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-700">Priority</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-700">Status</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-700">Due Date</th>
                <th class="px-6 py-3 text-center font-semibold text-gray-700">Progress</th>
                <th class="px-6 py-3 text-center font-semibold text-gray-700">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($tasks as $task): ?>
                <tr class="border-b hover:bg-gray-50">
                  <td class="px-6 py-3">
                    <p class="font-medium text-gray-900"><?php echo htmlspecialchars($task['task_name']); ?></p>
                    <p class="text-xs text-gray-500"><?php echo htmlspecialchars(substr($task['description'], 0, 50)); ?></p>
                  </td>
                  <td class="px-6 py-3 text-gray-600"><?php echo htmlspecialchars($task['assigned_to_name'] ?? 'Unassigned'); ?></td>
                  <td class="px-6 py-3">
                    <span class="px-2 py-1 rounded text-xs font-semibold
                      <?php 
                        $priorityClass = 'bg-gray-100 text-gray-700';
                        switch($task['priority']) {
                          case 'low': $priorityClass = 'bg-blue-100 text-blue-700'; break;
                          case 'medium': $priorityClass = 'bg-yellow-100 text-yellow-700'; break;
                          case 'high': $priorityClass = 'bg-red-100 text-red-700'; break;
                        }
                        echo $priorityClass;
                      ?>
                    ">
                      <?php echo ucfirst($task['priority']); ?>
                    </span>
                  </td>
                  <td class="px-6 py-3">
                    <span class="px-2 py-1 rounded text-xs font-semibold
                      <?php 
                        $statusClass = 'bg-gray-100 text-gray-700';
                        switch($task['status']) {
                          case 'todo': $statusClass = 'bg-gray-100 text-gray-700'; break;
                          case 'in_progress': $statusClass = 'bg-yellow-100 text-yellow-700'; break;
                          case 'review': $statusClass = 'bg-blue-100 text-blue-700'; break;
                          case 'completed': $statusClass = 'bg-green-100 text-green-700'; break;
                          case 'blocked': $statusClass = 'bg-red-100 text-red-700'; break;
                        }
                        echo $statusClass;
                      ?>
                    ">
                      <?php echo ucwords(str_replace('_', ' ', $task['status'])); ?>
                    </span>
                  </td>
                  <td class="px-6 py-3 text-gray-600"><?php echo $task['due_date']; ?></td>
                  <td class="px-6 py-3 text-center">
                    <div class="w-full bg-gray-200 rounded-full h-2">
                      <div class="bg-blue-600 h-2 rounded-full" style="width: <?php echo min($task['completion_percentage'], 100); ?>%"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-1"><?php echo round($task['completion_percentage'], 0); ?>%</p>
                  </td>
                  <td class="px-6 py-3 text-center">
                    <a href="index.php?page=task_edit&id=<?php echo $task['task_id']; ?>" class="text-blue-600 hover:underline text-xs mr-2">Edit</a>
                    <a href="index.php?page=task_delete&id=<?php echo $task['task_id']; ?>" class="text-red-600 hover:underline text-xs" onclick="return confirm('Delete this task?')">Delete</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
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
