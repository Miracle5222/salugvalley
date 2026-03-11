<?php
// Simple front controller for the MVC starter
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app/View.php';
require_once __DIR__ . '/../app/models/User.php';
require_once __DIR__ . '/../app/models/Project.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/DashboardController.php';
require_once __DIR__ . '/../app/controllers/ProjectController.php';
require_once __DIR__ . '/../app/controllers/AdminController.php';
require_once __DIR__ . '/../app/controllers/ProjectManagerController.php';
require_once __DIR__ . '/../app/controllers/OwnerController.php';
require_once __DIR__ . '/../app/controllers/OwnerManagementController.php';
require_once __DIR__ . '/../app/controllers/ProjectManagementController.php';
require_once __DIR__ . '/../app/controllers/ProposalController.php';
require_once __DIR__ . '/../app/controllers/ProfileController.php';
require_once __DIR__ . '/../app/controllers/ReportsController.php';
require_once __DIR__ . '/../app/controllers/ProgressReportController.php';

// Initialize PDO connection
$pdo = getPDO();

$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'home':
        include __DIR__ . '/../app/views/home.php';
        break;
    case 'login':
        AuthController::login();
        break;
    case 'logout':
        AuthController::logout();
        break;
    case 'dashboard':
        DashboardController::index();
        break;

    // PROFILE ROUTES
    case 'profile':
        $pc = new ProfileController($pdo);
        $pc->view();
        break;
    case 'profile_update':
        $pc = new ProfileController($pdo);
        $pc->update();
        break;
    
    // REPORTS ROUTES
    case 'reports':
        $rc = new ReportsController($pdo);
        $rc->index();
        break;
    
    // ADMIN ROUTES
    case 'admin_dashboard':
        AdminController::dashboard();
        break;
    case 'admin_users':
        AdminController::users();
        break;
    case 'admin_user_create':
        AdminController::userCreate();
        break;
    case 'admin_user_edit':
        AdminController::userEdit();
        break;
    case 'users-view':
        AdminController::viewUsers();
        break;
    case 'users-add':
        AdminController::addUser();
        break;
    case 'users-delete':
        $userId = $_GET['id'] ?? null;
        if ($userId) {
            User::delete($userId);
        }
        header('Location: index.php?page=users-view');
        exit;
        break;
    case 'admin_projects':
        AdminController::projects();
        break;
    case 'admin_project_create':
        AdminController::projectCreate();
        break;
    case 'admin_project_approve':
        AdminController::projectApprove();
        break;
    case 'admin_report_financial':
        AdminController::reportFinancial();
        break;
    case 'admin_report_progress':
        AdminController::reportProgress();
        break;

    // PROJECT MANAGEMENT ROUTES
    case 'phases':
        $pm = new ProjectManagementController($pdo);
        $pm->viewPhases();
        break;
    case 'phase_create':
        $pm = new ProjectManagementController($pdo);
        $pm->createPhaseForm();
        break;
    case 'phase_create_submit':
        $pm = new ProjectManagementController($pdo);
        $pm->createPhase();
        break;
    case 'phase_edit':
        $pm = new ProjectManagementController($pdo);
        $pm->editPhaseForm();
        break;
    case 'phase_edit_submit':
        $pm = new ProjectManagementController($pdo);
        $pm->editPhase();
        break;
    case 'phase_delete':
        $pm = new ProjectManagementController($pdo);
        $pm->deletePhase();
        break;

    case 'budget':
        $pm = new ProjectManagementController($pdo);
        $pm->viewBudget();
        break;
    case 'budget_create':
        $pm = new ProjectManagementController($pdo);
        $pm->createBudgetForm();
        break;
    case 'budget_create_submit':
        $pm = new ProjectManagementController($pdo);
        $pm->createBudget();
        break;
    case 'budget_edit':
        $pm = new ProjectManagementController($pdo);
        $pm->editBudgetForm();
        break;
    case 'budget_edit_submit':
        $pm = new ProjectManagementController($pdo);
        $pm->editBudget();
        break;
    case 'budget_delete':
        $pm = new ProjectManagementController($pdo);
        $pm->deleteBudget();
        break;

    case 'expenses':
        $pm = new ProjectManagementController($pdo);
        $pm->viewExpenses();
        break;
    case 'expense_create':
        $pm = new ProjectManagementController($pdo);
        $pm->createExpenseForm();
        break;
    case 'expense_create_submit':
        $pm = new ProjectManagementController($pdo);
        $pm->createExpense();
        break;
    case 'expense_edit':
        $pm = new ProjectManagementController($pdo);
        $pm->editExpenseForm();
        break;
    case 'expense_edit_submit':
        $pm = new ProjectManagementController($pdo);
        $pm->editExpense();
        break;
    case 'expense_delete':
        $pm = new ProjectManagementController($pdo);
        $pm->deleteExpense();
        break;

    case 'progress':
        $prc = new ProgressReportController($pdo);
        $prc->viewReports();
        break;
    case 'report_create':
        $prc = new ProgressReportController($pdo);
        $prc->createReportForm();
        break;
    case 'report_create_submit':
        $prc = new ProgressReportController($pdo);
        $prc->storeReport();
        break;
    case 'report_edit':
        $prc = new ProgressReportController($pdo);
        $prc->editReportForm();
        break;
    case 'report_edit_submit':
        $prc = new ProgressReportController($pdo);
        $prc->updateReport();
        break;
    case 'report_delete':
        $prc = new ProgressReportController($pdo);
        $prc->deleteReport();
        break;

    case 'tasks':
        $pm = new ProjectManagementController($pdo);
        $pm->viewTasks();
        break;
    case 'task_create':
        $pm = new ProjectManagementController($pdo);
        $pm->createTaskForm();
        break;
    case 'task_create_submit':
        $pm = new ProjectManagementController($pdo);
        $pm->createTask();
        break;
    case 'task_edit':
        $pm = new ProjectManagementController($pdo);
        $pm->editTaskForm();
        break;
    case 'task_edit_submit':
        $pm = new ProjectManagementController($pdo);
        $pm->editTask();
        break;
    case 'task_delete':
        $pm = new ProjectManagementController($pdo);
        $pm->deleteTask();
        break;

    // PROJECT MANAGER ROUTES
    case 'pm_dashboard':
        ProjectManagerController::dashboard();
        break;
    case 'pm_project_detail':
        ProjectManagerController::projectDetail();
        break;
    case 'pm_project_status':
        ProjectManagerController::projectStatus();
        break;
    case 'pm_task_create':
        ProjectManagerController::taskCreate();
        break;
    case 'pm_report_submit':
        ProjectManagerController::reportSubmit();
        break;
    case 'pm_document_upload':
        ProjectManagerController::documentUpload();
        break;
    case 'pm_notifications':
        ProjectManagerController::notifications();
        break;

    // OWNER MANAGEMENT ROUTES
    case 'owners-list':
        $om = new OwnerManagementController($pdo);
        $om->listOwners();
        break;
    case 'owners-add':
        $om = new OwnerManagementController($pdo);
        $om->addOwnerForm();
        break;
    case 'owners-add-submit':
        $om = new OwnerManagementController($pdo);
        $om->addOwner();
        break;
    case 'owners-edit':
        $om = new OwnerManagementController($pdo);
        $om->editOwnerForm();
        break;
    case 'owners-update':
        $om = new OwnerManagementController($pdo);
        $om->updateOwner();
        break;
    case 'owners-delete':
        $om = new OwnerManagementController($pdo);
        $om->deleteOwner();
        break;

    // PROPOSAL ROUTES
    case 'proposals':
        $pc = new ProposalController($pdo);
        $pc->index();
        break;
    case 'proposals-list':
        $pc = new ProposalController($pdo);
        $pc->listByProject();
        break;
    case 'proposal-create':
        $pc = new ProposalController($pdo);
        $pc->createForm();
        break;
    case 'proposal-create-submit':
        $pc = new ProposalController($pdo);
        $pc->create();
        break;
    case 'proposal-view':
        $pc = new ProposalController($pdo);
        $pc->view();
        break;
    case 'proposal-update-status':
        $pc = new ProposalController($pdo);
        $pc->updateStatus();
        break;
    case 'proposal-delete':
        $pc = new ProposalController($pdo);
        $pc->delete();
        break;

    // OWNER ROUTES
    case 'owner_dashboard':
        OwnerController::dashboard();
        break;
    case 'owner_project_detail':
        OwnerController::projectDetail();
        break;
    case 'owner_budget':
        OwnerController::budget();
        break;
    case 'owner_progress':
        OwnerController::progress();
        break;
    case 'owner_documents':
        OwnerController::documents();
        break;
    case 'owner_notifications':
        OwnerController::notifications();
        break;
    case 'owner_update_status':
        OwnerController::updateProjectStatus();
        break;

    // LEGACY ROUTES
    case 'projects':
        (new ProjectController())->index();
        break;
    case 'project_create':
        (new ProjectController())->create();
        break;
    case 'project_edit':
        (new ProjectController())->edit();
        break;
    case 'project_view':
        (new ProjectController())->view();
        break;
    case 'project_update_status':
        (new ProjectController())->updateStatus();
        break;
    case 'project_delete':
        (new ProjectController())->delete();
        break;
    case 'install':
        include __DIR__ . '/../install.php';
        break;
    case 'create_db':
        include __DIR__ . '/../create_database.php';
        break;
    case 'create_schema':
        include __DIR__ . '/create_schema.php';
        break;
    default:
        // Check if user is logged in for protected pages
        $publicPages = ['home', 'login', 'logout', 'install', 'create_db', 'create_schema'];
        if (!isset($_SESSION['user']) && !in_array($page, $publicPages)) {
            header('Location: index.php?page=home');
            exit;
        }
        http_response_code(404);
        echo 'Not found';
}

