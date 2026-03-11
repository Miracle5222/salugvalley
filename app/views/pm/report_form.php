<?php
$this->layout('layouts/app');
$project = $data['project'] ?? null;
?>

<div class="sv-container mt-6 max-w-2xl">
    <h1 class="text-3xl font-bold text-sv-primary mb-6">Submit Progress Report</h1>

    <div class="bg-white rounded shadow p-6">
        <form method="POST" class="space-y-4">
            <input type="hidden" name="project_id" value="<?php echo $_GET['project_id'] ?? ''; ?>">

            <div>
                <label for="project_name" class="block text-sm font-semibold text-sv-gray-700 mb-2">Project</label>
                <input type="text" readonly
                    value="<?php echo htmlspecialchars($project['name'] ?? ''); ?>"
                    class="w-full px-4 py-2 border border-sv-gray-300 rounded bg-sv-muted">
            </div>

            <div>
                <label for="status" class="block text-sm font-semibold text-sv-gray-700 mb-2">Overall Status</label>
                <select id="status" name="status" required
                    class="w-full px-4 py-2 border border-sv-gray-300 rounded focus:outline-none focus:border-sv-primary">
                    <option value="">-- Select Status --</option>
                    <option value="on_track">On Track</option>
                    <option value="at_risk">At Risk</option>
                    <option value="behind_schedule">Behind Schedule</option>
                    <option value="completed">Completed</option>
                </select>
            </div>

            <div>
                <label for="work_completed" class="block text-sm font-semibold text-sv-gray-700 mb-2">Work Completed</label>
                <textarea id="work_completed" name="work_completed" rows="4" required
                    placeholder="Describe what work was completed this period..."
                    class="w-full px-4 py-2 border border-sv-gray-300 rounded focus:outline-none focus:border-sv-primary"></textarea>
            </div>

            <div>
                <label for="issues" class="block text-sm font-semibold text-sv-gray-700 mb-2">Issues / Blockers</label>
                <textarea id="issues" name="issues" rows="3"
                    placeholder="Describe any issues or blockers encountered..."
                    class="w-full px-4 py-2 border border-sv-gray-300 rounded focus:outline-none focus:border-sv-primary"></textarea>
            </div>

            <div>
                <label for="next_steps" class="block text-sm font-semibold text-sv-gray-700 mb-2">Next Steps</label>
                <textarea id="next_steps" name="next_steps" rows="3" required
                    placeholder="What will be done next period..."
                    class="w-full px-4 py-2 border border-sv-gray-300 rounded focus:outline-none focus:border-sv-primary"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="labor_hours" class="block text-sm font-semibold text-sv-gray-700 mb-2">Labor Hours This Period</label>
                    <input type="number" id="labor_hours" name="labor_hours" step="0.5"
                        class="w-full px-4 py-2 border border-sv-gray-300 rounded focus:outline-none focus:border-sv-primary">
                </div>

                <div>
                    <label for="budget_used" class="block text-sm font-semibold text-sv-gray-700 mb-2">Budget Used</label>
                    <input type="number" id="budget_used" name="budget_used" step="0.01"
                        class="w-full px-4 py-2 border border-sv-gray-300 rounded focus:outline-none focus:border-sv-primary">
                </div>
            </div>

            <div class="flex gap-4 pt-4">
                <button type="submit" class="bg-sv-primary text-white px-6 py-2 rounded hover:bg-sv-secondary transition">
                    Submit Report
                </button>
                <a href="?page=pm_dashboard" class="border border-sv-primary text-sv-primary px-6 py-2 rounded hover:bg-sv-muted transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
