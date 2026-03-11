<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../models/Project.php';
require_once __DIR__ . '/../models/Owner.php';

class ProjectController {
    private $projectModel;

    public function __construct() {
        $this->projectModel = new Project(getPDO());
    }

    public function index() {
        if (!isset($_SESSION['user'])) { header('Location: index.php'); exit; }
        $user = $_SESSION['user'];
        $projects = $this->projectModel->all();
        
        // Filter by owner if user is an owner
        if ($user['role'] === 'owner') {
            $owner_id = $user['user_id'] ?? $user['id'] ?? null;
            if ($owner_id) {
                $projects = array_filter($projects, fn($p) => ($p['owner_id'] ?? null) === $owner_id);
            } else {
                $projects = [];
            }
            $_SESSION['is_owner_view'] = true;
        } else {
            $_SESSION['is_owner_view'] = false;
        }
        
        include __DIR__ . '/../views/projects/index.php';
    }

    public function create() {
        if (!isset($_SESSION['user'])) { header('Location: index.php'); exit; }
        $user = $_SESSION['user'];
        
        // Prevent owners from creating projects
        if ($user['role'] === 'owner') {
            die('Owners cannot create projects. Please contact an administrator.');
        }
        
        if (!in_array($user['role'], ['owner','project_manager','admin'])) { die('Unauthorized'); }
        
        $error = '';
        $ownerModel = new Owner(getPDO());
        $owners = $ownerModel->all();
        $project = null;
        
        // Fetch project managers from users table
        $stmt = getPDO()->prepare('SELECT user_id, full_name FROM users WHERE role = ? ORDER BY full_name');
        $stmt->execute(['project_manager']);
        $projectManagers = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = getPDO();
            
            // Get owner name and ID
            $owner_id = intval($_POST['owner_id'] ?? 0);
            $owner_name = trim($_POST['owner'] ?? '');
            
            // If owner_id is provided, look up owner name
            if ($owner_id > 0) {
                $stmt = $db->prepare('SELECT owner_name FROM owner WHERE ownerID = ?');
                $stmt->execute([$owner_id]);
                $owner_data = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($owner_data) {
                    $owner_name = $owner_data['owner_name'];
                }
            }
            
            $data = [
                'contract_name' => trim($_POST['contract_name'] ?? ''),
                'owner' => $owner_name,
                'owner_id' => $owner_id,
                'project_manager_id' => intval($_POST['project_manager_id'] ?? 0),
                'participation_percentage' => floatval($_POST['participation_percentage'] ?? 0),
                'dimension' => trim($_POST['dimension'] ?? ''),
                'dimension_unit' => trim($_POST['dimension_unit'] ?? 'sqft'),
                'start_date' => $_POST['start_date'] ?? null,
                'completion_date' => $_POST['completion_date'] ?? null,
                'budget' => floatval($_POST['budget'] ?? 0),
                'created_by' => $user['user_id'] ?? null,
                'proposal_file' => null,
                'status' => trim($_POST['status'] ?? ''),
            ];
            // Handle file upload
            if (isset($_FILES['proposal_file']) && $_FILES['proposal_file']['error'] === UPLOAD_ERR_OK) {
                $ext = pathinfo($_FILES['proposal_file']['name'], PATHINFO_EXTENSION);
                $allowed = ['pdf','doc','docx','ppt','pptx'];
                if (in_array(strtolower($ext), $allowed)) {
                    $filename = uniqid('proposal_') . '.' . $ext;
                    $dest = __DIR__ . '/../../uploads/proposals/' . $filename;
                    if (move_uploaded_file($_FILES['proposal_file']['tmp_name'], $dest)) {
                        $data['proposal_file'] = $filename;
                    }
                }
            }
            if ($data['contract_name'] === '') { $error = 'Contract name is required.'; }
            elseif ($data['owner'] === '') { $error = 'Owner is required.'; }
            elseif ($data['dimension'] === '') { $error = 'Dimension is required.'; }
            elseif ($data['budget'] <= 0) { $error = 'Budget must be greater than 0.'; }
            elseif (empty($data['start_date'])) { $error = 'Start date is required.'; }
            elseif (empty($data['completion_date'])) { $error = 'Completion date is required.'; }
            else { 
                $this->projectModel->create($data); 
                header('Location: index.php?page=projects'); 
                exit; 
            }
        }
        include __DIR__ . '/../views/projects/form.php';
    }

    public function edit() {
        if (!isset($_SESSION['user'])) { header('Location: index.php'); exit; }
        $user = $_SESSION['user'];
        
        // Prevent owners from editing projects
        if ($user['role'] === 'owner') {
            die('Owners cannot edit projects. You can only view your projects.');
        }
        
        if (!in_array($user['role'], ['owner','project_manager','admin'])) { die('Unauthorized'); }
        $id = intval($_GET['id'] ?? 0);
        $project = $this->projectModel->find($id);
        if (!$project) { die('Project not found'); }
        
        $error = '';
        $ownerModel = new Owner(getPDO());
        $owners = $ownerModel->all();
        
        // Fetch project managers from users table
        $stmt = getPDO()->prepare('SELECT user_id, full_name FROM users WHERE role = ? ORDER BY full_name');
        $stmt->execute(['project_manager']);
        $projectManagers = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = getPDO();
            
            // Get owner name and ID
            $owner_id = intval($_POST['owner_id'] ?? 0);
            $owner_name = trim($_POST['owner'] ?? '');
            
            // If owner_id is provided, look up owner name
            if ($owner_id > 0) {
                $stmt = $db->prepare('SELECT owner_name FROM owner WHERE ownerID = ?');
                $stmt->execute([$owner_id]);
                $owner_data = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($owner_data) {
                    $owner_name = $owner_data['owner_name'];
                }
            }
            
            $data = [
                'contract_name' => trim($_POST['contract_name'] ?? ''),
                'owner' => $owner_name,
                'owner_id' => $owner_id,
                'project_manager_id' => intval($_POST['project_manager_id'] ?? 0),
                'participation_percentage' => floatval($_POST['participation_percentage'] ?? 0),
                'dimension' => trim($_POST['dimension'] ?? ''),
                'dimension_unit' => trim($_POST['dimension_unit'] ?? 'sqft'),
                'start_date' => $_POST['start_date'] ?? null,
                'completion_date' => $_POST['completion_date'] ?? null,
                'budget' => floatval($_POST['budget'] ?? 0),
                'proposal_file' => $project['proposal_file'] ?? null,
                'status' => trim($_POST['status'] ?? ''),
            ];
            // Handle file upload
            if (isset($_FILES['proposal_file']) && $_FILES['proposal_file']['error'] === UPLOAD_ERR_OK) {
                $ext = pathinfo($_FILES['proposal_file']['name'], PATHINFO_EXTENSION);
                $allowed = ['pdf','doc','docx','ppt','pptx'];
                if (in_array(strtolower($ext), $allowed)) {
                    $filename = uniqid('proposal_') . '.' . $ext;
                    $dest = __DIR__ . '/../../uploads/proposals/' . $filename;
                    if (move_uploaded_file($_FILES['proposal_file']['tmp_name'], $dest)) {
                        $data['proposal_file'] = $filename;
                    }
                }
            }
            if ($data['contract_name'] === '') { $error = 'Contract name is required.'; }
            elseif ($data['owner'] === '') { $error = 'Owner is required.'; }
            elseif ($data['dimension'] === '') { $error = 'Dimension is required.'; }
            elseif ($data['budget'] <= 0) { $error = 'Budget must be greater than 0.'; }
            elseif (empty($data['start_date'])) { $error = 'Start date is required.'; }
            elseif (empty($data['completion_date'])) { $error = 'Completion date is required.'; }
            else { 
                $this->projectModel->update($id, $data); 
                header('Location: index.php?page=projects'); 
                exit; 
            }
        }
        include __DIR__ . '/../views/projects/form.php';
    }

    public function view() {
        if (!isset($_SESSION['user'])) { header('Location: index.php'); exit; }
        $user = $_SESSION['user'];
        $id = intval($_GET['id'] ?? 0);
        $project = $this->projectModel->find($id);
        if (!$project) {
            http_response_code(404);
            include __DIR__ . '/../views/404.php';
            return;
        }
        include __DIR__ . '/../views/projects/view.php';
    }

    public function updateStatus() {
        if (!isset($_SESSION['user'])) { 
            header('Location: index.php'); 
            exit; 
        }
        
        $user = $_SESSION['user'];
        $project_id = intval($_POST['project_id'] ?? 0);
        $status = $_POST['status'] ?? '';
        
        if (!$project_id || !$status) {
            header('Location: index.php?page=project_view&id=' . $project_id);
            exit;
        }
        
        // Only owners can update status
        if ($user['role'] !== 'owner') {
            die('Only project owners can update status.');
        }
        
        // Get project to verify ownership
        $project = $this->projectModel->findById($project_id);
        if (!$project) {
            die('Project not found.');
        }
        
        // Verify the logged-in owner owns this project
        if ($project['owner_id'] != $user['user_id']) {
            die('You do not own this project.');
        }
        
        // Validate status
        $valid_statuses = ['proposed', 'approved', 'ongoing', 'on_hold', 'completed', 'cancelled', 'pending', 'disapproved'];
        if (!in_array($status, $valid_statuses)) {
            die('Invalid status.');
        }
        
        // Update the status
        $this->projectModel->updateStatus($project_id, $status);
        
        // Redirect back to project view
        header('Location: index.php?page=project_view&id=' . $project_id);
        exit;
    }

    public function delete() {
        if (!isset($_SESSION['user'])) { header('Location: index.php'); exit; }
        $user = $_SESSION['user'];
        
        // Prevent owners from deleting projects
        if ($user['role'] === 'owner') {
            die('Owners cannot delete projects.');
        }
        
        if (!in_array($user['role'], ['owner','pm','admin'])) { die('Unauthorized'); }
        $id = intval($_GET['id'] ?? 0);
        $this->projectModel->delete($id);
        header('Location: index.php?page=projects');
        exit;
    }
}
