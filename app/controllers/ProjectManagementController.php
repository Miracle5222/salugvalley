<?php

class ProjectManagementController {
    private $db;
    private $projectModel;
    private $phaseModel;
    private $budgetModel;
    private $expenseModel;
    private $progressModel;
    private $taskModel;

    public function __construct($database) {
        $this->db = $database;
        
        // Load models
        require_once __DIR__ . '/../models/Project.php';
        require_once __DIR__ . '/../models/ProjectPhase.php';
        require_once __DIR__ . '/../models/BudgetAllocation.php';
        require_once __DIR__ . '/../models/Expense.php';
        require_once __DIR__ . '/../models/ProgressReport.php';
        require_once __DIR__ . '/../models/Task.php';
        
        $this->projectModel = new Project($database);
        $this->phaseModel = new ProjectPhase($database);
        $this->budgetModel = new BudgetAllocation($database);
        $this->expenseModel = new Expense($database);
        $this->progressModel = new ProgressReport($database);
        $this->taskModel = new Task($database);
    }

    // PROJECT PHASES
    public function viewPhases() {
        $projectId = $_GET['id'] ?? null;
        if (!$projectId) {
            header('Location: index.php?page=projects');
            exit;
        }
        
        $project = $this->projectModel->findById($projectId);
        $phases = $this->phaseModel->findByProjectId($projectId);
        
        require_once __DIR__ . '/../views/phases/index.php';
    }

    public function createPhaseForm() {
        $projectId = $_GET['id'] ?? null;
        if (!$projectId) {
            header('Location: index.php?page=projects');
            exit;
        }
        
        $project = $this->projectModel->findById($projectId);
        require_once __DIR__ . '/../views/phases/form.php';
    }

    public function createPhase() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=projects');
            exit;
        }

        $projectId = $_POST['project_id'] ?? null;
        $phaseName = $_POST['phase_name'] ?? '';
        $phaseDescription = $_POST['phase_description'] ?? '';
        $sequenceOrder = $_POST['sequence_order'] ?? 1;
        $startDate = $_POST['start_date'] ?? null;
        $endDate = $_POST['end_date'] ?? null;
        $estimatedBudget = $_POST['estimated_budget'] ?? 0;

        $this->phaseModel->create($projectId, $phaseName, $phaseDescription, $sequenceOrder, $startDate, $endDate, $estimatedBudget);
        header("Location: index.php?page=phases&id=$projectId");
        exit;
    }

    public function editPhaseForm() {
        $phaseId = $_GET['id'] ?? null;
        if (!$phaseId) {
            header('Location: index.php?page=projects');
            exit;
        }
        
        $phase = $this->phaseModel->findById($phaseId);
        $project = $this->projectModel->findById($phase['project_id']);
        
        require_once __DIR__ . '/../views/phases/form.php';
    }

    public function editPhase() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=projects');
            exit;
        }

        $phaseId = $_POST['phase_id'] ?? null;
        $phase = $this->phaseModel->findById($phaseId);
        
        $phaseName = $_POST['phase_name'] ?? '';
        $phaseDescription = $_POST['phase_description'] ?? '';
        $startDate = $_POST['start_date'] ?? null;
        $endDate = $_POST['end_date'] ?? null;
        $status = $_POST['status'] ?? 'not_started';
        $completionPercentage = $_POST['completion_percentage'] ?? 0;
        $estimatedBudget = $_POST['estimated_budget'] ?? 0;
        $actualCost = $_POST['actual_cost'] ?? 0;

        $this->phaseModel->update($phaseId, $phaseName, $phaseDescription, $startDate, $endDate, $status, $completionPercentage, $estimatedBudget, $actualCost);
        header("Location: index.php?page=phases&id=" . $phase['project_id']);
        exit;
    }

    public function deletePhase() {
        $phaseId = $_GET['id'] ?? null;
        $phase = $this->phaseModel->findById($phaseId);
        $projectId = $phase['project_id'];
        
        $this->phaseModel->delete($phaseId);
        header("Location: index.php?page=phases&id=$projectId");
        exit;
    }

    // BUDGET ALLOCATIONS
    public function viewBudget() {
        $projectId = $_GET['id'] ?? null;
        if (!$projectId) {
            header('Location: index.php?page=projects');
            exit;
        }
        
        $project = $this->projectModel->findById($projectId);
        $allocations = $this->budgetModel->findByProjectId($projectId);
        $summary = $this->budgetModel->getProjectBudgetSummary($projectId);
        
        require_once __DIR__ . '/../views/budget/index.php';
    }

    public function createBudgetForm() {
        $projectId = $_GET['id'] ?? null;
        if (!$projectId) {
            header('Location: index.php?page=projects');
            exit;
        }
        
        $project = $this->projectModel->findById($projectId);
        require_once __DIR__ . '/../views/budget/form.php';
    }

    public function createBudget() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=projects');
            exit;
        }

        $projectId = $_POST['project_id'] ?? null;
        $category = $_POST['category'] ?? '';
        $subcategory = $_POST['subcategory'] ?? '';
        $description = $_POST['description'] ?? '';
        $allocatedAmount = $_POST['allocated_amount'] ?? 0;
        $vendorName = $_POST['vendor_name'] ?? '';
        $dateAllocated = $_POST['date_allocated'] ?? date('Y-m-d');
        $dueDate = $_POST['due_date'] ?? null;

        $this->budgetModel->create($projectId, $category, $subcategory, $description, $allocatedAmount, $vendorName, $dateAllocated, $dueDate);
        header("Location: index.php?page=budget&id=$projectId");
        exit;
    }

    public function editBudgetForm() {
        $allocationId = $_GET['id'] ?? null;
        if (!$allocationId) {
            header('Location: index.php?page=projects');
            exit;
        }
        
        $allocation = $this->budgetModel->findById($allocationId);
        $project = $this->projectModel->findById($allocation['project_id']);
        
        require_once __DIR__ . '/../views/budget/form.php';
    }

    public function editBudget() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=projects');
            exit;
        }

        $allocationId = $_POST['allocation_id'] ?? null;
        $allocation = $this->budgetModel->findById($allocationId);
        
        $category = $_POST['category'] ?? '';
        $subcategory = $_POST['subcategory'] ?? '';
        $description = $_POST['description'] ?? '';
        $allocatedAmount = $_POST['allocated_amount'] ?? 0;
        $spentAmount = $_POST['spent_amount'] ?? 0;
        $vendorName = $_POST['vendor_name'] ?? '';
        $invoiceNumber = $_POST['invoice_number'] ?? '';
        $paymentStatus = $_POST['payment_status'] ?? 'pending';
        $dueDate = $_POST['due_date'] ?? null;

        $this->budgetModel->update($allocationId, $category, $subcategory, $description, $allocatedAmount, $spentAmount, $vendorName, $invoiceNumber, $paymentStatus, $dueDate);
        header("Location: index.php?page=budget&id=" . $allocation['project_id']);
        exit;
    }

    public function deleteBudget() {
        $allocationId = $_GET['id'] ?? null;
        $allocation = $this->budgetModel->findById($allocationId);
        $projectId = $allocation['project_id'];
        
        $this->budgetModel->delete($allocationId);
        header("Location: index.php?page=budget&id=$projectId");
        exit;
    }

    // EXPENSES
    public function viewExpenses() {
        $projectId = $_GET['id'] ?? null;
        if (!$projectId) {
            header('Location: index.php?page=projects');
            exit;
        }
        
        $project = $this->projectModel->findById($projectId);
        $expenses = $this->expenseModel->findByProjectId($projectId);
        $summary = $this->expenseModel->getProjectExpenseSummary($projectId);
        
        require_once __DIR__ . '/../views/expenses/index.php';
    }

    public function createExpenseForm() {
        // Show all projects in dropdown
        $projects = $this->projectModel->all();
        $projectId = $_GET['id'] ?? null;
        require_once __DIR__ . '/../views/expenses/form.php';
    }

    public function createExpense() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=projects');
            exit;
        }

        $projectId = $_POST['project_id'] ?? null;
        $allocationId = $_POST['allocation_id'] ?? null;
        $category = $_POST['category'] ?? '';
        $description = $_POST['description'] ?? '';
        $amount = $_POST['amount'] ?? 0;
        $transactionDate = $_POST['transaction_date'] ?? date('Y-m-d');
        $approvedBy = $_SESSION['user']['id'] ?? null;

        // Handle receipt image upload
        $receiptImagePath = null;
        if (isset($_FILES['receipt_image']) && $_FILES['receipt_image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../uploads/receipts/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $filename = uniqid('receipt_') . '_' . basename($_FILES['receipt_image']['name']);
            $targetPath = $uploadDir . $filename;
            if (move_uploaded_file($_FILES['receipt_image']['tmp_name'], $targetPath)) {
                $receiptImagePath = 'uploads/receipts/' . $filename;
            }
        }

        $this->expenseModel->create($projectId, $allocationId, $category, $description, $amount, $transactionDate, $approvedBy, $receiptImagePath);
        header("Location: index.php?page=expenses&id=$projectId");
        exit;
    }

    public function editExpenseForm() {
        $expenseId = $_GET['id'] ?? null;
        if (!$expenseId) {
            header('Location: index.php?page=projects');
            exit;
        }
        $expense = $this->expenseModel->findById($expenseId);
        $projects = $this->projectModel->all();
        require_once __DIR__ . '/../views/expenses/form.php';
    }

    public function editExpense() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=projects');
            exit;
        }

        $expenseId = $_POST['expense_id'] ?? null;
        $expense = $this->expenseModel->findById($expenseId);

        $category = $_POST['category'] ?? '';
        $description = $_POST['description'] ?? '';
        $amount = $_POST['amount'] ?? 0;
        $transactionDate = $_POST['transaction_date'] ?? null;
        $status = $_POST['status'] ?? 'pending';

        // Handle receipt image upload
        $receiptImagePath = $expense['receipt_image'] ?? null;
        if (isset($_FILES['receipt_image']) && $_FILES['receipt_image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../uploads/receipts/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $filename = uniqid('receipt_') . '_' . basename($_FILES['receipt_image']['name']);
            $targetPath = $uploadDir . $filename;
            if (move_uploaded_file($_FILES['receipt_image']['tmp_name'], $targetPath)) {
                $receiptImagePath = 'uploads/receipts/' . $filename;
            }
        }

        $this->expenseModel->update($expenseId, $category, $description, $amount, $transactionDate, $status, null, $receiptImagePath);
        header("Location: index.php?page=expenses&id=" . $expense['project_id']);
        exit;
    }

    public function deleteExpense() {
        $expenseId = $_GET['id'] ?? null;
        $expense = $this->expenseModel->findById($expenseId);
        $projectId = $expense['project_id'];
        
        $this->expenseModel->delete($expenseId);
        header("Location: index.php?page=expenses&id=$projectId");
        exit;
    }

    // PROGRESS REPORTS
    public function viewReports() {
        $projectId = $_GET['id'] ?? null;
        if (!$projectId) {
            header('Location: index.php?page=projects');
            exit;
        }
        
        $project = $this->projectModel->findById($projectId);
        $reports = $this->progressModel->findByProjectId($projectId);
        
        require_once __DIR__ . '/../views/progress/index.php';
    }

    public function createReportForm() {
        $projects = $this->projectModel->all();
        $projectId = $_GET['id'] ?? null;
        require_once __DIR__ . '/../views/progress/form.php';
    }

    public function createReport() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=projects');
            exit;
        }

        $projectId = $_POST['project_id'] ?? null;
        $reportedBy = $_SESSION['user']['id'] ?? null;
        $reportDate = $_POST['report_date'] ?? date('Y-m-d');
        $overallProgress = $_POST['overall_progress'] ?? 0;
        $workCompleted = $_POST['work_completed'] ?? '';
        $issuesEncountered = $_POST['issues_encountered'] ?? '';
        $safetyNotes = $_POST['safety_notes'] ?? '';

        $this->progressModel->create($projectId, $reportedBy, $reportDate, $overallProgress, $workCompleted, $issuesEncountered, $safetyNotes);
        header("Location: index.php?page=progress&id=$projectId");
        exit;
    }

    public function editReportForm() {
        $reportId = $_GET['id'] ?? null;
        if (!$reportId) {
            header('Location: index.php?page=projects');
            exit;
        }
        
        $report = $this->progressModel->findById($reportId);
        $projects = $this->projectModel->all();
        
        require_once __DIR__ . '/../views/progress/form.php';
    }

    public function editReport() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=projects');
            exit;
        }

        $reportId = $_POST['report_id'] ?? null;
        $report = $this->progressModel->findById($reportId);
        
        $overallProgress = $_POST['overall_progress'] ?? 0;
        $workCompleted = $_POST['work_completed'] ?? '';
        $issuesEncountered = $_POST['issues_encountered'] ?? '';
        $safetyNotes = $_POST['safety_notes'] ?? '';

        $this->progressModel->update($reportId, $overallProgress, $workCompleted, $issuesEncountered, $safetyNotes);
        header("Location: index.php?page=progress&id=" . $report['project_id']);
        exit;
    }

    public function deleteReport() {
        $reportId = $_GET['id'] ?? null;
        $report = $this->progressModel->findById($reportId);
        $projectId = $report['project_id'];
        
        $this->progressModel->delete($reportId);
        header("Location: index.php?page=progress&id=$projectId");
        exit;
    }

    // TASKS
    public function viewTasks() {
        $projectId = $_GET['id'] ?? null;
        if (!$projectId) {
            header('Location: index.php?page=projects');
            exit;
        }
        
        $project = $this->projectModel->findById($projectId);
        $tasks = $this->taskModel->findByProjectId($projectId);
        
        require_once __DIR__ . '/../views/tasks/index.php';
    }

    public function createTaskForm() {
        $projectId = $_GET['id'] ?? null;
        if (!$projectId) {
            header('Location: index.php?page=projects');
            exit;
        }
        
        $project = $this->projectModel->findById($projectId);
        $phases = $this->phaseModel->findByProjectId($projectId);
        
        require_once __DIR__ . '/../views/tasks/form.php';
    }

    public function createTask() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=projects');
            exit;
        }

        $projectId = $_POST['project_id'] ?? null;
        $phaseId = $_POST['phase_id'] ?? null;
        $taskName = $_POST['task_name'] ?? '';
        $description = $_POST['description'] ?? '';
        $assignedTo = $_POST['assigned_to'] ?? null;
        $priority = $_POST['priority'] ?? 'medium';
        $startDate = $_POST['start_date'] ?? null;
        $dueDate = $_POST['due_date'] ?? null;
        $estimatedHours = $_POST['estimated_hours'] ?? 0;

        $this->taskModel->create($projectId, $phaseId, $taskName, $description, $assignedTo, $priority, $startDate, $dueDate, $estimatedHours);
        header("Location: index.php?page=tasks&id=$projectId");
        exit;
    }

    public function editTaskForm() {
        $taskId = $_GET['id'] ?? null;
        if (!$taskId) {
            header('Location: index.php?page=projects');
            exit;
        }
        
        $task = $this->taskModel->findById($taskId);
        $project = $this->projectModel->findById($task['project_id']);
        $phases = $this->phaseModel->findByProjectId($task['project_id']);
        
        require_once __DIR__ . '/../views/tasks/form.php';
    }

    public function editTask() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=projects');
            exit;
        }

        $taskId = $_POST['task_id'] ?? null;
        $task = $this->taskModel->findById($taskId);
        
        $taskName = $_POST['task_name'] ?? '';
        $description = $_POST['description'] ?? '';
        $assignedTo = $_POST['assigned_to'] ?? null;
        $priority = $_POST['priority'] ?? 'medium';
        $status = $_POST['status'] ?? 'todo';
        $startDate = $_POST['start_date'] ?? null;
        $dueDate = $_POST['due_date'] ?? null;
        $estimatedHours = $_POST['estimated_hours'] ?? 0;
        $actualHours = $_POST['actual_hours'] ?? 0;
        $completionPercentage = $_POST['completion_percentage'] ?? 0;

        $this->taskModel->update($taskId, $taskName, $description, $assignedTo, $priority, $status, $startDate, $dueDate, $estimatedHours, $actualHours, $completionPercentage);
        header("Location: index.php?page=tasks&id=" . $task['project_id']);
        exit;
    }

    public function deleteTask() {
        $taskId = $_GET['id'] ?? null;
        $task = $this->taskModel->findById($taskId);
        $projectId = $task['project_id'];
        
        $this->taskModel->delete($taskId);
        header("Location: index.php?page=tasks&id=$projectId");
        exit;
    }
}
