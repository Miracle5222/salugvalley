<?php

class Task {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    public function findByProjectId($projectId) {
        $query = "SELECT t.*, u.full_name as assigned_to_name
                  FROM tasks t
                  LEFT JOIN users u ON t.assigned_to = u.user_id
                  WHERE t.project_id = ?
                  ORDER BY t.due_date ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$projectId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($taskId) {
        $query = "SELECT t.*, u.full_name as assigned_to_name
                  FROM tasks t
                  LEFT JOIN users u ON t.assigned_to = u.user_id
                  WHERE t.task_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$taskId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($projectId, $taskName, $description, $phaseId = null, $assignedTo = null, $priority = 'medium', $startDate = null, $dueDate = null, $estimatedHours = null) {
        $query = "INSERT INTO tasks (project_id, phase_id, task_name, description, assigned_to, priority, start_date, due_date, estimated_hours, status)
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'todo')";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$projectId, $phaseId, $taskName, $description, $assignedTo, $priority, $startDate, $dueDate, $estimatedHours]);
    }

    public function update($taskId, $data) {
        $allowed = ['task_name', 'description', 'priority', 'status', 'assigned_to', 'due_date', 'estimated_hours', 'phase_id', 'start_date', 'completion_percentage', 'actual_hours'];
        $updates = [];
        $values = [];

        foreach ($data as $key => $value) {
            if (in_array($key, $allowed)) {
                $updates[] = "$key = ?";
                $values[] = $value;
            }
        }

        if (empty($updates)) {
            return false;
        }

        $values[] = $taskId;
        $query = "UPDATE tasks SET " . implode(", ", $updates) . " WHERE task_id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute($values);
    }

    public function delete($taskId) {
        $query = "DELETE FROM tasks WHERE task_id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$taskId]);
    }

    public function getStats($projectId) {
        $stats = [];

        // Total tasks
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM tasks WHERE project_id = ?");
        $stmt->execute([$projectId]);
        $stats['total'] = $stmt->fetchColumn();

        // Tasks by status
        foreach (['todo', 'in_progress', 'review', 'completed', 'blocked'] as $status) {
            $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM tasks WHERE project_id = ? AND status = ?");
            $stmt->execute([$projectId, $status]);
            $stats[$status] = $stmt->fetchColumn();
        }

        return $stats;
    }
}

