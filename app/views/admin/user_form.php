<?php
$this->layout('layouts/app');
$user = $data['user'] ?? null;
$isEdit = $user !== null;
?>

<div class="sv-container mt-6 max-w-2xl">
    <h1 class="text-3xl font-bold text-sv-primary mb-6">
        <?php echo $isEdit ? 'Edit User' : 'Create New User'; ?>
    </h1>

    <div class="bg-white rounded shadow p-6">
        <form method="POST" class="space-y-4">
            <div>
                <label for="full_name" class="block text-sm font-semibold text-sv-gray-700 mb-2">Full Name</label>
                <input type="text" id="full_name" name="full_name" required
                    value="<?php echo htmlspecialchars($user['full_name'] ?? $user['name'] ?? ''); ?>"
                    class="w-full px-4 py-2 border border-sv-gray-300 rounded focus:outline-none focus:border-sv-primary">
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-sv-gray-700 mb-2">Email</label>
                <input type="email" id="email" name="email" required
                    value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>"
                    class="w-full px-4 py-2 border border-sv-gray-300 rounded focus:outline-none focus:border-sv-primary">
            </div>

            <div>
                <label for="phone" class="block text-sm font-semibold text-sv-gray-700 mb-2">Phone</label>
                <input type="tel" id="phone" name="phone"
                    value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>"
                    class="w-full px-4 py-2 border border-sv-gray-300 rounded focus:outline-none focus:border-sv-primary">
            </div>

            <div>
                <label for="role" class="block text-sm font-semibold text-sv-gray-700 mb-2">Role</label>
                <select id="role" name="role" required
                    class="w-full px-4 py-2 border border-sv-gray-300 rounded focus:outline-none focus:border-sv-primary">
                    <option value="">-- Select Role --</option>
                    <option value="admin" <?php echo ($user['role'] ?? '') === 'admin' ? 'selected' : ''; ?>>Admin</option>
                    <option value="project_manager" <?php echo ($user['role'] ?? '') === 'project_manager' ? 'selected' : ''; ?>>Project Manager</option>
                    <option value="owner" <?php echo ($user['role'] ?? '') === 'owner' ? 'selected' : ''; ?>>Owner</option>
                    <option value="contractor" <?php echo ($user['role'] ?? '') === 'contractor' ? 'selected' : ''; ?>>Contractor</option>
                </select>
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-sv-gray-700 mb-2">
                    Password <?php echo !$isEdit ? '(required)' : '(leave blank to keep current)'; ?>
                </label>
                <input type="password" id="password" name="password" <?php echo !$isEdit ? 'required' : ''; ?>
                    class="w-full px-4 py-2 border border-sv-gray-300 rounded focus:outline-none focus:border-sv-primary">
            </div>

            <div class="flex items-center gap-4">
                <label for="is_active" class="flex items-center gap-2">
                    <input type="checkbox" id="is_active" name="is_active" value="1"
                        <?php echo ($user['is_active'] ?? true) ? 'checked' : ''; ?>>
                    <span class="text-sm font-semibold text-sv-gray-700">Active User</span>
                </label>
            </div>

            <div class="flex gap-4 pt-4">
                <button type="submit" class="bg-sv-primary text-white px-6 py-2 rounded hover:bg-sv-secondary transition">
                    <?php echo $isEdit ? 'Update User' : 'Create User'; ?>
                </button>
                <a href="?page=admin_users" class="border border-sv-primary text-sv-primary px-6 py-2 rounded hover:bg-sv-muted transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
