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
          <h1 class="text-3xl font-bold text-gray-900">Project Phases</h1>
          <p class="text-sm text-gray-500 mt-1"><?php echo htmlspecialchars($project['contract_name'] ?? $project['project_name'] ?? ''); ?></p>
        </div>
        <a href="index.php?page=phase_create&id=<?php echo $projectId; ?>" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">+ Add Phase</a>
      </div>

      <?php if (empty($phases)): ?>
        <div class="bg-white rounded-lg shadow p-8 text-center">
          <p class="text-gray-500">No phases found. <a href="index.php?page=phase_create&id=<?php echo $projectId; ?>" class="text-blue-600 hover:underline">Create one</a></p>
        </div>
      <?php else: ?>
        <div class="grid grid-cols-1 gap-4">
          <?php foreach ($phases as $phase): ?>
            <div class="bg-white rounded-lg shadow p-6">
              <div class="flex justify-between items-start">
                <div class="flex-1">
                  <h3 class="text-lg font-semibold text-gray-900"><?php echo htmlspecialchars($phase['phase_name']); ?></h3>
                  <p class="text-sm text-gray-600 mt-1"><?php echo htmlspecialchars($phase['phase_description']); ?></p>
                  
                  <div class="mt-4 grid grid-cols-4 gap-4 text-sm">
                    <div>
                      <p class="text-gray-500">Sequence</p>
                      <p class="font-semibold"><?php echo $phase['sequence_order']; ?></p>
                    </div>
                    <div>
                      <p class="text-gray-500">Status</p>
                      <p class="font-semibold">
                        <?php 
                          $statusClass = 'bg-gray-100 text-gray-700';
                          switch($phase['status']) {
                            case 'not_started': $statusClass = 'bg-gray-100 text-gray-700'; break;
                            case 'in_progress': $statusClass = 'bg-yellow-100 text-yellow-700'; break;
                            case 'completed': $statusClass = 'bg-green-100 text-green-700'; break;
                            case 'delayed': $statusClass = 'bg-red-100 text-red-700'; break;
                          }
                        ?>
                        <span class="px-2 py-1 rounded text-xs <?php echo $statusClass; ?>">
                          <?php echo ucwords(str_replace('_', ' ', $phase['status'])); ?>
                        </span>
                      </p>
                    </div>
                    <div>
                      <p class="text-gray-500">Progress</p>
                      <p class="font-semibold"><?php echo round($phase['completion_percentage'], 1); ?>%</p>
                    </div>
                    <div>
                      <p class="text-gray-500">Budget</p>
                      <p class="font-semibold">$<?php echo number_format($phase['estimated_budget'], 2); ?></p>
                    </div>
                  </div>

                  <div class="mt-4 flex gap-4 text-sm">
                    <span class="text-gray-500">Start: <?php echo $phase['start_date']; ?></span>
                    <span class="text-gray-500">End: <?php echo $phase['end_date']; ?></span>
                  </div>
                </div>
                <div class="ml-4 flex gap-2">
                  <a href="index.php?page=phase_edit&id=<?php echo $phase['phase_id']; ?>" class="px-3 py-1 bg-blue-100 text-blue-600 rounded hover:bg-blue-200 text-sm">Edit</a>
                  <a href="index.php?page=phase_delete&id=<?php echo $phase['phase_id']; ?>" class="px-3 py-1 bg-red-100 text-red-600 rounded hover:bg-red-200 text-sm" onclick="return confirm('Delete this phase?')">Delete</a>
                </div>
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
