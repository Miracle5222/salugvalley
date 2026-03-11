<?php

class BudgetAllocation {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    public function create($projectId, $category, $subcategory, $description, $allocatedAmount, $vendorName, $dateAllocated, $dueDate) {
        $query = "INSERT INTO budget_allocations (project_id, category, subcategory, description, allocated_amount, vendor_name, date_allocated, due_date, payment_status) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$projectId, $category, $subcategory, $description, $allocatedAmount, $vendorName, $dateAllocated, $dueDate]);
    }

    public function findByProjectId($projectId) {
        $query = "SELECT * FROM budget_allocations WHERE project_id = ? ORDER BY date_allocated DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$projectId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($allocationId) {
        $query = "SELECT * FROM budget_allocations WHERE allocation_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$allocationId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($allocationId, $category, $subcategory, $description, $allocatedAmount, $spentAmount, $vendorName, $invoiceNumber, $paymentStatus, $dueDate) {
        $query = "UPDATE budget_allocations SET category = ?, subcategory = ?, description = ?, allocated_amount = ?, spent_amount = ?, vendor_name = ?, invoice_number = ?, payment_status = ?, due_date = ? WHERE allocation_id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$category, $subcategory, $description, $allocatedAmount, $spentAmount, $vendorName, $invoiceNumber, $paymentStatus, $dueDate, $allocationId]);
    }

    public function delete($allocationId) {
        $query = "DELETE FROM budget_allocations WHERE allocation_id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$allocationId]);
    }

    public function getAll() {
        $query = "SELECT ba.*, p.project_name FROM budget_allocations ba JOIN projects p ON ba.project_id = p.project_id ORDER BY ba.date_allocated DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProjectBudgetSummary($projectId) {
        $query = "SELECT category, SUM(allocated_amount) as total_allocated, SUM(spent_amount) as total_spent FROM budget_allocations WHERE project_id = ? GROUP BY category";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$projectId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
