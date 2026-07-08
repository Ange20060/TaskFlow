<?php
session_start();
include_once __DIR__ . '/../traitement/config.php';

$projetId = $_GET['projet_id'];
$query = "SELECT * FROM projets WHERE id = :projet_id";
$stmt = $conn->prepare($query);
$stmt->execute([
    ':projet_id' => $projetId
]);
$project = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$project) {
    header("Location: ../users/dashboard.php");
    exit();
}
