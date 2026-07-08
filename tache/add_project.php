<?php
session_start();
include_once __DIR__ . '/../traitement/config.php';

if (!isset($_SESSION['username'])) {
  header("Location: /evolution/taskflow/users/login.php");
  exit();
}

$projectId = $_GET['projet_id'] ?? null;
$project = null;

if ($projectId) {
  $query = "SELECT projet_id AS id, projet, description, user_id
            FROM projets
            WHERE projet_id = :projet_id AND user_id = :user_id AND deleted_at IS NULL";
  $stmt = $conn->prepare($query);
  $stmt->execute([
    ':projet_id' => $projectId,
    ':user_id' => $_SESSION['user_id']
  ]);

  $project = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$project) {
    header("Location: /evolution/taskflow/users/dashboard.php");
    exit();
  }
}

$formAction = $project
  ? "/evolution/taskflow/traitement/modifier.php?projet_id=" . urlencode($project['id'])
  : "/evolution/taskflow/traitement/add_project.php";
$projectName = $project['projet'] ?? '';
$projectDescription = $project['description'] ?? '';

$query = "SELECT task FROM tasks WHERE user_id = :user_id";
$stmt = $conn->prepare($query);
$stmt->execute([
  ':user_id' => $_SESSION['user_id']
]);
$tasks = $stmt->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $project ? 'Modifier un Projet' : 'Ajouter un Projet' ?></title>
</head>
<body>
  <form method="POST" action="<?= htmlspecialchars($formAction) ?>">
    <label for="projet">Nom du projet:</label>
    <input type="text" id="projet" name="projet" required><br>
    <label for="description">Description du projet:</label>
    <textarea id="description" name="description" required><?= htmlspecialchars($projectDescription) ?></textarea><br>
    <button type="submit" onclick="return confirm('Êtes-vous sûr de vouloir enregistrer les modifications ?');"><?= $project ? 'Modifier le projet' : 'Ajouter le projet' ?></button>
  </form>
  <div>
    <button><a href="add_task.php">Ajouter une tache</a></button>
    <?php foreach ($tasks as $task): ?>
      <li><?php echo htmlspecialchars($task); ?></li>
    <?php endforeach; ?>
  </div>
</body>
</html>
