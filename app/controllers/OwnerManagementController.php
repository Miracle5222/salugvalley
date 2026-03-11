<?php

class OwnerManagementController {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    /**
     * Display list of owners
     */
    public function listOwners() {
        require_once __DIR__ . '/../models/Owner.php';
        $owner = new Owner($this->db);
        $owners = $owner->all();
        
        include __DIR__ . '/../views/owners/list.php';
    }

    /**
     * Show add owner form
     */
    public function addOwnerForm() {
        include __DIR__ . '/../views/owners/form.php';
    }

    /**
     * Handle owner creation
     */
    public function addOwner() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=owners-list');
            exit;
        }

        require_once __DIR__ . '/../models/Owner.php';
        $owner = new Owner($this->db);

        $data = [
            'owner_name' => trim($_POST['owner_name'] ?? ''),
            'phone_number' => trim($_POST['phone_number'] ?? ''),
            'address' => trim($_POST['address'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'password' => trim($_POST['password'] ?? ''),
            'status' => trim($_POST['status'] ?? 'active'),
        ];

        // Validation
        if (empty($data['owner_name'])) {
            $_SESSION['error'] = 'Owner name is required';
            header('Location: index.php?page=owners-add');
            exit;
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'Invalid email address';
            header('Location: index.php?page=owners-add');
            exit;
        }

        if (empty($data['password'])) {
            $_SESSION['error'] = 'Password is required';
            header('Location: index.php?page=owners-add');
            exit;
        }

        if ($owner->create($data)) {
            $_SESSION['success'] = 'Owner created successfully';
            header('Location: index.php?page=owners-list');
            exit;
        } else {
            $_SESSION['error'] = 'Failed to create owner';
            header('Location: index.php?page=owners-add');
            exit;
        }
    }

    /**
     * Show edit owner form
     */
    public function editOwnerForm() {
        require_once __DIR__ . '/../models/Owner.php';
        $owner = new Owner($this->db);
        
        $ownerID = $_GET['id'] ?? null;
        if (!$ownerID) {
            header('Location: index.php?page=owners-list');
            exit;
        }

        $ownerData = $owner->find($ownerID);
        if (!$ownerData) {
            $_SESSION['error'] = 'Owner not found';
            header('Location: index.php?page=owners-list');
            exit;
        }

        include __DIR__ . '/../views/owners/form-edit.php';
    }

    /**
     * Handle owner update
     */
    public function updateOwner() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=owners-list');
            exit;
        }

        require_once __DIR__ . '/../models/Owner.php';
        $owner = new Owner($this->db);

        $ownerID = $_POST['ownerID'] ?? null;
        if (!$ownerID) {
            header('Location: index.php?page=owners-list');
            exit;
        }

        $data = [
            'owner_name' => trim($_POST['owner_name'] ?? ''),
            'phone_number' => trim($_POST['phone_number'] ?? ''),
            'address' => trim($_POST['address'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'password' => trim($_POST['password'] ?? ''),
            'status' => trim($_POST['status'] ?? 'active'),
        ];

        // Validation
        if (empty($data['owner_name'])) {
            $_SESSION['error'] = 'Owner name is required';
            header('Location: index.php?page=owners-edit&id=' . $ownerID);
            exit;
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'Invalid email address';
            header('Location: index.php?page=owners-edit&id=' . $ownerID);
            exit;
        }

        if ($owner->update($ownerID, $data)) {
            $_SESSION['success'] = 'Owner updated successfully';
            header('Location: index.php?page=owners-list');
            exit;
        } else {
            $_SESSION['error'] = 'Failed to update owner';
            header('Location: index.php?page=owners-edit&id=' . $ownerID);
            exit;
        }
    }

    /**
     * Delete owner
     */
    public function deleteOwner() {
        require_once __DIR__ . '/../models/Owner.php';
        $owner = new Owner($this->db);

        $ownerID = $_GET['id'] ?? null;
        if (!$ownerID) {
            header('Location: index.php?page=owners-list');
            exit;
        }

        if ($owner->delete($ownerID)) {
            $_SESSION['success'] = 'Owner deleted successfully';
        } else {
            $_SESSION['error'] = 'Failed to delete owner';
        }

        header('Location: index.php?page=owners-list');
        exit;
    }
}
?>
