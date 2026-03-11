<?php
$this->layout('layouts/app');
$project = $data['project'] ?? null;
$contractors = $data['contractors'] ?? [];
?>

<div class="sv-container mt-6 max-w-2xl">
    <h1 class="text-3xl font-bold text-sv-primary mb-6">Create Task</h1>

    <div class="bg-white rounded shadow p-6">
        <form method="POST" class="space-y-4">
            <div>
                <label for="title" class="block text-sm font-semibold text-sv-gray-700 mb-2">Task Title</label>
                <input type="text" id="title" name="title" required
                    class="w-full px-4 py-2 border border-sv-gray-300 rounded focus:outline-none focus:border-sv-primary">
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-sv-gray-700 mb-2">Description</label>
                <textarea id="description" name="description" rows="4"
                    class="w-full px-4 py-2 border border-sv-gray-300 rounded focus:outline-none focus:border-sv-primary"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="assigned_to" class="block text-sm font-semibold text-sv-gray-700 mb-2">Assign To</label>
                    <select id="assigned_to" name="assigned_to" required
                        class="w-full px-4 py-2 border border-sv-gray-300 rounded focus:outline-none focus:border-sv-primary">
                        <option value="">-- Select Contractor --</option>
                        <?php foreach ($contractors as $contractor): ?>
                        <option value="<?php echo $contractor['id']; ?>">
                            <?php echo htmlspecialchars($contractor['full_name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="priority" class="block text-sm font-semibold text-sv-gray-700 mb-2">Priority</label>
                    <select id="priority" name="priority" required
                        class="w-full px-4 py-2 border border-sv-gray-300 rounded focus:outline-none focus:border-sv-primary">
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                        <option value="critical">Critical</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="start_date" class="block text-sm font-semibold text-sv-gray-700 mb-2">Start Date</label>
                    <input type="date" id="start_date" name="start_date" required
                        class="w-full px-4 py-2 border border-sv-gray-300 rounded focus:outline-none focus:border-sv-primary">
                </div>

                <div>
                    <label for="due_date" class="block text-sm font-semibold text-sv-gray-700 mb-2">Due Date</label>
                    <input type="date" id="due_date" name="due_date" required
                        class="w-full px-4 py-2 border border-sv-gray-300 rounded focus:outline-none focus:border-sv-primary">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="estimated_hours" class="block text-sm font-semibold text-sv-gray-700 mb-2">Estimated Hours</label>
                    <input type="number" id="estimated_hours" name="estimated_hours" step="0.5"
                        class="w-full px-4 py-2 border border-sv-gray-300 rounded focus:outline-none focus:border-sv-primary">
                </div>

                <div>
                    <label for="project_id" class="block text-sm font-semibold text-sv-gray-700 mb-2">Project</label>
                    <input type="hidden" name="project_id" value="<?php echo $_GET['project_id'] ?? ''; ?>">
                    <input type="text" readonly
                        value="<?php echo htmlspecialchars($project['name'] ?? ''); ?>"
                        class="w-full px-4 py-2 border border-sv-gray-300 rounded bg-sv-muted">
                </div>
            </div>

            <div class="flex gap-4 pt-4">
                <button type="submit" class="bg-sv-primary text-white px-6 py-2 rounded hover:bg-sv-secondary transition">
                    Create Task
                </button>
                <a href="?page=pm_dashboard" class="border border-sv-primary text-sv-primary px-6 py-2 rounded hover:bg-sv-muted transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
