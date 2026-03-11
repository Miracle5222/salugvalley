<?php

class Project {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    public function all() {
        $query = "SELECT p.*, u.full_name as project_manager_name FROM projects p 
                  LEFT JOIN users u ON p.project_manager_id = u.user_id 
                  ORDER BY p.created_at DESC";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id) {
        $query = 'SELECT * FROM projects WHERE project_id = ?';
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findById($id) {
        return $this->find($id);
    }

    /**
     * Generate a random contract ID in format like 10j00002
     */
    public function generateContractId() {
        $prefix = rand(10, 99);
        $letter = chr(ord('a') + rand(0, 25));
        $suffix = str_pad(rand(1, 9999), 5, '0', STR_PAD_LEFT);
        return $prefix . $letter . $suffix;
    }

    /**
     * Create project with simplified fields
     * Required fields: contract_name, owner, participation_percentage, dimension, dimension_unit, start_date, completion_date, budget
     */
    public function create($data) {
        // Generate contract ID if not provided
        if (empty($data['contract_id'])) {
            $data['contract_id'] = $this->generateContractId();
        }

        $query = 'INSERT INTO projects (contract_id, contract_name, owner, owner_id, project_manager_id, participation_percentage, 
                  dimension, dimension_unit, start_date, completion_date, budget, created_by, proposal_file, status) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            $data['contract_id'],
            $data['contract_name'] ?? null,
            $data['owner'] ?? null,
            !empty($data['owner_id']) ? $data['owner_id'] : null,
            !empty($data['project_manager_id']) ? $data['project_manager_id'] : null,
            $data['participation_percentage'] ?? 0,
            $data['dimension'] ?? null,
            $data['dimension_unit'] ?? 'sqft',
            $data['start_date'] ?: null,
            $data['completion_date'] ?: null,
            $data['budget'] ?? 0,
            $data['created_by'] ?? null,
            $data['proposal_file'] ?? null,
            $data['status'] ?? null,
        ]);
    }

    /**
     * Update project with simplified fields
     */
    public function update($id, $data) {
        $query = 'UPDATE projects SET contract_name = ?, owner = ?, owner_id = ?, project_manager_id = ?, participation_percentage = ?, 
                  dimension = ?, dimension_unit = ?, start_date = ?, completion_date = ?, budget = ?, proposal_file = ?, status = ? 
                  WHERE project_id = ?';
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            $data['contract_name'] ?? null,
            $data['owner'] ?? null,
            !empty($data['owner_id']) ? $data['owner_id'] : null,
            !empty($data['project_manager_id']) ? $data['project_manager_id'] : null,
            $data['participation_percentage'] ?? 0,
            $data['dimension'] ?? null,
            $data['dimension_unit'] ?? 'sqft',
            $data['start_date'] ?: null,
            $data['completion_date'] ?: null,
            $data['budget'] ?? 0,
            $data['proposal_file'] ?? null,
            $data['status'] ?? null,
            $id
        ]);
    }

    public function delete($id) {
        // First delete all related progress reports (cascade delete)
        $query1 = 'DELETE FROM progress_reports WHERE project_id = ?';
        $stmt1 = $this->db->prepare($query1);
        $stmt1->execute([$id]);
        
        // Then delete the project
        $query = 'DELETE FROM projects WHERE project_id = ?';
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id]);
    }

    /**
     * Update project status
     */
    public function updateStatus($id, $status) {
        $query = 'UPDATE projects SET status = ? WHERE project_id = ?';
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$status, $id]);
    }
}


