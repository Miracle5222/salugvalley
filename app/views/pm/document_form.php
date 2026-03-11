<?php
$this->layout('layouts/app');
$project = $data['project'] ?? null;
?>

<div class="sv-container mt-6 max-w-2xl">
    <h1 class="text-3xl font-bold text-sv-primary mb-6">Upload Document</h1>

    <div class="bg-white rounded shadow p-6">
        <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="project_id" value="<?php echo $_GET['project_id'] ?? ''; ?>">

            <div>
                <label for="project_name" class="block text-sm font-semibold text-sv-gray-700 mb-2">Project</label>
                <input type="text" readonly
                    value="<?php echo htmlspecialchars($project['name'] ?? ''); ?>"
                    class="w-full px-4 py-2 border border-sv-gray-300 rounded bg-sv-muted">
            </div>

            <div>
                <label for="document_type" class="block text-sm font-semibold text-sv-gray-700 mb-2">Document Type</label>
                <select id="document_type" name="document_type" required
                    class="w-full px-4 py-2 border border-sv-gray-300 rounded focus:outline-none focus:border-sv-primary">
                    <option value="">-- Select Type --</option>
                    <option value="plan">Project Plan</option>
                    <option value="report">Progress Report</option>
                    <option value="budget">Budget Document</option>
                    <option value="contract">Contract</option>
                    <option value="specification">Specification</option>
                    <option value="other">Other</option>
                </select>
            </div>

            <div>
                <label for="title" class="block text-sm font-semibold text-sv-gray-700 mb-2">Document Title</label>
                <input type="text" id="title" name="title" required
                    class="w-full px-4 py-2 border border-sv-gray-300 rounded focus:outline-none focus:border-sv-primary">
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-sv-gray-700 mb-2">Description</label>
                <textarea id="description" name="description" rows="3"
                    class="w-full px-4 py-2 border border-sv-gray-300 rounded focus:outline-none focus:border-sv-primary"></textarea>
            </div>

            <div>
                <label for="file" class="block text-sm font-semibold text-sv-gray-700 mb-2">Select File</label>
                <input type="file" id="file" name="file" required
                    accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip"
                    class="w-full px-4 py-2 border border-sv-gray-300 rounded focus:outline-none focus:border-sv-primary">
                <p class="text-xs text-sv-gray-500 mt-1">Max file size: 10MB. Allowed: PDF, Word, Excel, PowerPoint, ZIP</p>
            </div>

            <div class="flex gap-4 pt-4">
                <button type="submit" class="bg-sv-primary text-white px-6 py-2 rounded hover:bg-sv-secondary transition">
                    Upload Document
                </button>
                <a href="?page=pm_dashboard" class="border border-sv-primary text-sv-primary px-6 py-2 rounded hover:bg-sv-muted transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
