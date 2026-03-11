<?php

class ProjectPhase {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    public function create($projectId, $phaseName, $phaseDescription, $sequenceOrder, $startDate, $endDate, $estimatedBudget) {
        $query = "INSERT INTO project_phases (project_id, phase_name, phase_description, sequence_order, start_date, end_date, status, estimated_budget) 
                  VALUES (?, ?, ?, ?, ?, ?, 'not_started', ?)";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$projectId, $phaseName, $phaseDescription, $sequenceOrder, $startDate, $endDate, $estimatedBudget]);
    }

    public function findByProjectId($projectId) {
        $query = "SELECT * FROM project_phases WHERE project_id = ? ORDER BY sequence_order ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$projectId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($phaseId) {
        $query = "SELECT * FROM project_phases WHERE phase_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$phaseId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($phaseId, $phaseName, $phaseDescription, $startDate, $endDate, $status, $completionPercentage, $estimatedBudget, $actualCost) {
        $query = "UPDATE project_phases SET phase_name = ?, phase_description = ?, start_date = ?, end_date = ?, status = ?, completion_percentage = ?, estimated_budget = ?, actual_cost = ? WHERE phase_id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$phaseName, $phaseDescription, $startDate, $endDate, $status, $completionPercentage, $estimatedBudget, $actualCost, $phaseId]);
    }

    public function delete($phaseId) {
        $query = "DELETE FROM project_phases WHERE phase_id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$phaseId]);
    }

    public function getAll() {
        $query = "SELECT pp.*, p.project_name FROM project_phases pp JOIN projects p ON pp.project_id = p.project_id ORDER BY pp.created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
