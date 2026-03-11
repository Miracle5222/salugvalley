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
          <h1 class="text-3xl font-bold text-gray-900">Project Proposals</h1>
          <p class="text-sm text-gray-500 mt-1"><?php echo htmlspecialchars($project['contract_name'] ?? $project['project_name'] ?? ''); ?></p>
        </div>
        <a href="index.php?page=proposal-create&id=<?php echo $projectId; ?>" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">+ New Proposal</a>
      </div>

      <?php if (isset($_SESSION['success'])): ?>
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded flex items-center gap-3">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
          </svg>
          <span><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></span>
        </div>
      <?php endif; ?>

      <?php if (isset($_SESSION['error'])): ?>
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded flex items-center gap-3">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
          </svg>
          <span><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></span>
        </div>
      <?php endif; ?>

      <?php if (empty($proposals)): ?>
        <div class="bg-white rounded-lg shadow p-8 text-center">
          <p class="text-gray-500">No proposals found. <a href="index.php?page=proposal-create&id=<?php echo $projectId; ?>" class="text-blue-600 hover:underline">Create one</a></p>
        </div>
      <?php else: ?>
        <div class="bg-white rounded-lg shadow overflow-hidden">
          <table class="w-full">
            <thead>
              <tr class="bg-gray-50 border-b">
                <th class="px-6 py-3 text-left font-semibold text-gray-700">Title</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-700">Owner</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-700">Created By</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-700">Status</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-700">Created Date</th>
                <th class="px-6 py-3 text-center font-semibold text-gray-700">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($proposals as $proposal): ?>
                <tr class="border-b hover:bg-gray-50">
                  <td class="px-6 py-4">
                    <p class="font-medium text-gray-900"><?php echo htmlspecialchars($proposal['proposal_title']); ?></p>
                    <?php if ($proposal['file_path']): ?>
                      <p class="text-xs text-gray-500 mt-1">📎 File attached</p>
                    <?php endif; ?>
                  </td>
                  <td class="px-6 py-4 text-gray-700"><?php echo htmlspecialchars($proposal['owner_name'] ?? '-'); ?></td>
                  <td class="px-6 py-4 text-gray-700"><?php echo htmlspecialchars($proposal['created_by_name'] ?? '-'); ?></td>
                  <td class="px-6 py-4">
                    <span class="px-3 py-1 rounded-full text-sm font-semibold 
                      <?php 
                        switch($proposal['status']) {
                          case 'draft': echo 'bg-gray-100 text-gray-800'; break;
                          case 'submitted': echo 'bg-blue-100 text-blue-800'; break;
                          case 'under_review': echo 'bg-yellow-100 text-yellow-800'; break;
                          case 'approved': echo 'bg-green-100 text-green-800'; break;
                          case 'rejected': echo 'bg-red-100 text-red-800'; break;
                          default: echo 'bg-gray-100 text-gray-800';
                        }
                      ?>">
                      <?php echo ucfirst(str_replace('_', ' ', $proposal['status'])); ?>
                    </span>
                  </td>
                  <td class="px-6 py-4 text-gray-700"><?php echo date('M d, Y', strtotime($proposal['created_at'])); ?></td>
                  <td class="px-6 py-4 text-center">
                    <a href="index.php?page=proposal-view&id=<?php echo $proposal['proposal_id']; ?>" class="text-blue-600 hover:text-blue-800 text-sm mr-3">View</a>
                    <a href="index.php?page=proposal-delete&id=<?php echo $proposal['proposal_id']; ?>" class="text-red-600 hover:text-red-800 text-sm" onclick="return confirm('Delete this proposal?');">Delete</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../layout/footer.php'; ?>
