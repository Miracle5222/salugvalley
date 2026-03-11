<?php

class ProposalController {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    public function index() {
        require_once __DIR__ . '/../models/Proposal.php';
        $proposal = new Proposal($this->db);
        $proposals = $proposal->all();
        
        include __DIR__ . '/../views/proposals/index.php';
    }

    public function listByProject() {
        $projectId = $_GET['id'] ?? null;
        if (!$projectId) {
            header('Location: index.php?page=projects');
            exit;
        }

        require_once __DIR__ . '/../models/Project.php';
        require_once __DIR__ . '/../models/Proposal.php';
        
        $projectModel = new Project($this->db);
        $proposalModel = new Proposal($this->db);
        
        $project = $projectModel->find($projectId);
        if (!$project) {
            $_SESSION['error'] = 'Project not found';
            header('Location: index.php?page=projects');
            exit;
        }

        $proposals = $proposalModel->findByProjectId($projectId);
        
        include __DIR__ . '/../views/proposals/project-list.php';
    }

    public function createForm() {
        $projectId = $_GET['id'] ?? null;
        if (!$projectId) {
            header('Location: index.php?page=projects');
            exit;
        }

        require_once __DIR__ . '/../models/Project.php';
        require_once __DIR__ . '/../models/Owner.php';
        
        $projectModel = new Project($this->db);
        $ownerModel = new Owner($this->db);
        
        $project = $projectModel->find($projectId);
        
        if (!$project) {
            $_SESSION['error'] = 'Project not found';
            header('Location: index.php?page=projects');
            exit;
        }

        $owners = $ownerModel->all();

        include __DIR__ . '/../views/proposals/form.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=projects');
            exit;
        }

        require_once __DIR__ . '/../models/Proposal.php';
        
        $projectId = $_GET['id'] ?? null;
        if (!$projectId) {
            $_SESSION['error'] = 'Project ID is required';
            header('Location: index.php?page=projects');
            exit;
        }

        $data = [
            'project_id' => intval($projectId),
            'owner_id' => intval($_POST['owner_id'] ?? 0) ?: null,
            'proposal_title' => trim($_POST['proposal_title'] ?? ''),
            'proposal_description' => trim($_POST['proposal_description'] ?? ''),
            'status' => trim($_POST['status'] ?? 'draft'),
            'created_by' => $_SESSION['user']['id'] ?? $_SESSION['user']['user_id'] ?? null,
        ];

        // Validate
        if (empty($data['proposal_title'])) {
            $_SESSION['error'] = 'Proposal title is required';
            header('Location: index.php?page=proposal-create&id=' . $projectId);
            exit;
        }

        // Handle file upload
        if (isset($_FILES['proposal_file']) && $_FILES['proposal_file']['error'] == 0) {
            $uploadDir = __DIR__ . '/../../uploads/proposals/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $fileName = time() . '_' . basename($_FILES['proposal_file']['name']);
            $filePath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['proposal_file']['tmp_name'], $filePath)) {
                $data['file_path'] = 'uploads/proposals/' . $fileName;
            }
        }

        $proposalModel = new Proposal($this->db);
        if ($proposalModel->create($data)) {
            $_SESSION['success'] = 'Proposal created successfully';
            header('Location: index.php?page=proposals-list&id=' . $projectId);
            exit;
        } else {
            $_SESSION['error'] = 'Failed to create proposal';
            header('Location: index.php?page=proposal-create&id=' . $projectId);
            exit;
        }
    }

    public function view() {
        $proposalId = $_GET['id'] ?? null;
        if (!$proposalId) {
            header('Location: index.php?page=proposals');
            exit;
        }

        require_once __DIR__ . '/../models/Proposal.php';
        $proposalModel = new Proposal($this->db);
        $proposal = $proposalModel->find($proposalId);

        if (!$proposal) {
            $_SESSION['error'] = 'Proposal not found';
            header('Location: index.php?page=proposals');
            exit;
        }

        // Set permissions
        $currentUserId = $_SESSION['user']['id'] ?? $_SESSION['user']['user_id'] ?? null;
        $isAdmin = ($_SESSION['user']['role'] ?? null) === 'admin';
        $isCreator = $proposal['created_by'] == $currentUserId;

        include __DIR__ . '/../views/proposals/view.php';
    }

    public function updateStatus() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=proposals');
            exit;
        }

        $proposalId = $_POST['proposal_id'] ?? null;
        $newStatus = trim($_POST['status'] ?? '');

        if (!$proposalId || !$newStatus) {
            $_SESSION['error'] = 'Invalid request';
            header('Location: index.php?page=proposals');
            exit;
        }

        require_once __DIR__ . '/../models/Proposal.php';
        $proposalModel = new Proposal($this->db);
        $proposal = $proposalModel->find($proposalId);

        if (!$proposal) {
            $_SESSION['error'] = 'Proposal not found';
            header('Location: index.php?page=proposals');
            exit;
        }

        $data = [
            'status' => $newStatus,
            'reviewed_by' => $_SESSION['user']['id'] ?? $_SESSION['user']['user_id'] ?? null,
            'review_date' => date('Y-m-d H:i:s'),
        ];

        if ($proposalModel->update($proposalId, $data)) {
            $_SESSION['success'] = 'Proposal status updated successfully';
        } else {
            $_SESSION['error'] = 'Failed to update proposal status';
        }

        header('Location: index.php?page=proposal-view&id=' . $proposalId);
        exit;
    }

    public function delete() {
        $proposalId = $_GET['id'] ?? null;
        if (!$proposalId) {
            header('Location: index.php?page=proposals');
            exit;
        }

        require_once __DIR__ . '/../models/Proposal.php';
        $proposalModel = new Proposal($this->db);
        
        if ($proposalModel->delete($proposalId)) {
            $_SESSION['success'] = 'Proposal deleted successfully';
        } else {
            $_SESSION['error'] = 'Failed to delete proposal';
        }

        header('Location: index.php?page=proposals');
        exit;
    }
}
?>
