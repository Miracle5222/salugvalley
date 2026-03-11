<?php include __DIR__ . '/../layout/header.php'; ?>
<div class="flex">
  <?php include __DIR__ . '/../layout/sidebar.php'; ?>

  <div class="flex-1 p-6 bg-gray-50 overflow-auto">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md">
      <div class="px-6 py-4 border-b">
        <h1 class="text-2xl font-bold"><?php echo isset($allocation) ? 'Edit Budget Allocation' : 'Create Budget Allocation'; ?></h1>
      </div>
      <div class="p-6">
        <form method="POST" action="<?php echo isset($allocation) ? 'index.php?page=budget_edit_submit' : 'index.php?page=budget_create_submit'; ?>">
          <?php if (isset($allocation)): ?>
            <input type="hidden" name="allocation_id" value="<?php echo $allocation['allocation_id']; ?>">
          <?php else: ?>
            <input type="hidden" name="project_id" value="<?php echo $projectId; ?>">
          <?php endif; ?>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Category</label>
            <select name="category" class="w-full border px-3 py-2 rounded" required>
              <option value="">Select Category</option>
              <option value="labor" <?php echo ($allocation['category'] ?? '') === 'labor' ? 'selected' : ''; ?>>Labor</option>
              <option value="materials" <?php echo ($allocation['category'] ?? '') === 'materials' ? 'selected' : ''; ?>>Materials</option>
              <option value="equipment" <?php echo ($allocation['category'] ?? '') === 'equipment' ? 'selected' : ''; ?>>Equipment</option>
              <option value="subcontractor" <?php echo ($allocation['category'] ?? '') === 'subcontractor' ? 'selected' : ''; ?>>Subcontractor</option>
              <option value="permits" <?php echo ($allocation['category'] ?? '') === 'permits' ? 'selected' : ''; ?>>Permits</option>
              <option value="contingency" <?php echo ($allocation['category'] ?? '') === 'contingency' ? 'selected' : ''; ?>>Contingency</option>
              <option value="other" <?php echo ($allocation['category'] ?? '') === 'other' ? 'selected' : ''; ?>>Other</option>
            </select>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Subcategory</label>
            <input type="text" name="subcategory" value="<?php echo htmlspecialchars($allocation['subcategory'] ?? ''); ?>" class="w-full border px-3 py-2 rounded">
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Description</label>
            <textarea name="description" class="w-full border px-3 py-2 rounded h-20"><?php echo htmlspecialchars($allocation['description'] ?? ''); ?></textarea>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Allocated Amount</label>
              <input type="number" name="allocated_amount" value="<?php echo $allocation['allocated_amount'] ?? 0; ?>" class="w-full border px-3 py-2 rounded" step="0.01" min="0" required>
            </div>

            <?php if (isset($allocation)): ?>
              <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Spent Amount</label>
                <input type="number" name="spent_amount" value="<?php echo $allocation['spent_amount'] ?? 0; ?>" class="w-full border px-3 py-2 rounded" step="0.01" min="0">
              </div>
            <?php endif; ?>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Vendor Name</label>
            <input type="text" name="vendor_name" value="<?php echo htmlspecialchars($allocation['vendor_name'] ?? ''); ?>" class="w-full border px-3 py-2 rounded">
          </div>

          <?php if (isset($allocation)): ?>
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Invoice Number</label>
              <input type="text" name="invoice_number" value="<?php echo htmlspecialchars($allocation['invoice_number'] ?? ''); ?>" class="w-full border px-3 py-2 rounded">
            </div>

            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Payment Status</label>
              <select name="payment_status" class="w-full border px-3 py-2 rounded">
                <option value="pending" <?php echo ($allocation['payment_status'] ?? '') === 'pending' ? 'selected' : ''; ?>>Pending</option>
                <option value="partial" <?php echo ($allocation['payment_status'] ?? '') === 'partial' ? 'selected' : ''; ?>>Partial</option>
                <option value="paid" <?php echo ($allocation['payment_status'] ?? '') === 'paid' ? 'selected' : ''; ?>>Paid</option>
                <option value="disputed" <?php echo ($allocation['payment_status'] ?? '') === 'disputed' ? 'selected' : ''; ?>>Disputed</option>
              </select>
            </div>
          <?php endif; ?>

          <div class="grid grid-cols-2 gap-4">
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Date Allocated</label>
              <input type="date" name="date_allocated" value="<?php echo htmlspecialchars($allocation['date_allocated'] ?? date('Y-m-d')); ?>" class="w-full border px-3 py-2 rounded">
            </div>
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Due Date</label>
              <input type="date" name="due_date" value="<?php echo htmlspecialchars($allocation['due_date'] ?? ''); ?>" class="w-full border px-3 py-2 rounded">
            </div>
          </div>

          <div class="mt-6 flex justify-end gap-2">
            <a href="index.php?page=budget&id=<?php echo isset($allocation) ? $allocation['project_id'] : $projectId; ?>" class="px-4 py-2 bg-gray-200 rounded">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save Allocation</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
</body>
</html>
