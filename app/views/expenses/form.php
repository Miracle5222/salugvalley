<?php include __DIR__ . '/../layout/header.php'; ?>
<div class="flex">
  <?php include __DIR__ . '/../layout/sidebar.php'; ?>

  <div class="flex-1 p-6 bg-gray-50 overflow-auto">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md">
      <div class="px-6 py-4 border-b">
        <h1 class="text-2xl font-bold"><?php echo isset($expense) ? 'Edit Expense' : 'Add Expense'; ?></h1>
      </div>
      <div class="p-6">
        <form method="POST" enctype="multipart/form-data" action="<?php echo isset($expense) ? 'index.php?page=expense_edit_submit' : 'index.php?page=expense_create_submit'; ?>">
          <?php if (isset($expense)): ?>
            <input type="hidden" name="expense_id" value="<?php echo $expense['expense_id']; ?>">
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Project</label>
              <input type="text" value="<?php echo htmlspecialchars($expense['project_name'] ?? $expense['project_id']); ?>" class="w-full border px-3 py-2 rounded bg-gray-100 text-gray-600" readonly>
            </div>
          <?php else: ?>
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Project *</label>
              <select name="project_id" class="w-full border px-3 py-2 rounded" required>
                <option value="">Select Project</option>
                <?php foreach ($projects as $p): ?>
                  <option value="<?php echo $p['project_id']; ?>" <?php echo (isset($projectId) && $projectId == $p['project_id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($p['contract_name']); ?> (ID: <?php echo $p['project_id']; ?>)</option>
                <?php endforeach; ?>
              </select>
            </div>
          <?php endif; ?>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Category</label>
            <select name="category" class="w-full border px-3 py-2 rounded" required>
              <option value="">Select Category</option>
              <option value="labor" <?php echo ($expense['category'] ?? '') === 'labor' ? 'selected' : ''; ?>>Labor</option>
              <option value="materials" <?php echo ($expense['category'] ?? '') === 'materials' ? 'selected' : ''; ?>>Materials</option>
              <option value="equipment" <?php echo ($expense['category'] ?? '') === 'equipment' ? 'selected' : ''; ?>>Equipment</option>
              <option value="other" <?php echo ($expense['category'] ?? '') === 'other' ? 'selected' : ''; ?>>Other</option>
            </select>
          </div>
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Receipt Image</label>
            <input type="file" name="receipt_image" accept="image/*" class="w-full border px-3 py-2 rounded">
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Description</label>
            <textarea name="description" class="w-full border px-3 py-2 rounded h-20" required><?php echo htmlspecialchars($expense['description'] ?? ''); ?></textarea>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Amount</label>
            <input type="number" name="amount" value="<?php echo $expense['amount'] ?? 0; ?>" class="w-full border px-3 py-2 rounded" step="0.01" min="0" required>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Transaction Date</label>
            <input type="date" name="transaction_date" value="<?php echo htmlspecialchars($expense['transaction_date'] ?? date('Y-m-d')); ?>" class="w-full border px-3 py-2 rounded" required>
          </div>

          <?php if (isset($expense)): ?>
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Status</label>
              <select name="status" class="w-full border px-3 py-2 rounded">
                <option value="pending" <?php echo ($expense['status'] ?? '') === 'pending' ? 'selected' : ''; ?>>Pending</option>
                <option value="approved" <?php echo ($expense['status'] ?? '') === 'approved' ? 'selected' : ''; ?>>Approved</option>
                <option value="rejected" <?php echo ($expense['status'] ?? '') === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                <option value="paid" <?php echo ($expense['status'] ?? '') === 'paid' ? 'selected' : ''; ?>>Paid</option>
              </select>
            </div>
          <?php endif; ?>

          <div class="mt-6 flex justify-end gap-2">
            <a href="index.php?page=expenses&id=<?php echo isset($expense) ? $expense['project_id'] : $projectId; ?>" class="px-4 py-2 bg-gray-200 rounded">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save Expense</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
</body>
</html>
