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
          <h1 class="text-3xl font-bold text-gray-900">Budget Allocations</h1>
          <p class="text-sm text-gray-500 mt-1"><?php echo htmlspecialchars($project['contract_name'] ?? $project['project_name'] ?? ''); ?></p>
        </div>
        <a href="index.php?page=budget_create&id=<?php echo $projectId; ?>" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">+ Allocate Budget</a>
      </div>

      <?php if (!empty($summary)): ?>
        <div class="grid grid-cols-4 gap-4 mb-6">
          <?php foreach ($summary as $cat): ?>
            <div class="bg-white rounded-lg shadow p-4">
              <p class="text-sm text-gray-500 mb-1"><?php echo ucfirst($cat['category']); ?></p>
              <p class="text-lg font-bold text-gray-900">$<?php echo number_format($cat['total_allocated'], 2); ?></p>
              <p class="text-xs text-gray-400 mt-1">Allocated: $<?php echo number_format($cat['total_spent'] ?? 0, 2); ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if (empty($allocations)): ?>
        <div class="bg-white rounded-lg shadow p-8 text-center">
          <p class="text-gray-500">No budget allocations found. <a href="index.php?page=budget_create&id=<?php echo $projectId; ?>" class="text-blue-600 hover:underline">Create one</a></p>
        </div>
      <?php else: ?>
        <div class="bg-white rounded-lg shadow overflow-hidden">
          <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
              <tr>
                <th class="px-6 py-3 text-left font-semibold text-gray-700">Category</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-700">Description</th>
                <th class="px-6 py-3 text-right font-semibold text-gray-700">Allocated</th>
                <th class="px-6 py-3 text-right font-semibold text-gray-700">Spent</th>
                <th class="px-6 py-3 text-right font-semibold text-gray-700">Status</th>
                <th class="px-6 py-3 text-center font-semibold text-gray-700">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($allocations as $alloc): ?>
                <tr class="border-b hover:bg-gray-50">
                  <td class="px-6 py-3">
                    <span class="font-medium text-gray-900"><?php echo ucfirst($alloc['category']); ?></span>
                    <p class="text-xs text-gray-500"><?php echo htmlspecialchars($alloc['subcategory']); ?></p>
                  </td>
                  <td class="px-6 py-3 text-gray-600"><?php echo htmlspecialchars($alloc['description']); ?></td>
                  <td class="px-6 py-3 text-right font-semibold">$<?php echo number_format($alloc['allocated_amount'], 2); ?></td>
                  <td class="px-6 py-3 text-right">$<?php echo number_format($alloc['spent_amount'], 2); ?></td>
                  <td class="px-6 py-3 text-right">
                    <span class="px-2 py-1 rounded text-xs font-semibold
                      <?php 
                        $statusClass = 'bg-gray-100 text-gray-700';
                        switch($alloc['payment_status']) {
                          case 'pending': $statusClass = 'bg-yellow-100 text-yellow-700'; break;
                          case 'partial': $statusClass = 'bg-orange-100 text-orange-700'; break;
                          case 'paid': $statusClass = 'bg-green-100 text-green-700'; break;
                          case 'disputed': $statusClass = 'bg-red-100 text-red-700'; break;
                        }
                        echo $statusClass;
                      ?>
                    ">
                      <?php echo ucfirst($alloc['payment_status']); ?>
                    </span>
                  </td>
                  <td class="px-6 py-3 text-center">
                    <a href="index.php?page=budget_edit&id=<?php echo $alloc['allocation_id']; ?>" class="text-blue-600 hover:underline text-xs mr-2">Edit</a>
                    <a href="index.php?page=budget_delete&id=<?php echo $alloc['allocation_id']; ?>" class="text-red-600 hover:underline text-xs" onclick="return confirm('Delete this allocation?')">Delete</a>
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
