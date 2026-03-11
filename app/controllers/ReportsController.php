<?php
require_once dirname(__DIR__) . '/models/Project.php';
require_once dirname(__DIR__) . '/models/Expense.php';
require_once dirname(__DIR__) . '/models/ProgressReport.php';

class ReportsController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function index() {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php');
            exit;
        }
        
        $user = $_SESSION['user'];
        $project_model = new Project($this->pdo);
        $expense_model = new Expense($this->pdo);
        
        // Get all projects
        $projects = $project_model->all();
        $expenses = $expense_model->getAll();
        
        // Filter by owner if user is an owner
        if ($user['role'] === 'owner') {
            $owner_id = $user['user_id'] ?? $user['id'] ?? null;
            if ($owner_id) {
                $projects = array_filter($projects, fn($p) => ($p['owner_id'] ?? null) === $owner_id);
            } else {
                $projects = [];
            }
            
            // Filter expenses by owner's projects
            $owner_project_ids = array_map(fn($p) => $p['project_id'], $projects);
            $expenses = array_filter($expenses, fn($e) => in_array($e['project_id'], $owner_project_ids));
        }
        
        // Calculate key metrics
        $total_projects = count($projects);
        $completed_projects = count(array_filter($projects, fn($p) => $p['status'] === 'completed'));
        $active_projects = count(array_filter($projects, fn($p) => $p['status'] === 'active'));
        $pending_projects = count(array_filter($projects, fn($p) => $p['status'] === 'pending'));
        
        $total_budget = array_sum(array_map(fn($p) => $p['budget'] ?? 0, $projects));
        $total_expenses = array_sum(array_map(fn($e) => $e['amount'] ?? 0, $expenses));
        $remaining_budget = $total_budget - $total_expenses;
        
        // Calculate expense breakdown by project
        $project_expenses = [];
        foreach ($expenses as $expense) {
            $project_id = $expense['project_id'];
            if (!isset($project_expenses[$project_id])) {
                $project_expenses[$project_id] = 0;
            }
            $project_expenses[$project_id] += $expense['amount'] ?? 0;
        }
        
        include __DIR__ . '/../views/reports/index.php';
    }
}
