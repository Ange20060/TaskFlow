<?php
session_start();
include_once __DIR__ . '/../traitement/config.php';
require_once "../middleware/auth.php";


$taskName = $_POST['task_name'];
$taskDescription = $_POST['task_description'];
$projetId = $_POST['projet_id'];
$userId = $_SESSION['user_id'];


$query = "INSERT INTO tasks (task, description, user_id, projet_id)
          VALUES (:task, :description, :user_id, :projet_id)";

$stmt = $conn->prepare($query);
$stmt->execute([
    ':task' => $taskName,
    ':description' => $taskDescription,
    ':user_id' => $userId,
    ':projet_id' => $projetId
]);

header("Location: ../users/dashboard.php");
exit();
