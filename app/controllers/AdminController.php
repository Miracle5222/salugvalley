<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Project.php';

class AdminController {
    private static function checkAdmin() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: index.php?page=login&role=admin');
            exit;
        }
    }

    // Dashboard with KPIs
    public static function dashboard() {
        self::checkAdmin();
        $pdo = getPDO();
        
        // Get project statistics
        $stats = [
            'total' => $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn() ?? 0,
            'proposed' => $pdo->query("SELECT COUNT(*) FROM projects WHERE status = 'proposed'")->fetchColumn() ?? 0,
            'approved' => $pdo->query("SELECT COUNT(*) FROM projects WHERE status = 'approved'")->fetchColumn() ?? 0,
            'ongoing' => $pdo->query("SELECT COUNT(*) FROM projects WHERE status = 'ongoing'")->fetchColumn() ?? 0,
            'completed' => $pdo->query("SELECT COUNT(*) FROM projects WHERE status = 'completed'")->fetchColumn() ?? 0,
            'total_budget' => $pdo->query("SELECT SUM(budget) FROM projects")->fetchColumn() ?? 0,
            'total_spent' => $pdo->query("SELECT SUM(actual_cost) FROM projects")->fetchColumn() ?? 0,
        ];

        // Get recent projects
        $stmt = $pdo->prepare("SELECT p.*, u.first_name as owner_first, u.last_name as owner_last, pm.first_name as pm_first, pm.last_name as pm_last 
                       FROM projects p 
                       LEFT JOIN users u ON p.owner_id = u.id 
                       LEFT JOIN users pm ON p.project_manager_id = pm.id 
                       ORDER BY p.created_at DESC LIMIT 10");
        $stmt->execute();
        $recentProjects = $stmt->fetchAll();

        // Overdue projects
        $stmt = $pdo->prepare("SELECT * FROM projects WHERE status IN ('proposed', 'approved', 'ongoing') AND deadline < CURDATE()");
        $stmt->execute();
        $overdueProjects = $stmt->fetchAll();

        $view = new View('admin/dashboard');
        $view->data(['stats' => $stats, 'recent_projects' => $recentProjects, 'overdue_projects' => $overdueProjects]);
        $view->layout('layouts/app');
    }

    // User management - list all users
    public static function users() {
        self::checkAdmin();
        $pdo = getPDO();
        $stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
        $users = $stmt->fetchAll();

        $view = new View('admin/users');
        $view->data(['users' => $users]);
        $view->layout('layouts/app');
    }

    // Create user
    public static function userCreate() {
        self::checkAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $pdo = getPDO();
            $stmt = $pdo->prepare("INSERT INTO users (password, role, first_name, middle_name, last_name, email, phoneNumber, created_at) 
                                  VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
            $stmt->execute([
                password_hash($_POST['password'], PASSWORD_DEFAULT),
                $_POST['role'],
                $_POST['first_name'] ?? null,
                $_POST['middle_name'] ?? null,
                $_POST['last_name'] ?? null,
                $_POST['email'] ?? null,
                $_POST['phone'] ?? null,
            ]);
            header('Location: index.php?page=admin_users');
            exit;
        }
        $view = new View(__DIR__ . '/../views/admin/user_form.php');
        $view->layout('layouts/app');
    }

    // Edit user
    public static function userEdit() {
        self::checkAdmin();
        $pdo = getPDO();
        $userId = $_GET['id'] ?? null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $params = [];
            $sql = "UPDATE users SET email = ?, role = ?, first_name = ?, middle_name = ?, last_name = ?, phoneNumber = ?, status = ?";

            $params[] = $_POST['email'] ?? null;
            $params[] = $_POST['role'] ?? null;
            $params[] = $_POST['first_name'] ?? null;
            $params[] = $_POST['middle_name'] ?? null;
            $params[] = $_POST['last_name'] ?? null;
            $params[] = $_POST['phone'] ?? null;
            $params[] = $_POST['status'] ?? null;

            if (!empty($_POST['password'])) {
                $sql .= ", password = ?";
                $params[] = password_hash($_POST['password'], PASSWORD_DEFAULT);
            }

            $sql .= " WHERE id = ?";
            $params[] = $userId;

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);

            header('Location: index.php?page=users-view');
            exit;
        }

        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        $view = new View(__DIR__ . '/../views/admin/user_form.php');
        $view->data(['user' => $user]);
        $view->layout('layouts/app');
    }

    // View users (for sidebar users-view link)
    public static function viewUsers() {
        self::checkAdmin();
        $users = User::getAll();
        include __DIR__ . '/../views/users/view.php';
    }

    // Add user form and processing (for sidebar users-add link)
    public static function addUser() {
        self::checkAdmin();
        $errors = [];
        $form_data = [];
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';
            $role = $_POST['role'] ?? 'contractor';
            $firstName = trim($_POST['first_name'] ?? '');
            $middleName = trim($_POST['middle_name'] ?? '');
            $lastName = trim($_POST['last_name'] ?? '');
            $phone = $_POST['phone'] ?? null;
            $form_data = $_POST;

            // Build full name
            $fullNameParts = array_filter([$firstName, $middleName, $lastName]);
            $fullName = implode(' ', $fullNameParts);

            // Validation
            if (empty($email)) $errors[] = 'Email is required';
            if (empty($password)) $errors[] = 'Password is required';
            if ($password !== $confirmPassword) $errors[] = 'Passwords do not match';
            if (empty($firstName) || empty($lastName)) $errors[] = 'First and Last name are required';
            if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters';

            if (empty($errors)) {
                try {
                    User::create($email, $password, $role, $fullName, $phone);
                    header('Location: index.php?page=users-view');
                    exit;
                } catch (Exception $e) {
                    $errors[] = 'Error creating user: ' . $e->getMessage();
                }
            }
        }
        
        include __DIR__ . '/../views/users/add.php';
    }

    // Project registration & approval
    public static function projects() {
        self::checkAdmin();
        $pdo = getPDO();
        $status = $_GET['filter'] ?? null;
        
        $sql = "SELECT p.*, u.full_name as owner_name, pm.full_name as pm_name 
                FROM projects p 
                LEFT JOIN users u ON p.owner_id = u.user_id 
                LEFT JOIN users pm ON p.project_manager_id = pm.user_id";
        
        if ($status) {
            $sql .= " WHERE p.status = '" . $pdo->quote($status) . "'";
        }
        $sql .= " ORDER BY p.created_at DESC";
        
        $projects = $pdo->query($sql)->fetchAll();

        $view = new View(__DIR__ . '/../views/admin/projects.php');
        $view->data(['projects' => $projects, 'filter' => $status]);
        $view->layout('layouts/app');
    }

    // Create new project
    public static function projectCreate() {
        self::checkAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $pdo = getPDO();
            $stmt = $pdo->prepare("INSERT INTO projects (project_code, project_name, description, location, address, budget, status, owner_id, project_manager_id, created_by) 
                                  VALUES (?, ?, ?, ?, ?, ?, 'proposed', ?, ?, ?)");
            $stmt->execute([
                $_POST['project_code'],
                $_POST['project_name'],
                $_POST['description'],
                $_POST['location'],
                $_POST['address'],
                $_POST['budget'],
                $_POST['owner_id'],
                $_POST['project_manager_id'],
                $_SESSION['user']['id'] ?? $_SESSION['user']['user_id'],
            ]);
            header('Location: index.php?page=admin_projects');
            exit;
        }

        // Get list of owners and PMs
        $pdo = getPDO();
        $owners = $pdo->query("SELECT * FROM users WHERE role IN ('owner', 'project_manager')")->fetchAll();
        $pms = $pdo->query("SELECT * FROM users WHERE role = 'project_manager'")->fetchAll();

        $view = new View(__DIR__ . '/../views/admin/project_form.php');
        $view->data(['owners' => $owners, 'pms' => $pms]);
        $view->layout('layouts/app');
    }

    // Approve/Reject project
    public static function projectApprove() {
        self::checkAdmin();
        $projectId = $_GET['id'] ?? null;
        $action = $_GET['action'] ?? null; // 'approve' or 'reject'
        
        if (!$projectId || !$action) {
            header('Location: index.php?page=admin_projects');
            exit;
        }

        $pdo = getPDO();
        $newStatus = ($action === 'approve') ? 'approved' : 'rejected';
        
        $stmt = $pdo->prepare("UPDATE projects SET status = ?, approval_date = NOW() WHERE project_id = ?");
        $stmt->execute([$newStatus, $projectId]);

        header('Location: index.php?page=admin_projects');
        exit;
    }

    // Generate financial report
    public static function reportFinancial() {
        self::checkAdmin();
        $pdo = getPDO();

        $stmt = $pdo->prepare("SELECT p.project_id, p.project_name, p.budget, SUM(ba.allocated_amount) as allocated, 
                               SUM(ba.spent_amount) as spent FROM projects p 
                               LEFT JOIN budget_allocations ba ON p.project_id = ba.project_id 
                               GROUP BY p.project_id ORDER BY p.created_at DESC");
        $stmt->execute();
        $report = $stmt->fetchAll();

        $view = new View(__DIR__ . '/../views/admin/report_financial.php');
        $view->data(['report' => $report]);
        $view->layout('layouts/app');
    }

    // Generate progress report
    public static function reportProgress() {
        self::checkAdmin();
        $pdo = getPDO();

        $stmt = $pdo->prepare("SELECT pr.*, p.project_name, u.full_name as reporter_name FROM progress_reports pr 
                               JOIN projects p ON pr.project_id = p.project_id 
                               JOIN users u ON pr.reported_by = u.user_id 
                               ORDER BY pr.report_date DESC LIMIT 50");
        $stmt->execute();
        $reports = $stmt->fetchAll();

        $view = new View(__DIR__ . '/../views/admin/report_progress.php');
        $view->data(['reports' => $reports]);
        $view->layout('layouts/app');
    }
}
