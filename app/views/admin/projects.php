<?php
$projects = $data['projects'] ?? [];
$filter = $data['filter'] ?? '';
?>

<div class="sv-container mt-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-sv-primary">Projects</h1>
        <a href="?page=admin_project_create" class="bg-sv-primary text-white px-4 py-2 rounded hover:bg-sv-secondary transition">
            + New Project
        </a>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded shadow p-4 mb-6">
        <form method="GET" class="flex gap-2 items-center">
            <input type="hidden" name="page" value="admin_projects">
            <select name="filter" class="px-3 py-2 border border-sv-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-sv-primary">
                <option value="">All Statuses</option>
                <option value="proposed" <?php echo $filter === 'proposed' ? 'selected' : ''; ?>>Proposed</option>
                <option value="approved" <?php echo $filter === 'approved' ? 'selected' : ''; ?>>Approved</option>
                <option value="ongoing" <?php echo $filter === 'ongoing' ? 'selected' : ''; ?>>Ongoing</option>
                <option value="completed" <?php echo $filter === 'completed' ? 'selected' : ''; ?>>Completed</option>
                <option value="cancelled" <?php echo $filter === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
            </select>
            <button type="submit" class="bg-sv-primary text-white px-4 py-2 rounded hover:bg-sv-secondary transition">
                Filter
            </button>
        </form>
    </div>

    <!-- Projects Table -->
    <div class="bg-white rounded shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-sv-muted border-b border-sv-gray-300">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Project Name</th>
                        <th class="px-4 py-3 text-left font-semibold">Location</th>
                        <th class="px-4 py-3 text-left font-semibold">Status</th>
                        <th class="px-4 py-3 text-left font-semibold">Owner</th>
                        <th class="px-4 py-3 text-left font-semibold">Project Manager</th>
                        <th class="px-4 py-3 text-left font-semibold">Budget</th>
                        <th class="px-4 py-3 text-left font-semibold">Timeline</th>
                        <th class="px-4 py-3 text-center font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($projects as $project): ?>
                    <tr class="border-b hover:bg-sv-muted transition">
                        <td class="px-4 py-3 font-medium text-sv-primary"><?php echo htmlspecialchars($project['title']); ?></td>
                        <td class="px-4 py-3"><?php echo htmlspecialchars($project['location'] ?? 'N/A'); ?></td>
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
                        <td class="px-4 py-3 text-xs">
                            <?php 
                            $start = date_create($project['start_date']);
                            $end = date_create($project['end_date']);
                            echo $start ? date_format($start, 'M d, Y') : 'N/A';
                            echo ' - ';
                            echo $end ? date_format($end, 'M d, Y') : 'N/A';
                            ?>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <a href="?page=admin_project_detail&id=<?php echo $project['id']; ?>" class="text-sv-primary hover:underline text-xs">View</a>
                            <a href="?page=admin_project_edit&id=<?php echo $project['id']; ?>" class="text-blue-600 hover:underline text-xs ml-2">Edit</a>
                            <a href="?page=admin_project_delete&id=<?php echo $project['id']; ?>" class="text-red-600 hover:underline text-xs ml-2" onclick="return confirm('Are you sure?');">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php if (empty($projects)): ?>
            <div class="p-6 text-center text-sv-gray-600">
                No projects found.
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
