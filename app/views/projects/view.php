<?php include __DIR__ . '/../layout/header.php'; ?>
<div class="flex">
  <?php include __DIR__ . '/../layout/sidebar.php'; ?>

  <div class="flex-1 p-6 bg-gray-50 overflow-auto">
    <div class="max-w-3xl mx-auto bg-white rounded-lg shadow-md">
      <div class="px-6 py-4 border-b flex items-center justify-between">
        <h1 class="text-2xl font-bold">Project Details</h1>
        <?php if (!empty($project) && isset($_SESSION['user']['role']) && $_SESSION['user']['role'] !== 'owner'): ?>
          <a href="index.php?page=project_edit&id=<?php echo $project['project_id']; ?>" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Edit</a>
        <?php endif; ?>
      </div>
      <div class="p-6">
        <?php if (!empty($project)): ?>
          <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4">
            <dt class="font-semibold">Contract ID</dt>
            <dd><?php echo htmlspecialchars($project['contract_id'] ?? '-'); ?></dd>

            <dt class="font-semibold">Contract Name</dt>
            <dd><?php echo htmlspecialchars($project['contract_name'] ?? '-'); ?></dd>

            <dt class="font-semibold">Owner</dt>
            <dd><?php echo htmlspecialchars($project['owner'] ?? '-'); ?></dd>

            <dt class="font-semibold">Project Manager</dt>
            <dd><?php echo htmlspecialchars($project['project_manager_name'] ?? '-'); ?></dd>

            <dt class="font-semibold">Participation %</dt>
            <dd><?php echo htmlspecialchars($project['participation_percentage'] ?? '0'); ?>%</dd>

            <dt class="font-semibold">Status</dt>
            <dd>
              <?php if (isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'owner'): ?>
                <form method="POST" action="index.php?page=project_update_status" class="flex items-center gap-2">
                  <input type="hidden" name="project_id" value="<?php echo $project['project_id']; ?>">
                  <select name="status" class="px-3 py-2 border border-gray-300 rounded" onchange="this.form.submit()">
                    <option value="">-- Change Status --</option>
                    <option value="proposed" <?php echo $project['status'] === 'proposed' ? 'selected' : ''; ?>>Proposed</option>
                    <option value="approved" <?php echo $project['status'] === 'approved' ? 'selected' : ''; ?>>Approved</option>
                    <option value="ongoing" <?php echo $project['status'] === 'ongoing' ? 'selected' : ''; ?>>Ongoing</option>
                    <option value="on_hold" <?php echo $project['status'] === 'on_hold' ? 'selected' : ''; ?>>On Hold</option>
                    <option value="completed" <?php echo $project['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                    <option value="cancelled" <?php echo $project['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                    <option value="pending" <?php echo $project['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="disapproved" <?php echo $project['status'] === 'disapproved' ? 'selected' : ''; ?>>Disapproved</option>
                  </select>
                </form>
              <?php else: ?>
                <span class="inline-block px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm font-medium"><?php echo htmlspecialchars($project['status'] ?? '-'); ?></span>
              <?php endif; ?>
            </dd>

            <dt class="font-semibold">Start Date</dt>
            <dd><?php echo htmlspecialchars($project['start_date'] ?? '-'); ?></dd>

            <dt class="font-semibold">Completion Date</dt>
            <dd><?php echo htmlspecialchars($project['completion_date'] ?? '-'); ?></dd>

            <dt class="font-semibold">Budget</dt>
            <dd>₱<?php echo number_format($project['budget'] ?? 0, 2); ?></dd>

            <dt class="font-semibold">Proposal File</dt>
            <dd>
              <?php if (!empty($project['proposal_file'])): ?>
                <?php
                  $file = $project['proposal_file'];
                  $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                  $fileUrl = '../uploads/proposals/' . urlencode($file);
                ?>
                <?php if ($ext === 'pdf'): ?>
                  <iframe src="<?php echo $fileUrl; ?>" width="100%" height="600px" style="border:1px solid #ccc;"></iframe>
                  <div class="mt-2">
                    <a href="<?php echo $fileUrl; ?>" target="_blank" class="text-blue-600 hover:underline">View PDF fully (scrollable)</a>
                  </div>
                <?php elseif (in_array($ext, ['doc','docx','ppt','pptx'])): ?>
                  <iframe src="https://view.officeapps.live.com/op/embed.aspx?src=<?php echo urlencode((isset($_SERVER['HTTPS']) ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/' . $fileUrl); ?>" width="100%" height="600px" style="border:1px solid #ccc;"></iframe>
                  <div class="mt-2 text-xs text-gray-500">If the preview does not load, <a href="<?php echo $fileUrl; ?>" target="_blank" class="text-blue-600 hover:underline">download the file</a>.</div>
                <?php else: ?>
                  <a href="<?php echo $fileUrl; ?>" target="_blank" class="text-blue-600 hover:underline">View File</a>
                <?php endif; ?>
              <?php else: ?>
                <span class="text-gray-500">No file uploaded</span>
              <?php endif; ?>
            </dd>
          </dl>
        <?php else: ?>
          <div class="text-center py-12">
            <p class="text-gray-600">Project not found.</p>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
</body>
</html>
