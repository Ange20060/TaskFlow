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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../tache/add_task.php?projet_id=" . urlencode($_POST['projet_id'] ?? '') . "&task_id=" . urlencode($taskId));
    exit();
}

$taskName = trim($_POST['task_name'] ?? '');
$taskDescription = trim($_POST['task_description'] ?? '');
$projectId = trim($_POST['projet_id'] ?? '');

if ($taskName === '' || $taskDescription === '' || $projectId === '') {
    header("Location: ../tache/add_task.php?projet_id=" . urlencode($projectId) . "&task_id=" . urlencode($taskId));
    exit();
}

$updateQuery = "UPDATE tasks
                SET task = :task, description = :description, projet_id = :projet_id
                WHERE id = :task_id AND user_id = :user_id";
$stmt = $conn->prepare($updateQuery);
$stmt->execute([
    ':task' => $taskName,
    ':description' => $taskDescription,
    ':projet_id' => $projectId,
    ':task_id' => $taskId,
    ':user_id' => $_SESSION['user_id']
]);

header("Location: ../users/dashboard.php");
exit();
