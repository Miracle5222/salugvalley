<?php

class ProgressReport {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    public function create($projectId, $reportedBy, $reportDate, $overallProgress, $workCompleted, $issuesEncountered, $safetyNotes) {
        $query = "INSERT INTO progress_reports (project_id, reported_by, report_date, overall_progress, work_completed, issues_encountered, safety_notes) 
                  VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$projectId, $reportedBy, $reportDate, $overallProgress, $workCompleted, $issuesEncountered, $safetyNotes]);
    }

    public function findByProjectId($projectId) {
        $query = "SELECT pr.*, u.full_name as reporter_name, p.contract_name, p.owner FROM progress_reports pr 
                  JOIN users u ON pr.reported_by = u.user_id 
                  JOIN projects p ON pr.project_id = p.project_id 
                  WHERE pr.project_id = ? ORDER BY pr.report_date DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$projectId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get all progress reports for a project
     */
    public function getReportsByProject($projectId) {
        $stmt = $this->db->prepare("
            SELECT pr.*, u.full_name as submitted_by_name
            FROM progress_reports pr
            LEFT JOIN users u ON pr.reported_by = u.user_id
            WHERE pr.project_id = ?
            ORDER BY pr.created_at DESC
        ");
        $stmt->execute([$projectId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($reportId) {
        $query = "SELECT pr.*, u.full_name as reporter_name FROM progress_reports pr JOIN users u ON pr.reported_by = u.user_id WHERE pr.report_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$reportId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($reportId, $overallProgress, $workCompleted, $issuesEncountered, $safetyNotes) {
        $query = "UPDATE progress_reports SET overall_progress = ?, work_completed = ?, issues_encountered = ?, safety_notes = ? WHERE report_id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$overallProgress, $workCompleted, $issuesEncountered, $safetyNotes, $reportId]);
    }

    public function delete($reportId) {
        $query = "DELETE FROM progress_reports WHERE report_id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$reportId]);
    }

    public function getAll() {
        $query = "SELECT pr.*, p.project_name, u.full_name as reporter_name FROM progress_reports pr JOIN projects p ON pr.project_id = p.project_id JOIN users u ON pr.reported_by = u.user_id ORDER BY pr.report_date DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get latest report for project
     */
    public function getLatestReport($projectId) {
        $query = "SELECT pr.*, u.full_name as reporter_name FROM progress_reports pr JOIN users u ON pr.reported_by = u.user_id WHERE pr.project_id = ? ORDER BY pr.report_date DESC LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$projectId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get reports by date range
     */
    public function getReportsByDateRange($projectId, $startDate, $endDate) {
        $query = "SELECT pr.*, u.full_name as reporter_name FROM progress_reports pr JOIN users u ON pr.reported_by = u.user_id WHERE pr.project_id = ? AND pr.report_date BETWEEN ? AND ? ORDER BY pr.report_date DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$projectId, $startDate, $endDate]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get report statistics for project
     */
    public function getStats($projectId) {
        $stats = [];

        // Total reports
        $query = "SELECT COUNT(*) as count FROM progress_reports WHERE project_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$projectId]);
        $stats['total'] = $stmt->fetchColumn();

        // Average progress
        $query = "SELECT AVG(overall_progress) as avg_progress FROM progress_reports WHERE project_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$projectId]);
        $stats['avg_progress'] = $stmt->fetchColumn() ?? 0;

        // Total labor hours
        $query = "SELECT SUM(labor_hours) as total FROM progress_reports WHERE project_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$projectId]);
        $stats['total_labor_hours'] = $stmt->fetchColumn() ?? 0;

        return $stats;    }
}