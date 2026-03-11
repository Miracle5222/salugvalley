<?php
require_once __DIR__ . '/../models/Project.php';

class OwnerController {
    private static function checkOwner() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'owner') {
            header('Location: index.php?page=login&role=owner');
            exit;
        }
    }

    // Owner Dashboard - Portfolio view
    public static function dashboard() {
        self::checkOwner();
        $pdo = getPDO();
        $ownerId = $_SESSION['user']['user_id'] ?? $_SESSION['user']['id'];

        // Get owned projects
        $stmt = $pdo->prepare("SELECT p.*, pm.full_name as pm_name FROM projects p 
                       LEFT JOIN users pm ON p.project_manager_id = pm.user_id 
                       WHERE p.owner_id = ? ORDER BY p.created_at DESC");
        $stmt->execute([$ownerId]);
        $projects = $stmt->fetchAll();

        // Portfolio summary
        $stmt = $pdo->prepare("SELECT COUNT(*) as total, 
                               SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                               SUM(CASE WHEN status = 'ongoing' THEN 1 ELSE 0 END) as ongoing,
                               SUM(budget) as total_budget,
                               SUM(actual_cost) as total_spent
                               FROM projects WHERE owner_id = ?");
        $stmt->execute([$ownerId]);
        $summary = $stmt->fetch();

        $view = new View(__DIR__ . '/../views/owner/dashboard.php');
        $view->data(['projects' => $projects, 'summary' => $summary]);
        $view->layout('layouts/app');
    }

    // Project detail - timeline and budget view
    public static function projectDetail() {
        self::checkOwner();
        $pdo = getPDO();
        $projectId = $_GET['id'] ?? null;
        $ownerId = $_SESSION['user']['user_id'] ?? $_SESSION['user']['id'];

        $stmt = $pdo->prepare("SELECT p.*, pm.full_name as pm_name FROM projects p 
                       LEFT JOIN users pm ON p.project_manager_id = pm.user_id 
                       WHERE p.project_id = ? AND p.owner_id = ?");
        $stmt->execute([$projectId, $ownerId]);
        $project = $stmt->fetch();

        if (!$project) {
            header('Location: index.php?page=owner_dashboard');
            exit;
        }

        // Get phases
        $stmt = $pdo->prepare("SELECT * FROM project_phases WHERE project_id = ? ORDER BY sequence_order ASC");
        $stmt->execute([$projectId]);
        $phases = $stmt->fetchAll();

        // Get budget breakdown
        $stmt = $pdo->prepare("SELECT category, SUM(allocated_amount) as allocated, SUM(spent_amount) as spent 
                               FROM budget_allocations WHERE project_id = ? GROUP BY category");
        $stmt->execute([$projectId]);
        $budgetBreakdown = $stmt->fetchAll();

        // Get progress reports
        $stmt = $pdo->prepare("SELECT pr.*, CONCAT(u.first_name, ' ', u.last_name) as reporter_name FROM progress_reports pr 
                       JOIN users u ON pr.reported_by = u.id 
                       WHERE pr.project_id = ? ORDER BY pr.report_date DESC");
        $stmt->execute([$projectId]);
        $progressReports = $stmt->fetchAll();

        // Get documents
        $stmt = $pdo->prepare("SELECT * FROM documents WHERE project_id = ? ORDER BY uploaded_at DESC");
        $stmt->execute([$projectId]);
        $documents = $stmt->fetchAll();

        $view = new View(__DIR__ . '/../views/owner/project_detail.php');
        $view->data([
            'project' => $project,
            'phases' => $phases,
            'budget_breakdown' => $budgetBreakdown,
            'progress_reports' => $progressReports,
            'documents' => $documents,
        ]);
        $view->layout('layouts/app');
    }

    // View budget breakdown
    public static function budget() {
        self::checkOwner();
        $pdo = getPDO();
        $projectId = $_GET['id'] ?? null;
        $ownerId = $_SESSION['user']['user_id'] ?? $_SESSION['user']['id'];

        $stmt = $pdo->prepare("SELECT p.* FROM projects p WHERE p.project_id = ? AND p.owner_id = ?");
        $stmt->execute([$projectId, $ownerId]);
        $project = $stmt->fetch();

        // Get detailed budget
        $stmt = $pdo->prepare("SELECT * FROM budget_allocations WHERE project_id = ? ORDER BY category ASC");
        $stmt->execute([$projectId]);
        $allocations = $stmt->fetchAll();

        // Get expenses
        $stmt = $pdo->prepare("SELECT e.*, ba.category FROM expenses e 
                               LEFT JOIN budget_allocations ba ON e.allocation_id = ba.allocation_id 
                               WHERE e.project_id = ? ORDER BY e.transaction_date DESC");
        $stmt->execute([$projectId]);
        $expenses = $stmt->fetchAll();

        $view = new View(__DIR__ . '/../views/owner/budget.php');
        $view->data([
            'project' => $project,
            'allocations' => $allocations,
            'expenses' => $expenses,
        ]);
        $view->layout('layouts/app');
    }

    // View progress
    public static function progress() {
        self::checkOwner();
        $pdo = getPDO();
        $projectId = $_GET['id'] ?? null;
        $ownerId = $_SESSION['user']['user_id'] ?? $_SESSION['user']['id'];

        $stmt = $pdo->prepare("SELECT p.* FROM projects p WHERE p.project_id = ? AND p.owner_id = ?");
        $stmt->execute([$projectId, $ownerId]);
        $project = $stmt->fetch();

        // Get phases with completion
        $stmt = $pdo->prepare("SELECT * FROM project_phases WHERE project_id = ? ORDER BY sequence_order ASC");
        $stmt->execute([$projectId]);
        $phases = $stmt->fetchAll();

        // Get recent progress reports
        $stmt = $pdo->prepare("SELECT pr.*, u.full_name as reporter_name FROM progress_reports pr 
                       JOIN users u ON pr.reported_by = u.user_id 
                       WHERE pr.project_id = ? ORDER BY pr.report_date DESC LIMIT 20");
        $stmt->execute([$projectId]);
        $reports = $stmt->fetchAll();

        $view = new View(__DIR__ . '/../views/owner/progress.php');
        $view->data([
            'project' => $project,
            'phases' => $phases,
            'progressReports' => $reports,
        ]);
        $view->layout('layouts/app');
    }

    // Document repository
    public static function documents() {
        self::checkOwner();
        $pdo = getPDO();
        $projectId = $_GET['id'] ?? null;
        $ownerId = $_SESSION['user']['user_id'] ?? $_SESSION['user']['id'];

        $stmt = $pdo->prepare("SELECT p.* FROM projects p WHERE p.project_id = ? AND p.owner_id = ?");
        $stmt->execute([$projectId, $ownerId]);
        $project = $stmt->fetch();

        $stmt = $pdo->prepare("SELECT * FROM documents WHERE project_id = ? ORDER BY uploaded_at DESC");
        $stmt->execute([$projectId]);
        $documents = $stmt->fetchAll();

        $view = new View(__DIR__ . '/../views/owner/documents.php');
        $view->data(['project' => $project, 'documents' => $documents]);
        $view->layout('layouts/app');
    }

    // Get notifications
    public static function notifications() {
        self::checkOwner();
        $pdo = getPDO();
        $ownerId = $_SESSION['user']['user_id'] ?? $_SESSION['user']['id'];

        $stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$ownerId]);
        $notifications = $stmt->fetchAll();

        $view = new View(__DIR__ . '/../views/owner/notifications.php');
        $view->data(['notifications' => $notifications]);
        $view->layout('layouts/app');
    }

    // Update project proposal status
    public static function updateProjectStatus() {
        self::checkOwner();
        $pdo = getPDO();
        $projectId = $_POST['project_id'] ?? null;
        $status = $_POST['status'] ?? null;
        $ownerId = $_SESSION['user']['user_id'] ?? $_SESSION['user']['id'];

        if (!$projectId || !$status) {
            header('Location: index.php?page=owner_dashboard');
            exit;
        }

        // Verify project belongs to owner and status is valid
        $stmt = $pdo->prepare("SELECT project_id FROM projects WHERE project_id = ? AND owner_id = ?");
        $stmt->execute([$projectId, $ownerId]);
        $project = $stmt->fetch();

        if (!$project) {
            header('Location: index.php?page=owner_dashboard');
            exit;
        }

        // Only allow approved and disapproved statuses
        $allowed_statuses = ['approved', 'disapproved'];
        if (!in_array($status, $allowed_statuses)) {
            header('Location: index.php?page=owner_dashboard');
            exit;
        }

        // Update project status
        $projectModel = new Project($pdo);
        $projectModel->updateStatus($projectId, $status);

        header('Location: index.php?page=owner_dashboard');
        exit;
    }
}
