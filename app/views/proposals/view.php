<?php include __DIR__ . '/../layout/header.php'; ?>
<div class="flex">
  <?php include __DIR__ . '/../layout/sidebar.php'; ?>

  <div class="flex-1 p-6 bg-gray-50 overflow-auto">
    <div class="max-w-4xl mx-auto">
      <?php if (!$proposal): ?>
        <div class="bg-white rounded-lg shadow p-8 text-center">
          <p class="text-red-600">Proposal not found</p>
          <a href="javascript:history.back()" class="text-blue-600 hover:underline mt-4 inline-block">Go back</a>
        </div>
      <?php else: ?>
        <div class="mb-6 flex justify-between items-start">
          <div>
            <h1 class="text-3xl font-bold text-gray-900"><?php echo htmlspecialchars($proposal['proposal_title']); ?></h1>
            <p class="text-sm text-gray-500 mt-1">Project: <?php echo htmlspecialchars($proposal['project_name']); ?></p>
          </div>
          <span class="px-4 py-2 rounded-full text-sm font-semibold 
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
        </div>

        <?php if (isset($_SESSION['success'])): ?>
          <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded flex items-center gap-3">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <span><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></span>
          </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
          <!-- Main Content -->
          <div class="lg:col-span-2 space-y-6">
            <!-- Description -->
            <div class="bg-white rounded-lg shadow p-6">
              <h2 class="text-lg font-semibold text-gray-900 mb-4">Description</h2>
              <p class="text-gray-700 leading-relaxed"><?php echo nl2br(htmlspecialchars($proposal['proposal_description'] ?? 'No description provided')); ?></p>
            </div>

            <!-- File -->
            <?php if ($proposal['file_path']): ?>
              <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Attachment</h2>
                <div class="flex items-center justify-between p-4 border border-gray-300 rounded-lg">
                  <div class="flex items-center gap-3">
                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                      <path d="M8 16.5a1 1 0 11-2 0 1 1 0 012 0zM15 7a2 2 0 11-4 0 2 2 0 014 0z"/>
                      <path d="M12.93 11.93a7 7 0 10-9.86 0"/>
                    </svg>
                    <span class="text-gray-700"><?php echo basename($proposal['file_path']); ?></span>
                  </div>
                  <a href="<?php echo htmlspecialchars($proposal['file_path']); ?>" download class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm font-semibold">Download</a>
                </div>
              </div>
            <?php endif; ?>
          </div>

          <!-- Sidebar Info -->
          <div class="space-y-6">
            <!-- Timeline -->
            <div class="bg-white rounded-lg shadow p-6">
              <h2 class="text-lg font-semibold text-gray-900 mb-4">Timeline</h2>
              <div class="space-y-3 text-sm">
                <div>
                  <p class="text-gray-500">Created</p>
                  <p class="font-medium text-gray-900"><?php echo date('M d, Y H:i', strtotime($proposal['created_at'])); ?></p>
                  <?php if ($proposal['created_by_name']): ?>
                    <p class="text-gray-600"><?php echo htmlspecialchars($proposal['created_by_name']); ?></p>
                  <?php endif; ?>
                </div>
                <?php if ($proposal['submission_date']): ?>
                  <div>
                    <p class="text-gray-500">Submitted</p>
                    <p class="font-medium text-gray-900"><?php echo date('M d, Y H:i', strtotime($proposal['submission_date'])); ?></p>
                  </div>
                <?php endif; ?>
                <?php if ($proposal['review_date']): ?>
                  <div>
                    <p class="text-gray-500">Reviewed</p>
                    <p class="font-medium text-gray-900"><?php echo date('M d, Y H:i', strtotime($proposal['review_date'])); ?></p>
                    <?php if ($proposal['reviewed_by_name']): ?>
                      <p class="text-gray-600"><?php echo htmlspecialchars($proposal['reviewed_by_name']); ?></p>
                    <?php endif; ?>
                  </div>
                <?php endif; ?>
              </div>
            </div>

            <!-- Owner Information -->
            <?php if ($proposal['owner_name']): ?>
              <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Owner</h2>
                <div class="space-y-3 text-sm">
                  <div>
                    <p class="text-gray-500">Assigned To</p>
                    <p class="font-medium text-gray-900"><?php echo htmlspecialchars($proposal['owner_name']); ?></p>
                  </div>
                </div>
              </div>
            <?php endif; ?>

            <!-- Status Update -->
            <?php if ($isAdmin || $isCreator): ?>
              <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Update Status</h2>
                <form method="POST" action="index.php?page=proposal-update-status&id=<?php echo $proposal['proposal_id']; ?>" class="space-y-3">
                  <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                    <option value="draft" <?php echo $proposal['status'] === 'draft' ? 'selected' : ''; ?>>Draft</option>
                    <option value="submitted" <?php echo $proposal['status'] === 'submitted' ? 'selected' : ''; ?>>Submitted</option>
                    <option value="under_review" <?php echo $proposal['status'] === 'under_review' ? 'selected' : ''; ?>>Under Review</option>
                    <option value="approved" <?php echo $proposal['status'] === 'approved' ? 'selected' : ''; ?>>Approved</option>
                    <option value="rejected" <?php echo $proposal['status'] === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                  </select>
                  <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold text-sm">Save Status</button>
                </form>
              </div>
            <?php endif; ?>

            <!-- Actions -->
            <div class="flex gap-2">
              <a href="index.php?page=proposals-list&id=<?php echo $proposal['project_id']; ?>" class="flex-1 px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 font-semibold text-center text-sm">Back</a>
              <a href="index.php?page=proposal-delete&id=<?php echo $proposal['proposal_id']; ?>" class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-semibold text-center text-sm" onclick="return confirm('Delete this proposal?');">Delete</a>
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../layout/footer.php'; ?>
