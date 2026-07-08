<?php
session_start();
include_once __DIR__ . '/../traitement/config.php';
require_once "../middleware/auth.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../users/login.php");
    exit();
}

$taskId = $_GET['task_id'] ?? $_GET['id'] ?? null;

if (!$taskId) {
    header("Location: ../users/dashboard.php");
    exit();
}

$query = "UPDATE tasks
          SET deleted_at = NOW()
          WHERE id = :task_id AND user_id = :user_id AND deleted_at IS NULL";
$stmt = $conn->prepare($query);
$stmt->execute([
    ':task_id' => $taskId,
    ':user_id' => $_SESSION['user_id']
]);

header("Location: ../users/dashboard.php");
exit();
