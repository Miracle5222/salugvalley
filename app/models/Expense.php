<?php

class Expense {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    public function create($projectId, $allocationId, $category, $description, $amount, $transactionDate, $approvedBy = null, $receiptImagePath = null) {
        $receiptImagePath = $receiptImagePath ?? null;
        $query = "INSERT INTO expenses (project_id, allocation_id, category, description, amount, transaction_date, approved_by, status, receipt_image) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', ?)";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$projectId, $allocationId, $category, $description, $amount, $transactionDate, $approvedBy, $receiptImagePath]);
    }

    public function findByProjectId($projectId) {
        $query = "SELECT e.*, u.full_name as approved_by_name FROM expenses e LEFT JOIN users u ON e.approved_by = u.user_id WHERE e.project_id = ? ORDER BY e.transaction_date DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$projectId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($expenseId) {
        $query = "SELECT e.*, u.full_name as approved_by_name FROM expenses e LEFT JOIN users u ON e.approved_by = u.user_id WHERE e.expense_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$expenseId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($expenseId, $category, $description, $amount, $transactionDate, $status, $approvedBy = null, $receiptImagePath = null) {
        $receiptImagePath = $receiptImagePath ?? null;
        $query = "UPDATE expenses SET category = ?, description = ?, amount = ?, transaction_date = ?, status = ?, approved_by = ?, receipt_image = ? WHERE expense_id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$category, $description, $amount, $transactionDate, $status, $approvedBy, $receiptImagePath, $expenseId]);
    }

    public function delete($expenseId) {
        $query = "DELETE FROM expenses WHERE expense_id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$expenseId]);
    }

    public function getAll() {
        $query = "SELECT e.*, p.contract_name as project_name, u.full_name as approved_by_name FROM expenses e JOIN projects p ON e.project_id = p.project_id LEFT JOIN users u ON e.approved_by = u.user_id ORDER BY e.transaction_date DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProjectExpenseSummary($projectId) {
        $query = "SELECT category, SUM(amount) as total_expense FROM expenses WHERE project_id = ? GROUP BY category";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$projectId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
