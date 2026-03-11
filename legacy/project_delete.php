<?php
require_once __DIR__ . '/../config.php';
if (!isset($_SESSION['user'])) { header('Location: index.php'); exit; }
$user = $_SESSION['user'];
$role = $user['role'];
if (!in_array($role, ['owner','pm','admin'])) { die('Unauthorized'); }

$pdo = getPDO();
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) { header('Location: projects.php'); exit; }

$stmt = $pdo->prepare('DELETE FROM projects WHERE id = ?');
$stmt->execute([$id]);
header('Location: projects.php');
exit;
