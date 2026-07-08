<?php
require_once '../app/Core/Database.php';

$conn = Database::connect();
require_once "../app/Middleware/AuthMiddleware.php";


$projectId = $_GET['projet_id'] ?? null;

if (!$projectId) {
    header("Location: ../users/dashboard.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../tache/add_project.php?projet_id=" . urlencode($projectId));
    exit();
}

$projectName = trim($_POST['projet'] ?? '');
$projectDescription = trim($_POST['description'] ?? '');

if ($projectName === '' || $projectDescription === '') {
    header("Location: ../tache/add_project.php?projet_id=" . urlencode($projectId));
    exit();
}

$updateQuery = "UPDATE projets
                SET projet = :projet, description = :description
                WHERE projet_id = :projet_id AND user_id = :user_id";
$stmt = $conn->prepare($updateQuery);
$stmt->execute([
    ':projet' => $projectName,
    ':description' => $projectDescription,
    ':projet_id' => $projectId,
    ':user_id' => $_SESSION['user_id']
]);

header("Location: ../users/dashboard.php");
exit();
