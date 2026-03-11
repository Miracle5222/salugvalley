<?php include __DIR__ . '/../layout/header.php'; ?>
<div class="flex">
  <?php include __DIR__ . '/../layout/sidebar.php'; ?>

  <div class="flex-1 p-6 bg-gray-50 overflow-auto">
    <div class="max-w-6xl mx-auto bg-white rounded-lg shadow-md">
      <div class="px-6 py-4 border-b">
        <div class="flex items-center justify-between">
          <h1 class="text-2xl font-bold">Projects</h1>
          <?php if (($user['role'] ?? '') !== 'owner'): ?>
          <a href="index.php?page=project_create" class="bg-blue-600 text-white px-4 py-2 rounded">Create Project Proposal</a>
          <?php else: ?>
          <span class="text-gray-500 text-sm">View only</span>
          <?php endif; ?>
        </div>
      </div>
      <div class="p-6">
        <?php if (!empty($projects)): ?>
          <table class="w-full text-sm">
            <thead>
              <tr class="border-b bg-gray-50">
                <th class="py-3 px-4 text-left font-semibold">Contract ID</th>
                <th class="py-3 px-4 text-left font-semibold">Contract Name</th>
                <th class="py-3 px-4 text-left font-semibold">Owner</th>
                <th class="py-3 px-4 text-left font-semibold">Project Manager</th>
                <th class="py-3 px-4 text-right font-semibold">Participation %</th>
                <th class="py-3 px-4 text-center font-semibold">Status</th>
                <th class="py-3 px-4 text-left font-semibold">Start Date</th>
                <th class="py-3 px-4 text-left font-semibold">Completion Date</th>
                <th class="py-3 px-4 text-right font-semibold">Budget</th>
                <th class="py-3 px-4 text-center font-semibold">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($projects as $p): ?>
                <tr class="border-b hover:bg-gray-50">
                  <td class="py-3 px-4"><span class="font-mono bg-gray-100 px-2 py-1 rounded text-xs"><?php echo htmlspecialchars($p['contract_id'] ?? '-'); ?></span></td>
                  <td class="py-3 px-4"><strong><?php echo htmlspecialchars($p['contract_name'] ?? '-'); ?></strong></td>
                  <td class="py-3 px-4"><?php echo htmlspecialchars($p['owner'] ?? '-'); ?></td>
                  <td class="py-3 px-4"><?php echo htmlspecialchars($p['project_manager_name'] ?? '-'); ?></td>
                  <td class="py-3 px-4 text-right"><?php echo htmlspecialchars($p['participation_percentage'] ?? '0'); ?>%</td>
                  <td class="py-3 px-4 text-center"><?php echo htmlspecialchars($p['status'] ?? '-'); ?></td>
                  <td class="py-3 px-4"><?php echo htmlspecialchars($p['start_date'] ?? '-'); ?></td>
                  <td class="py-3 px-4"><?php echo htmlspecialchars($p['completion_date'] ?? '-'); ?></td>
                  <td class="py-3 px-4 text-right">₱<?php echo number_format($p['budget'] ?? 0, 2); ?></td>
                  <td class="py-3 px-4 text-center">
                    <?php if (($user['role'] ?? '') === 'owner'): ?>
                    <a href="index.php?page=project_view&id=<?php echo $p['project_id']; ?>" class="text-green-600 hover:underline text-xs">View</a>
                    <?php else: ?>
                    <a href="index.php?page=project_edit&id=<?php echo $p['project_id']; ?>" class="text-blue-600 hover:underline text-xs mr-2">Edit</a>
                    <a href="index.php?page=project_view&id=<?php echo $p['project_id']; ?>" class="text-green-600 hover:underline text-xs mr-2">View</a>
                    <a href="index.php?page=project_delete&id=<?php echo $p['project_id']; ?>" onclick="return confirm('Delete this project?')" class="text-red-600 hover:underline text-xs">Delete</a>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php else: ?>
          <div class="text-center py-12">
            <p class="text-gray-600">No projects yet.</p>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
</body>
</html>
