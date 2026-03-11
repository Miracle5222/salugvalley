<?php
$users = $data['users'] ?? [];
?>

<div class="sv-container mt-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-sv-primary">User Management</h1>
        <a href="?page=admin_user_create" class="bg-sv-primary text-white px-4 py-2 rounded hover:bg-sv-secondary transition">
            + Add User
        </a>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-sv-muted border-b border-sv-gray-300">
                <tr>
                    <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Name</th>
                    <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Email</th>
                    <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Role</th>
                    <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Phone</th>
                    <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Status</th>
                    <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr class="border-b border-sv-gray-200 hover:bg-sv-muted transition">
                    <td class="px-6 py-4"><?php echo htmlspecialchars($user['full_name'] ?? $user['name'] ?? ''); ?></td>
                    <td class="px-6 py-4"><?php echo htmlspecialchars($user['email']); ?></td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-sm font-semibold bg-blue-100 text-blue-800">
                            <?php echo htmlspecialchars($user['role']); ?>
                        </span>
                    </td>
                    <td class="px-6 py-4"><?php echo htmlspecialchars($user['phone'] ?? '-'); ?></td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-sm font-semibold <?php echo $user['is_active'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                            <?php echo $user['is_active'] ? 'Active' : 'Inactive'; ?>
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <a href="?page=admin_user_edit&id=<?php echo $user['id'] ?? $user['user_id']; ?>" class="text-sv-primary hover:underline text-sm">Edit</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if (empty($users)): ?>
    <div class="bg-sv-muted rounded p-6 text-center text-sv-gray-600 mt-6">
        <p>No users found. <a href="?page=admin_user_create" class="text-sv-primary hover:underline">Create one now</a></p>
    </div>
    <?php endif; ?>
</div>
