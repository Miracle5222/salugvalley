<?php
$stats = $data['stats'] ?? [];
?>

<div class="sv-container mt-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-sv-primary">Admin Dashboard</h1>
        <a href="?page=admin_project_create" class="bg-sv-primary text-white px-4 py-2 rounded hover:bg-sv-secondary transition">
            + New Project
        </a>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded shadow p-6 border-l-4 border-sv-primary">
            <p class="text-sv-gray-600 text-sm font-semibold">Total Projects</p>
            <p class="text-3xl font-bold text-sv-primary"><?php echo $stats['total'] ?? 0; ?></p>
        </div>
        <div class="bg-white rounded shadow p-6 border-l-4 border-yellow-400">
            <p class="text-sv-gray-600 text-sm font-semibold">Proposed</p>
            <p class="text-3xl font-bold text-yellow-500"><?php echo $stats['proposed'] ?? 0; ?></p>
        </div>
        <div class="bg-white rounded shadow p-6 border-l-4 border-blue-500">
            <p class="text-sv-gray-600 text-sm font-semibold">Ongoing</p>
            <p class="text-3xl font-bold text-blue-500"><?php echo $stats['ongoing'] ?? 0; ?></p>
        </div>
        <div class="bg-white rounded shadow p-6 border-l-4 border-green-500">
            <p class="text-sv-gray-600 text-sm font-semibold">Completed</p>
            <p class="text-3xl font-bold text-green-500"><?php echo $stats['completed'] ?? 0; ?></p>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded shadow p-6 mb-6">
        <h2 class="text-xl font-bold text-sv-primary mb-4">Quick Actions</h2>
        <div class="flex flex-wrap gap-3">
            <a href="?page=admin_projects" class="bg-sv-primary text-white px-4 py-2 rounded hover:bg-sv-secondary transition text-sm">
                View All Projects
            </a>
            <a href="?page=admin_projects&filter=proposed" class="bg-yellow-400 text-sv-gray-900 px-4 py-2 rounded hover:bg-yellow-500 transition text-sm">
                View Proposed Projects
            </a>
            <a href="?page=admin_project_create" class="border border-sv-primary text-sv-primary px-4 py-2 rounded hover:bg-sv-muted transition text-sm">
                Create New Project
            </a>
        </div>
    </div>

    <!-- Recent Projects -->
    <div class="bg-white rounded shadow p-6">
        <h2 class="text-xl font-bold text-sv-primary mb-4">Recent Projects</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-sv-muted border-b border-sv-gray-300">
                    <tr>
                        <th class="px-4 py-2 text-left font-semibold">Project Name</th>
                        <th class="px-4 py-2 text-left font-semibold">Status</th>
                        <th class="px-4 py-2 text-left font-semibold">Owner</th>
                        <th class="px-4 py-2 text-left font-semibold">PM</th>
                        <th class="px-4 py-2 text-left font-semibold">Budget</th>
                        <th class="px-4 py-2 text-center font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data['recent_projects'] ?? [] as $project): ?>
                    <tr class="border-b hover:bg-sv-muted transition">
                        <td class="px-4 py-3 font-medium text-sv-primary"><?php echo htmlspecialchars($project['title']); ?></td>
                        <td class="px-4 py-3">
                            <?php 
                            $status = $project['status'] ?? '';
                            $statusClass = ($status === 'proposed') ? 'bg-yellow-100 text-yellow-800' : 
                                          (($status === 'approved') ? 'bg-blue-100 text-blue-800' :
                                          (($status === 'ongoing') ? 'bg-indigo-100 text-indigo-800' :
                                          (($status === 'completed') ? 'bg-green-100 text-green-800' :
                                          (($status === 'cancelled') ? 'bg-red-100 text-red-800' :
                                          'bg-gray-100 text-gray-800'))));
                            ?>
                            <span class="px-2 py-1 rounded text-xs font-semibold <?php echo $statusClass; ?>">
                                <?php echo ucfirst($project['status']); ?>
                            </span>
                        </td>
                        <td class="px-4 py-3"><?php echo htmlspecialchars($project['owner_name'] ?? 'N/A'); ?></td>
                        <td class="px-4 py-3"><?php echo htmlspecialchars($project['pm_name'] ?? 'Unassigned'); ?></td>
                        <td class="px-4 py-3">₱<?php echo number_format($project['budget'] ?? 0, 2); ?></td>
                        <td class="px-4 py-3 text-center">
                            <a href="?page=admin_project_detail&id=<?php echo $project['id']; ?>" class="text-sv-primary hover:underline text-xs">View</a>
                            <a href="?page=admin_project_edit&id=<?php echo $project['id']; ?>" class="text-blue-600 hover:underline text-xs ml-2">Edit</a>
                            <a href="?page=admin_project_delete&id=<?php echo $project['id']; ?>" class="text-red-600 hover:underline text-xs ml-2" onclick="return confirm('Are you sure?');">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
