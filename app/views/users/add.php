<?php include __DIR__ . '/../layout/header.php'; ?>
<div class="flex">
  <?php include __DIR__ . '/../layout/sidebar.php'; ?>

  <div class="flex-1 p-6 bg-gray-50 overflow-auto">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md overflow-hidden">
  <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
    <h1 class="text-2xl font-bold text-white">Add New User</h1>
    <p class="text-blue-100 text-sm mt-1">Create a new user account in the system</p>
  </div>

  <form method="POST" action="index.php?page=users-add" class="p-6">
    <!-- Error Messages -->
    <?php if (!empty($errors)): ?>
      <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
        <h3 class="text-red-800 font-semibold mb-2">Please fix the following errors:</h3>
        <ul class="list-disc pl-5 space-y-1">
          <?php foreach ($errors as $error): ?>
            <li class="text-red-700 text-sm"><?php echo htmlspecialchars($error); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <!-- First / Middle / Last Name -->
      <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
          <label for="first_name" class="block text-gray-700 font-semibold mb-2">First Name <span class="text-red-500">*</span></label>
          <input
            type="text"
            id="first_name"
            name="first_name"
            value="<?php echo htmlspecialchars($form_data['first_name'] ?? ''); ?>"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            placeholder="John"
            required
          >
        </div>

        <div>
          <label for="middle_name" class="block text-gray-700 font-semibold mb-2">Middle Name</label>
          <input
            type="text"
            id="middle_name"
            name="middle_name"
            value="<?php echo htmlspecialchars($form_data['middle_name'] ?? ''); ?>"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            placeholder="Optional"
          >
        </div>

        <div>
          <label for="last_name" class="block text-gray-700 font-semibold mb-2">Last Name <span class="text-red-500">*</span></label>
          <input
            type="text"
            id="last_name"
            name="last_name"
            value="<?php echo htmlspecialchars($form_data['last_name'] ?? ''); ?>"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            placeholder="Doe"
            required
          >
        </div>
      </div>

      <!-- Email -->
      <div>
        <label for="email" class="block text-gray-700 font-semibold mb-2">Email <span class="text-red-500">*</span></label>
        <input 
          type="email" 
          id="email" 
          name="email" 
          value="<?php echo htmlspecialchars($form_data['email'] ?? ''); ?>"
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
          placeholder="john@example.com"
          required
        >
      </div>

      <!-- Role -->
      <div>
        <label for="role" class="block text-gray-700 font-semibold mb-2">Role <span class="text-red-500">*</span></label>
        <select 
          id="role" 
          name="role"
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
          required
        >
          <option value="">Select a role</option>
          <option value="contractor" <?php echo ($form_data['role'] ?? '') === 'contractor' ? 'selected' : ''; ?>>Contractor (Staff)</option>
          <option value="project_manager" <?php echo ($form_data['role'] ?? '') === 'project_manager' ? 'selected' : ''; ?>>Project Manager</option>
          <option value="owner" <?php echo ($form_data['role'] ?? '') === 'owner' ? 'selected' : ''; ?>>Owner</option>
          <option value="admin" <?php echo ($form_data['role'] ?? '') === 'admin' ? 'selected' : ''; ?>>Admin</option>
        </select>
      </div>

      <!-- Phone -->
      <div>
        <label for="phone" class="block text-gray-700 font-semibold mb-2">Phone Number</label>
        <input 
          type="tel" 
          id="phone" 
          name="phone" 
          value="<?php echo htmlspecialchars($form_data['phone'] ?? ''); ?>"
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
          placeholder="+1 (555) 123-4567"
        >
      </div>

      <!-- Password -->
      <div>
        <label for="password" class="block text-gray-700 font-semibold mb-2">Password <span class="text-red-500">*</span></label>
        <input 
          type="password" 
          id="password" 
          name="password" 
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
          placeholder="Minimum 6 characters"
          required
        >
        <p class="text-gray-500 text-xs mt-1">Minimum 6 characters</p>
      </div>

      <!-- Confirm Password -->
      <div>
        <label for="confirm_password" class="block text-gray-700 font-semibold mb-2">Confirm Password <span class="text-red-500">*</span></label>
        <input 
          type="password" 
          id="confirm_password" 
          name="confirm_password" 
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
          placeholder="Re-enter password"
          required
        >
      </div>
    </div>

    <!-- Info Box -->
    <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
      <p class="text-sm text-blue-800">
        <span class="font-semibold">Note:</span> 
        <ul class="list-disc pl-5 mt-1 space-y-1">
          <li>Project Manager accounts require email and password for login</li>
          <li>Owner accounts require email and password for login</li>
          <li>Staff/Contractor accounts are managed by administrators</li>
        </ul>
      </p>
    </div>

    <!-- Action Buttons -->
    <div class="mt-6 flex gap-3 justify-end">
      <a href="index.php?page=users-view" class="px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold rounded-lg transition duration-200">
        Cancel
      </a>
      <button 
        type="submit" 
        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition duration-200 flex items-center gap-2"
      >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path d="M12 4v16m8-8H4" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
        </svg>
        Create User
      </button>
    </div>
  </form>
</div>

<style>
  input:focus, select:focus {
    outline: none;
  }
</style>    </div>
  </div>
</div>
</body>
</html>