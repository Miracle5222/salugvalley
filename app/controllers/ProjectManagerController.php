<?php
require_once __DIR__ . '/../models/Project.php';
require_once __DIR__ . '/../models/Task.php';

class ProjectManagerController {
    private static function checkPM() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'project_manager') {
            header('Location: index.php?page=login&role=pm');
            exit;
        }
    }

    // PM Dashboard
    public static function dashboard() {
        self::checkPM();
        $pdo = getPDO();
        $pmId = $_SESSION['user']['user_id'] ?? $_SESSION['user']['id'];

        // Get assigned projects
        $stmt = $pdo->prepare("SELECT p.* FROM projects p 
                       WHERE p.project_manager_id = ? ORDER BY p.created_at DESC");
        $stmt->execute([$pmId]);
        $projects = $stmt->fetchAll();

        // Budget vs Actual overview
        $stmt = $pdo->prepare("SELECT p.project_id, p.project_name, p.budget, COALESCE(SUM(ba.allocated_amount), 0) as allocated, 
                               COALESCE(SUM(e.amount), 0) as spent FROM projects p 
                               LEFT JOIN budget_allocations ba ON p.project_id = ba.project_id 
                               LEFT JOIN expenses e ON p.project_id = e.project_id 
                               WHERE p.project_manager_id = ? GROUP BY p.project_id");
        $stmt->execute([$pmId]);
        $budgetOverview = $stmt->fetchAll();

        // Upcoming deadlines
        $stmt = $pdo->prepare("SELECT * FROM projects WHERE project_manager_id = ? AND deadline > NOW() 
                               AND deadline <= DATE_ADD(NOW(), INTERVAL 30 DAY) ORDER BY deadline ASC");
        $stmt->execute([$pmId]);
        $upcomingDeadlines = $stmt->fetchAll();

        $view = new View(__DIR__ . '/../views/pm/dashboard.php');
        $view->data([
            'projects' => $projects,
            'budget_overview' => $budgetOverview,
            'upcoming_deadlines' => $upcomingDeadlines,
        ]);
        $view->layout('layouts/app');
    }

    // Update project status
    public static function projectStatus() {
        self::checkPM();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $pdo = getPDO();
            $projectId = $_POST['project_id'] ?? null;
            $newStatus = $_POST['status'] ?? null;

            if ($projectId && $newStatus) {
                $stmt = $pdo->prepare("UPDATE projects SET status = ? WHERE project_id = ?");
                $stmt->execute([$newStatus, $projectId]);
            }
            header('Location: index.php?page=pm_project_detail&id=' . $projectId);
            exit;
        }
    }

    // Project detail view
    public static function projectDetail() {
        self::checkPM();
        $pdo = getPDO();
        $projectId = $_GET['id'] ?? null;

        // Get project
        $stmt = $pdo->prepare("SELECT p.*, pm.full_name as pm_name FROM projects p 
                       LEFT JOIN users pm ON p.project_manager_id = pm.user_id 
                       WHERE p.project_id = ?");
        $stmt->execute([$projectId]);
        $project = $stmt->fetch();

        // Get phases
        $stmt = $pdo->prepare("SELECT * FROM project_phases WHERE project_id = ? ORDER BY sequence_order ASC");
        $stmt->execute([$projectId]);
        $phases = $stmt->fetchAll();

        // Get budget allocations
        $stmt = $pdo->prepare("SELECT * FROM budget_allocations WHERE project_id = ?");
        $stmt->execute([$projectId]);
        $budgets = $stmt->fetchAll();

        // Get tasks
        $stmt = $pdo->prepare("SELECT * FROM tasks WHERE project_id = ? ORDER BY due_date ASC");
        $stmt->execute([$projectId]);
        $tasks = $stmt->fetchAll();

        $view = new View(__DIR__ . '/../views/pm/project_detail.php');
        $view->data([
            'project' => $project,
            'phases' => $phases,
            'budgets' => $budgets,
            'tasks' => $tasks,
        ]);
        $view->layout('layouts/app');
    }

    // Create task/milestone
    public static function taskCreate() {
        self::checkPM();
        $projectId = $_GET['project_id'] ?? null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $pdo = getPDO();
            $stmt = $pdo->prepare("INSERT INTO tasks (project_id, phase_id, task_name, description, assigned_to, priority, status, start_date, due_date, estimated_hours) 
                                  VALUES (?, ?, ?, ?, ?, ?, 'todo', ?, ?, ?)");
            $stmt->execute([
                $projectId,
                $_POST['phase_id'] ?? null,
                $_POST['task_name'],
                $_POST['description'],
                $_POST['assigned_to'] ?? null,
                $_POST['priority'],
                $_POST['start_date'],
                $_POST['due_date'],
                $_POST['estimated_hours'],
            ]);
            header('Location: index.php?page=pm_project_detail&id=' . $projectId);
            exit;
        }

        $pdo = getPDO();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE role IN ('contractor', 'project_manager')");
        $stmt->execute();
        $contractors = $stmt->fetchAll();

        $view = new View(__DIR__ . '/../views/pm/task_form.php');
        $view->data(['project_id' => $projectId, 'contractors' => $contractors]);
        $view->layout('layouts/app');
    }

    // Submit progress report
    public static function reportSubmit() {
        self::checkPM();
        $projectId = $_GET['project_id'] ?? null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $pdo = getPDO();
            $pmId = $_SESSION['user']['user_id'] ?? $_SESSION['user']['id'];

            $stmt = $pdo->prepare("INSERT INTO progress_reports (project_id, phase_id, reported_by, report_date, overall_progress, work_completed, issues_encountered, next_steps, labor_hours) 
                                  VALUES (?, ?, ?, NOW(), ?, ?, ?, ?, ?)");
            $stmt->execute([
                $projectId,
                $_POST['phase_id'] ?? null,
                $pmId,
                $_POST['overall_progress'],
                $_POST['work_completed'],
                $_POST['issues_encountered'],
                $_POST['next_steps'],
                $_POST['labor_hours'] ?? null,
            ]);
            header('Location: index.php?page=pm_project_detail&id=' . $projectId);
            exit;
        }

        $view = new View(__DIR__ . '/../views/pm/report_form.php');
        $view->data(['project_id' => $projectId]);
        $view->layout('layouts/app');
    }

    // Upload document
    public static function documentUpload() {
        self::checkPM();
        $projectId = $_GET['project_id'] ?? null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['document'])) {
            $pdo = getPDO();
            $file = $_FILES['document'];
            $pmId = $_SESSION['user']['user_id'] ?? $_SESSION['user']['id'];

            // Save file
            $uploadDir = __DIR__ . '/../../public/uploads/documents/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            
            $fileName = uniqid() . '_' . basename($file['name']);
            move_uploaded_file($file['tmp_name'], $uploadDir . $fileName);

            $stmt = $pdo->prepare("INSERT INTO documents (project_id, document_type, document_name, file_path, file_size, uploaded_by) 
                                  VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $projectId,
                $_POST['document_type'],
                $file['name'],
                '/salugvalley/public/uploads/documents/' . $fileName,
                $file['size'],
                $pmId,
            ]);
            header('Location: index.php?page=pm_project_detail&id=' . $projectId);
            exit;
        }

        $view = new View(__DIR__ . '/../views/pm/document_form.php');
        $view->data(['project_id' => $projectId]);
        $view->layout('layouts/app');
    }

    // Get notifications
    public static function notifications() {
        self::checkPM();
        $pdo = getPDO();
        $pmId = $_SESSION['user']['user_id'] ?? $_SESSION['user']['id'];

        $stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$pmId]);
        $notifications = $stmt->fetchAll();

        $view = new View(__DIR__ . '/../views/pm/notifications.php');
        $view->data(['notifications' => $notifications]);
        $view->layout('layouts/app');
    }
}
