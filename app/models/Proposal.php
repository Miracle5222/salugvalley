<?php

class Proposal {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    public function all() {
        $query = "SELECT pp.*, p.contract_name as project_name, u.full_name as created_by_name, o.owner_name
                  FROM project_proposals pp
                  LEFT JOIN projects p ON pp.project_id = p.project_id
                  LEFT JOIN users u ON pp.created_by = u.user_id
                  LEFT JOIN owner o ON pp.owner_id = o.ownerID
                  ORDER BY pp.created_at DESC";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByProjectId($projectId) {
        $query = "SELECT pp.*, u.full_name as created_by_name, u2.full_name as reviewed_by_name, o.owner_name
                  FROM project_proposals pp
                  LEFT JOIN users u ON pp.created_by = u.user_id
                  LEFT JOIN users u2 ON pp.reviewed_by = u2.user_id
                  LEFT JOIN owner o ON pp.owner_id = o.ownerID
                  WHERE pp.project_id = ?
                  ORDER BY pp.created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$projectId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id) {
        $query = "SELECT pp.*, u.full_name as created_by_name, u2.full_name as reviewed_by_name,
                  p.contract_name as project_name, o.owner_name
                  FROM project_proposals pp
                  LEFT JOIN users u ON pp.created_by = u.user_id
                  LEFT JOIN users u2 ON pp.reviewed_by = u2.user_id
                  LEFT JOIN projects p ON pp.project_id = p.project_id
                  LEFT JOIN owner o ON pp.owner_id = o.ownerID
                  WHERE pp.proposal_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $query = 'INSERT INTO project_proposals 
                  (project_id, owner_id, proposal_title, proposal_description, status, created_by, file_path) 
                  VALUES (?, ?, ?, ?, ?, ?, ?)';
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            $data['project_id'] ?? null,
            $data['owner_id'] ?? null,
            $data['proposal_title'] ?? null,
            $data['proposal_description'] ?? null,
            $data['status'] ?? 'draft',
            $data['created_by'] ?? null,
            $data['file_path'] ?? null,
        ]);
    }

    public function update($id, $data) {
        $updateFields = [];
        $params = [];

        if (isset($data['proposal_title'])) {
            $updateFields[] = 'proposal_title = ?';
            $params[] = $data['proposal_title'];
        }
        if (isset($data['proposal_description'])) {
            $updateFields[] = 'proposal_description = ?';
            $params[] = $data['proposal_description'];
        }
        if (isset($data['status'])) {
            $updateFields[] = 'status = ?';
            $params[] = $data['status'];
        }
        if (isset($data['file_path'])) {
            $updateFields[] = 'file_path = ?';
            $params[] = $data['file_path'];
        }
        if (isset($data['submission_date']) && $data['submission_date']) {
            $updateFields[] = 'submission_date = ?';
            $params[] = $data['submission_date'];
        }
        if (isset($data['reviewed_by'])) {
            $updateFields[] = 'reviewed_by = ?';
            $params[] = $data['reviewed_by'];
        }
        if (isset($data['review_date']) && $data['review_date']) {
            $updateFields[] = 'review_date = ?';
            $params[] = $data['review_date'];
        }
        if (isset($data['notes'])) {
            $updateFields[] = 'notes = ?';
            $params[] = $data['notes'];
        }

        if (empty($updateFields)) {
            return false;
        }

        $params[] = $id;
        $query = 'UPDATE project_proposals SET ' . implode(', ', $updateFields) . ' WHERE proposal_id = ?';
        $stmt = $this->db->prepare($query);
        return $stmt->execute($params);
    }

    public function delete($id) {
        $query = 'DELETE FROM project_proposals WHERE proposal_id = ?';
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id]);
    }
}
?>
