<?php
$this->layout('layouts/app');
$project = $data['project'] ?? null;
$users = $data['users'] ?? [];
$isEdit = $project !== null;
?>

<div class="sv-container mt-6 max-w-2xl">
    <h1 class="text-3xl font-bold text-sv-primary mb-6">
        <?php echo $isEdit ? 'Edit Project' : 'Create New Project'; ?>
    </h1>

    <div class="bg-white rounded shadow p-6">
        <form method="POST" class="space-y-4">
            <div>
                <label for="name" class="block text-sm font-semibold text-sv-gray-700 mb-2">Project Name</label>
                <input type="text" id="name" name="name" required
                    value="<?php echo htmlspecialchars($project['name'] ?? ''); ?>"
                    class="w-full px-4 py-2 border border-sv-gray-300 rounded focus:outline-none focus:border-sv-primary">
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-sv-gray-700 mb-2">Description</label>
                <textarea id="description" name="description" rows="4"
                    class="w-full px-4 py-2 border border-sv-gray-300 rounded focus:outline-none focus:border-sv-primary"><?php echo htmlspecialchars($project['description'] ?? ''); ?></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="owner_id" class="block text-sm font-semibold text-sv-gray-700 mb-2">Owner</label>
                    <select id="owner_id" name="owner_id" required
                        class="w-full px-4 py-2 border border-sv-gray-300 rounded focus:outline-none focus:border-sv-primary">
                        <option value="">-- Select Owner --</option>
                        <?php foreach ($users as $user): ?>
                            <?php if ($user['role'] === 'owner'): ?>
                            <option value="<?php echo $user['id']; ?>" <?php echo ($project['owner_id'] ?? '') == $user['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($user['full_name']); ?>
                            </option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="project_manager_id" class="block text-sm font-semibold text-sv-gray-700 mb-2">Project Manager</label>
                    <select id="project_manager_id" name="project_manager_id"
                        class="w-full px-4 py-2 border border-sv-gray-300 rounded focus:outline-none focus:border-sv-primary">
                        <option value="">-- Select PM (Optional) --</option>
                        <?php foreach ($users as $user): ?>
                            <?php if ($user['role'] === 'project_manager'): ?>
                            <option value="<?php echo $user['id']; ?>" <?php echo ($project['project_manager_id'] ?? '') == $user['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($user['full_name']); ?>
                            </option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="start_date" class="block text-sm font-semibold text-sv-gray-700 mb-2">Start Date</label>
                    <input type="date" id="start_date" name="start_date" required
                        value="<?php echo htmlspecialchars($project['start_date'] ?? ''); ?>"
                        class="w-full px-4 py-2 border border-sv-gray-300 rounded focus:outline-none focus:border-sv-primary">
                </div>

                <div>
                    <label for="target_end_date" class="block text-sm font-semibold text-sv-gray-700 mb-2">Target End Date</label>
                    <input type="date" id="target_end_date" name="target_end_date" required
                        value="<?php echo htmlspecialchars($project['target_end_date'] ?? ''); ?>"
                        class="w-full px-4 py-2 border border-sv-gray-300 rounded focus:outline-none focus:border-sv-primary">
                </div>
            </div>

            <div>
                <label for="total_budget" class="block text-sm font-semibold text-sv-gray-700 mb-2">Total Budget</label>
                <input type="number" id="total_budget" name="total_budget" required step="0.01"
                    value="<?php echo htmlspecialchars($project['total_budget'] ?? ''); ?>"
                    class="w-full px-4 py-2 border border-sv-gray-300 rounded focus:outline-none focus:border-sv-primary">
            </div>

            <div class="flex gap-4 pt-4">
                <button type="submit" class="bg-sv-primary text-white px-6 py-2 rounded hover:bg-sv-secondary transition">
                    <?php echo $isEdit ? 'Update Project' : 'Create Project'; ?>
                </button>
                <a href="?page=admin_projects" class="border border-sv-primary text-sv-primary px-6 py-2 rounded hover:bg-sv-muted transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
