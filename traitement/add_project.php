<?php
require_once '../app/Core/Database.php';

$conn = Database::connect();
require_once __DIR__ . '/../app/Middleware/AuthMiddleware.php';
// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $projectName = $_POST['projet'];
    $projectDescription = $_POST['description'];
    $userId = $_SESSION['user_id'];

    // Insert the new project into the database
    $insertQuery = "INSERT INTO projets (projet, description, user_id) VALUES (:projet, :description, :user_id)";
    $stmt = $conn->prepare($insertQuery);
    $stmt->bindParam(':projet', $projectName);
    $stmt->bindParam(':description', $projectDescription);
    $stmt->bindParam(':user_id', $userId);

    if ($stmt->execute()) {
        echo "Project ajouté avec succès!";
        header("Location: ../users/dashboard.php");
        exit();
    } else {
        echo "Erreur d'ajout du projet.";
    }
}
?>
