<?php
require_once dirname(__DIR__) . '/models/Project.php';
require_once dirname(__DIR__) . '/models/Expense.php';

class DashboardController {
    public static function index() {
        if (!isset($_SESSION['user'])) { 
            header('Location: index.php'); 
            exit; 
        }
        
        $user = $_SESSION['user'];
        $db = getPDO();
        $project_model = new Project($db);
        $expense_model = new Expense($db);
        
        // Get all projects
        $all_projects = $project_model->all();
        
        // Filter by owner if user is an owner
        if ($user['role'] === 'owner') {
            $owner_id = $user['user_id'] ?? $user['id'] ?? null;
            if ($owner_id) {
                $all_projects = array_filter($all_projects, fn($p) => ($p['owner_id'] ?? null) === $owner_id);
            } else {
                $all_projects = [];
            }
        }
        
        // Get all expenses
        try {
            $all_expenses = $expense_model->getAll();
        } catch (Exception $e) {
            $all_expenses = [];
        }
        
        // Filter expenses by owner's projects
        if ($user['role'] === 'owner') {
            $owner_project_ids = array_map(fn($p) => $p['project_id'], $all_projects);
            $all_expenses = array_filter($all_expenses, fn($e) => in_array($e['project_id'], $owner_project_ids));
        }
        
        include __DIR__ . '/../views/dashboard/index.php';
    }
}
