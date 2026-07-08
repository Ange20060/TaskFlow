<?php
session_start();
include_once __DIR__ . '/../traitement/config.php';
require_once "../middleware/auth.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../users/login.php");
    exit();
}

$projetId = $_GET['projet_id'] ?? null;

if (!$projetId) {
    header("Location: ../users/dashboard.php");
    exit();
}

$query = "UPDATE projets
          SET deleted_at = NOW()
          WHERE projet_id = :projet_id AND user_id = :user_id";
$stmt = $conn->prepare($query);
$stmt->execute([
    ':projet_id' => $projetId,
    ':user_id' => $_SESSION['user_id']
]);

header("Location: ../users/dashboard.php");
exit();
