<?php
$this->layout('layouts/app');
$project = $data['project'] ?? null;
$documents = $data['documents'] ?? [];
?>

<div class="sv-container mt-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-sv-primary">Documents: <?php echo htmlspecialchars($project['name']); ?></h1>
        <a href="?page=owner_dashboard" class="text-sv-primary hover:underline">← Back to Portfolio</a>
    </div>

    <!-- Document Repository -->
    <div class="bg-white rounded shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-sv-muted border-b border-sv-gray-300">
                <tr>
                    <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Title</th>
                    <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Type</th>
                    <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Uploaded By</th>
                    <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Date</th>
                    <th class="px-6 py-3 text-left font-semibold text-sv-gray-700">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($documents as $doc): ?>
                <tr class="border-b border-sv-gray-200 hover:bg-sv-muted transition">
                    <td class="px-6 py-4">
                        <div>
                            <p class="font-semibold text-sv-gray-700"><?php echo htmlspecialchars($doc['title']); ?></p>
                            <p class="text-xs text-sv-gray-500"><?php echo htmlspecialchars($doc['description'] ?? ''); ?></p>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-sm font-semibold bg-blue-100 text-blue-800">
                            <?php echo htmlspecialchars($doc['document_type']); ?>
                        </span>
                    </td>
                    <td class="px-6 py-4"><?php echo htmlspecialchars($doc['uploaded_by_name'] ?? '-'); ?></td>
                    <td class="px-6 py-4"><?php echo date('M d, Y', strtotime($doc['created_at'])); ?></td>
                    <td class="px-6 py-4">
                        <a href="<?php echo htmlspecialchars($doc['file_path']); ?>" target="_blank" class="text-sv-primary hover:underline font-semibold text-sm">
                            Download
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php if (empty($documents)): ?>
        <div class="text-center text-sv-gray-600 py-6">
            <p>No documents available for this project.</p>
        </div>
        <?php endif; ?>
    </div>
</div>
