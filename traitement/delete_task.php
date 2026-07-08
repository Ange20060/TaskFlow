<?php
require_once '../app/Core/Database.php';

$conn = Database::connect();
require_once __DIR__ . '/../app/Middleware/AuthMiddleware.php';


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
