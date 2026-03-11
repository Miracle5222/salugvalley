<?php include __DIR__ . '/../layout/header.php'; ?>
<div class="flex">
  <?php include __DIR__ . '/../layout/sidebar.php'; ?>

  <div class="flex-1 p-6 bg-gray-50 overflow-auto">
    <div class="max-w-3xl mx-auto bg-white rounded-lg shadow-md">
      <div class="px-6 py-4 border-b">
        <h1 class="text-2xl font-bold"><?php echo isset($project) ? 'Edit Project Proposal' : 'Create Project Proposal'; ?></h1>
      </div>
      <div class="p-6">
        <?php if (!empty($error)): ?>
          <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-800 rounded"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" action="<?php echo isset($project) ? 'index.php?page=project_edit&id=' . intval($project['project_id']) : 'index.php?page=project_create'; ?>">
          
          <!-- Contract ID (Auto-generated, Read-only) -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Contract ID (Auto-generated)</label>
            <input type="text" value="<?php echo htmlspecialchars($project['contract_id'] ?? ''); ?>" class="w-full border px-3 py-2 rounded bg-gray-100 text-gray-600" readonly>
          </div>

          <!-- Contract Name -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Contract Name *</label>
            <input type="text" name="contract_name" value="<?php echo htmlspecialchars($project['contract_name'] ?? '') ?>" class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
          </div>

          <!-- Owner -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Owner *</label>
            <select name="owner_id" class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
              <option value="">-- Select an Owner --</option>
              <?php if (!empty($owners)): ?>
                <?php foreach ($owners as $o): ?>
                  <option value="<?php echo htmlspecialchars($o['ownerID']); ?>" 
                    <?php echo (isset($project['owner_id']) && $project['owner_id'] == $o['ownerID']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($o['owner_name']); ?>
                  </option>
                <?php endforeach; ?>
              <?php else: ?>
                <option value="">No owners available</option>
              <?php endif; ?>
            </select>
          </div>

          <!-- Project Manager -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Project Manager</label>
            <select name="project_manager_id" class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
              <option value="">-- Select a Project Manager --</option>
              <?php if (!empty($projectManagers)): ?>
                <?php foreach ($projectManagers as $pm): ?>
                  <option value="<?php echo htmlspecialchars($pm['user_id']); ?>" 
                    <?php echo (isset($project['project_manager_id']) && $project['project_manager_id'] == $pm['user_id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($pm['full_name']); ?>
                  </option>
                <?php endforeach; ?>
              <?php else: ?>
                <option value="">No project managers available</option>
              <?php endif; ?>
            </select>
          </div>

          <!-- Participation Percentage -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Participation % *</label>
            <div class="flex gap-2">
              <input type="number" name="participation_percentage" value="<?php echo htmlspecialchars($project['participation_percentage'] ?? 0) ?>" min="0" max="100" step="0.01" class="flex-1 border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
              <span class="flex items-center px-3 py-2 bg-gray-50 border rounded">%</span>
            </div>
          </div>

          <!-- Dimension and Unit -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Dimension *</label>
            <div class="flex gap-2">
              <input type="text" name="dimension" value="<?php echo htmlspecialchars($project['dimension'] ?? '') ?>" placeholder="e.g., 500" class="flex-1 border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
              <select name="dimension_unit" class="border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 min-w-32">
                <option value="sqft" <?php echo (isset($project['dimension_unit']) && $project['dimension_unit'] == 'sqft') ? 'selected' : ''; ?>>sq ft</option>
                <option value="sqm" <?php echo (isset($project['dimension_unit']) && $project['dimension_unit'] == 'sqm') ? 'selected' : ''; ?>>sq m</option>
                <option value="m" <?php echo (isset($project['dimension_unit']) && $project['dimension_unit'] == 'm') ? 'selected' : ''; ?>>m</option>
                <option value="km" <?php echo (isset($project['dimension_unit']) && $project['dimension_unit'] == 'km') ? 'selected' : ''; ?>>km</option>
                <option value="ln" <?php echo (isset($project['dimension_unit']) && $project['dimension_unit'] == 'ln') ? 'selected' : ''; ?>>ln (linear)</option>
                <option value="stories" <?php echo (isset($project['dimension_unit']) && $project['dimension_unit'] == 'stories') ? 'selected' : ''; ?>>stories</option>
                <option value="acres" <?php echo (isset($project['dimension_unit']) && $project['dimension_unit'] == 'acres') ? 'selected' : ''; ?>>acres</option>
                <option value="units" <?php echo (isset($project['dimension_unit']) && $project['dimension_unit'] == 'units') ? 'selected' : ''; ?>>units</option>
              </select>
            </div>
          </div>

          <!-- Start Date -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Start Date (mm/dd/yy) *</label>
            <input type="date" name="start_date" value="<?php echo htmlspecialchars($project['start_date'] ?? '') ?>" class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
          </div>

          <!-- Actual Completion Date -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Actual Completion Date (mm/dd/yy) *</label>
            <input type="date" name="completion_date" value="<?php echo htmlspecialchars($project['completion_date'] ?? '') ?>" class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
          </div>

          <!-- Status -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Status *</label>
            <select name="status" class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
              <option value="">-- Select Status --</option>
              <option value="Pending" <?php echo (isset($project['status']) && $project['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
              <option value="Ongoing" <?php echo (isset($project['status']) && $project['status'] == 'Ongoing') ? 'selected' : ''; ?>>Ongoing</option>
              <option value="Completed" <?php echo (isset($project['status']) && $project['status'] == 'Completed') ? 'selected' : ''; ?>>Completed</option>
              <option value="Cancelled" <?php echo (isset($project['status']) && $project['status'] == 'Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
            </select>
          </div>

          <!-- Budget -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Budget *</label>
            <div class="flex gap-2">
              <span class="flex items-center px-3 py-2 bg-gray-50 border rounded">₱</span>
              <input type="number" name="budget" value="<?php echo htmlspecialchars($project['budget'] ?? 0) ?>" min="0.01" step="0.01" class="flex-1 border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>
          </div>

          <!-- Proposal File Upload -->
          <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-1">Upload Proposal File (PDF, Word, PPT)</label>
            <input type="file" name="proposal_file" accept=".pdf,.doc,.docx,.ppt,.pptx" class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>

          <!-- Buttons -->
          <div class="flex justify-end gap-2 pt-4 border-t">
            <a href="index.php?page=projects" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save Project Proposal</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
</body>
</html>
