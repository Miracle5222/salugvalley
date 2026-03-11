<?php
$this->layout('layouts/app');
$notifications = $data['notifications'] ?? [];
?>

<div class="sv-container mt-6">
    <h1 class="text-3xl font-bold text-sv-primary mb-6">Notifications</h1>

    <?php if (!empty($notifications)): ?>
    <div class="space-y-4">
        <?php foreach ($notifications as $notification): ?>
        <div class="bg-white rounded shadow p-4 border-l-4 <?php echo $notification['is_read'] ? 'border-sv-gray-300 bg-gray-50' : 'border-sv-primary'; ?>">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <h3 class="font-bold text-sv-primary"><?php echo htmlspecialchars($notification['title'] ?? $notification['type']); ?></h3>
                    <p class="text-sv-gray-600 text-sm mt-1"><?php echo htmlspecialchars($notification['message']); ?></p>
                    <p class="text-xs text-sv-gray-500 mt-2"><?php echo date('M d, Y H:i', strtotime($notification['created_at'])); ?></p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                    <?php echo htmlspecialchars($notification['type']); ?>
                </span>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="bg-sv-muted rounded p-6 text-center text-sv-gray-600">
        <p>No notifications at this time.</p>
    </div>
    <?php endif; ?>
</div>
