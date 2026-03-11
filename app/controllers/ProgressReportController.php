<?php

class ProgressReportController {
    private $db;
    private $projectModel;
    private $progressModel;

    public function __construct($database) {
        $this->db = $database;
        
        require_once __DIR__ . '/../models/Project.php';
        require_once __DIR__ . '/../models/ProgressReport.php';
        
        $this->projectModel = new Project($database);
        $this->progressModel = new ProgressReport($database);
    }

    /**
     * Check if current user can access progress reports for a project
     */
    private function canAccessProject($projectId) {
        $user = $_SESSION['user'] ?? null;
        if (!$user) {
            return false;
        }

        $project = $this->projectModel->findById($projectId);
        if (!$project) {
            return false;
        }

        $userId = $user['user_id'] ?? $user['id'];
        $role = $user['role'] ?? null;

        // Admin can access all projects
        if ($role === 'admin') {
            return true;
        }

        // Project manager can access projects they manage
        if ($role === 'project_manager' && $project['project_manager_id'] == $userId) {
            return true;
        }

        // Owner can access their own projects
        if ($role === 'owner' && $project['owner_id'] == $userId) {
            return true;
        }

        return false;
    }

    /**
     * View all progress reports for a project
     */
    public function viewReports() {
        $projectId = $_GET['id'] ?? null;
        if (!$projectId) {
            header('Location: index.php?page=dashboard');
            exit;
        }

        if (!$this->canAccessProject($projectId)) {
            header('Location: index.php?page=dashboard');
            exit;
        }

        $project = $this->projectModel->findById($projectId);
        $reports = $this->progressModel->findByProjectId($projectId);

        require_once __DIR__ . '/../views/progress/index.php';
    }

    /**
     * Show form to create new progress report
     */
    public function createReportForm() {
        $projectId = $_GET['id'] ?? null;
        if (!$projectId) {
            header('Location: index.php?page=dashboard');
            exit;
        }

        if (!$this->canAccessProject($projectId)) {
            header('Location: index.php?page=dashboard');
            exit;
        }

        // Only admin and project manager can create reports
        $user = $_SESSION['user'] ?? null;
        $role = $user['role'] ?? null;
        if ($role !== 'admin' && $role !== 'project_manager') {
            header('Location: index.php?page=progress&id=' . $projectId);
            exit;
        }

        $project = $this->projectModel->findById($projectId);
        $projects = [$project]; // Pass single project as array for form

        require_once __DIR__ . '/../views/progress/form.php';
    }

    /**
     * Store new progress report
     */
    public function storeReport() {
        $projectId = $_POST['project_id'] ?? null;
        if (!$projectId) {
            header('Location: index.php?page=dashboard');
            exit;
        }

        if (!$this->canAccessProject($projectId)) {
            header('Location: index.php?page=dashboard');
            exit;
        }

        // Only admin and project manager can create reports
        $user = $_SESSION['user'] ?? null;
        $role = $user['role'] ?? null;
        if ($role !== 'admin' && $role !== 'project_manager') {
            header('Location: index.php?page=progress&id=' . $projectId);
            exit;
        }

        $reportedBy = $user['user_id'] ?? $user['id'];
        $reportDate = $_POST['report_date'] ?? date('Y-m-d');
        $overallProgress = $_POST['overall_progress'] ?? 0;
        $workCompleted = $_POST['work_completed'] ?? '';
        $issuesEncountered = $_POST['issues_encountered'] ?? '';
        $safetyNotes = $_POST['safety_notes'] ?? '';

        $this->progressModel->create(
            $projectId,
            $reportedBy,
            $reportDate,
            $overallProgress,
            $workCompleted,
            $issuesEncountered,
            $safetyNotes
        );

        header("Location: index.php?page=progress&id=$projectId");
        exit;
    }

    /**
     * Show form to edit progress report
     */
    public function editReportForm() {
        $reportId = $_GET['id'] ?? null;
        if (!$reportId) {
            header('Location: index.php?page=dashboard');
            exit;
        }

        $report = $this->progressModel->findById($reportId);
        if (!$report) {
            header('Location: index.php?page=dashboard');
            exit;
        }

        $projectId = $report['project_id'];
        if (!$this->canAccessProject($projectId)) {
            header('Location: index.php?page=dashboard');
            exit;
        }

        // Only admin and project manager can edit reports
        $user = $_SESSION['user'] ?? null;
        $role = $user['role'] ?? null;
        if ($role !== 'admin' && $role !== 'project_manager') {
            header('Location: index.php?page=progress&id=' . $projectId);
            exit;
        }

        $project = $this->projectModel->findById($projectId);

        require_once __DIR__ . '/../views/progress/form.php';
    }

    /**
     * Update progress report
     */
    public function updateReport() {
        $reportId = $_POST['report_id'] ?? null;
        if (!$reportId) {
            header('Location: index.php?page=dashboard');
            exit;
        }

        $report = $this->progressModel->findById($reportId);
        if (!$report) {
            header('Location: index.php?page=dashboard');
            exit;
        }

        $projectId = $report['project_id'];
        if (!$this->canAccessProject($projectId)) {
            header('Location: index.php?page=dashboard');
            exit;
        }

        // Only admin and project manager can edit reports
        $user = $_SESSION['user'] ?? null;
        $role = $user['role'] ?? null;
        if ($role !== 'admin' && $role !== 'project_manager') {
            header('Location: index.php?page=progress&id=' . $projectId);
            exit;
        }

        $overallProgress = $_POST['overall_progress'] ?? 0;
        $workCompleted = $_POST['work_completed'] ?? '';
        $issuesEncountered = $_POST['issues_encountered'] ?? '';
        $safetyNotes = $_POST['safety_notes'] ?? '';

        $this->progressModel->update(
            $reportId,
            $overallProgress,
            $workCompleted,
            $issuesEncountered,
            $safetyNotes
        );

        header("Location: index.php?page=progress&id=$projectId");
        exit;
    }

    /**
     * Delete progress report
     */
    public function deleteReport() {
        $reportId = $_GET['id'] ?? null;
        if (!$reportId) {
            header('Location: index.php?page=dashboard');
            exit;
        }

        $report = $this->progressModel->findById($reportId);
        if (!$report) {
            header('Location: index.php?page=dashboard');
            exit;
        }

        $projectId = $report['project_id'];
        if (!$this->canAccessProject($projectId)) {
            header('Location: index.php?page=dashboard');
            exit;
        }

        // Only admin and project manager can delete reports
        $user = $_SESSION['user'] ?? null;
        $role = $user['role'] ?? null;
        if ($role !== 'admin' && $role !== 'project_manager') {
            header('Location: index.php?page=progress&id=' . $projectId);
            exit;
        }

        $this->progressModel->delete($reportId);

        header("Location: index.php?page=progress&id=$projectId");
        exit;
    }
}
?>
