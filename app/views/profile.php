<?php include __DIR__ . '/layout/header.php'; ?>
<div class="flex">
  <?php include __DIR__ . '/layout/sidebar.php'; ?>

  <div class="flex-1 p-6 bg-gray-50 overflow-auto">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md">
      <div class="px-6 py-4 border-b">
        <h1 class="text-2xl font-bold">My Profile</h1>
      </div>
      <div class="p-6">
        <?php if (isset($_SESSION['profile_error'])): ?>
          <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
            <?php echo htmlspecialchars($_SESSION['profile_error']); ?>
          </div>
          <?php unset($_SESSION['profile_error']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['profile_success'])): ?>
          <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            <?php echo htmlspecialchars($_SESSION['profile_success']); ?>
          </div>
          <?php unset($_SESSION['profile_success']); ?>
        <?php endif; ?>

        <form method="POST" action="index.php?page=profile_update">
          <div class="mb-6 pb-6 border-b">
            <label class="block text-sm font-medium text-gray-700 mb-2">Role *</label>
            <select name="role" class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-600" required>
              <option value="owner" <?php echo ($user['role'] ?? '') === 'owner' ? 'selected' : ''; ?>>Owner</option>
              <option value="project_manager" <?php echo ($user['role'] ?? '') === 'project_manager' ? 'selected' : ''; ?>>Project Manager</option>
              <option value="admin" <?php echo ($user['role'] ?? '') === 'admin' ? 'selected' : ''; ?>>Admin</option>
            </select>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-600" required>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
            <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>" class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-600" required>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
            <input type="tel" name="phone" placeholder="Enter phone number" value="<?php echo isset($user['phone']) ? htmlspecialchars($user['phone']) : ''; ?>" class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-600">
          </div>

          <div class="mb-6 pb-6 border-b">
            <label class="block text-sm font-medium text-gray-700 mb-2">Change Password (leave blank to keep current password)</label>
            <input type="password" name="password" placeholder="Enter new password" class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-600">
          </div>

          <div class="mt-6 flex justify-end gap-2">
            <a href="index.php?page=dashboard" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save Changes</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
</body>
</html>
