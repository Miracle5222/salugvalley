<?php
$this->layout('layouts/app');
$projects = $data['projects'] ?? [];
$stats = $data['stats'] ?? [];
?>

<div class="sv-container mt-6">
    <h1 class="text-3xl font-bold text-sv-primary mb-6">Project Portfolio</h1>

    <!-- Summary Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded shadow p-6">
            <p class="text-sv-gray-600 text-sm font-semibold">Total Projects</p>
            <p class="text-3xl font-bold text-sv-primary"><?php echo count($projects); ?></p>
        </div>
        <div class="bg-white rounded shadow p-6">
            <p class="text-sv-gray-600 text-sm font-semibold">Completed</p>
            <p class="text-3xl font-bold text-green-600"><?php echo $stats['completed'] ?? 0; ?></p>
        </div>
        <div class="bg-white rounded shadow p-6">
            <p class="text-sv-gray-600 text-sm font-semibold">In Progress</p>
            <p class="text-3xl font-bold text-blue-600"><?php echo $stats['in_progress'] ?? 0; ?></p>
        </div>
        <div class="bg-white rounded shadow p-6">
            <p class="text-sv-gray-600 text-sm font-semibold">Total Budget</p>
            <p class="text-3xl font-bold text-purple-600">$<?php echo number_format($stats['total_budget'] ?? 0, 2); ?></p>
        </div>
    </div>

    <!-- Projects List -->
    <div class="space-y-4">
        <?php foreach ($projects as $project): ?>
        <div class="bg-white rounded shadow p-6 hover:shadow-lg transition">
            <div class="flex justify-between items-start mb-4">
                <div class="flex-1">
                    <h3 class="text-xl font-bold text-sv-primary"><?php echo htmlspecialchars($project['contract_name']); ?></h3>
                    <p class="text-sm text-sv-gray-600 mt-1">Project Manager: <?php echo htmlspecialchars($project['pm_name'] ?? 'Not assigned'); ?></p>
                </div>
                <span class="px-3 py-1 rounded-full text-sm font-semibold 
                    <?php
                    $status = $project['status'] ?? 'proposed';
                    switch ($status) {
                        case 'proposed':
                        case 'pending':
                            echo 'bg-yellow-100 text-yellow-800';
                            break;
                        case 'approved':
                            echo 'bg-green-100 text-green-800';
                            break;
                        case 'disapproved':
                            echo 'bg-red-100 text-red-800';
                            break;
                        case 'ongoing':
                            echo 'bg-blue-100 text-blue-800';
                            break;
                        case 'completed':
                            echo 'bg-purple-100 text-purple-800';
                            break;
                        default:
                            echo 'bg-gray-100 text-gray-800';
                    }
                    ?>">
                    <?php echo htmlspecialchars($project['status']); ?>
                </span>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4 text-sm">
                <div>
                    <p class="text-sv-gray-600 font-semibold">Budget</p>
                    <p class="text-lg font-bold text-sv-primary">₱<?php echo number_format($project['budget'] ?? 0, 2); ?></p>
                </div>
                <div>
                    <p class="text-sv-gray-600 font-semibold">Participation</p>
                    <p class="text-lg font-bold text-blue-600"><?php echo number_format($project['participation_percentage'] ?? 0, 2); ?>%</p>
                </div>
                <div>
                    <p class="text-sv-gray-600 font-semibold">Start Date</p>
                    <p class="text-sm"><?php echo date('M d, Y', strtotime($project['start_date'] ?? '')); ?></p>
                </div>
                <div>
                    <p class="text-sv-gray-600 font-semibold">Completion Date</p>
                    <p class="text-sm"><?php echo date('M d, Y', strtotime($project['completion_date'] ?? '')); ?></p>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex gap-2">
                <a href="?page=progress&id=<?php echo $project['project_id']; ?>" class="text-green-600 hover:underline font-semibold text-sm">
                    Progress Reports
                </a>
            </div>

            <!-- Status Update Buttons (only for proposed/pending) -->
            <?php if (in_array($project['status'], ['proposed', 'pending'])): ?>
            <div class="mt-4 pt-4 border-t flex gap-2">
                <form method="POST" action="index.php?page=owner_update_status" style="display:inline;">
                    <input type="hidden" name="project_id" value="<?php echo $project['project_id']; ?>">
                    <input type="hidden" name="status" value="approved">
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 font-semibold text-sm">
                        ✓ Approve Proposal
                    </button>
                </form>
                <form method="POST" action="index.php?page=owner_update_status" style="display:inline;">
                    <input type="hidden" name="project_id" value="<?php echo $project['project_id']; ?>">
                    <input type="hidden" name="status" value="disapproved">
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 font-semibold text-sm" onclick="return confirm('Are you sure you want to disapprove this proposal?')">
                        ✗ Disapprove Proposal
                    </button>
                </form>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>

    <?php if (empty($projects)): ?>
    <div class="bg-sv-muted rounded p-6 text-center text-sv-gray-600 mt-6">
        <p>No projects found. Create one to get started!</p>
    </div>
    <?php endif; ?>
</div>
