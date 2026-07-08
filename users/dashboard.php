<?php

require_once __DIR__ . '/../app/Middleware/AuthMiddleware.php';




//Gestion des tâches
$projects = [];

$query = "SELECT projet_id AS id, projet, description
          FROM projets
          WHERE user_id = :user_id AND deleted_at IS NULL";
$stmt = $conn->prepare($query);
$stmt->execute([
  ':user_id' => $userId
]);
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
</head>

<body>
  <h2>Welcome to the Dashboard</h2>
  <p>Hello, <?php echo htmlspecialchars($currentUser['username']); ?>!</p>
  <a href="logout.php">Logout</a>


  <section>
    <h3>Projects</h3>
    <button><a href="../tache/add_project.php">Add Project</a></button>

    <?php foreach ($projects as $project): ?>
      <div class="card">
        <h3><?= htmlspecialchars($project['projet']) ?></h3>
        <p><?= htmlspecialchars($project['description']) ?></p>
        <a href="../tache/add_task.php?projet_id=<?= htmlspecialchars($project['id']) ?>">Ajouter une tache</a>
        <a href="../tache/add_project.php?projet_id=<?= htmlspecialchars($project['id']) ?>" onclick="return confirm('Êtes-vous sûr de vouloir modifier ce projet ?');">Modifier</a>
        <a href="../traitement/delete.php?projet_id=<?= htmlspecialchars($project['id']) ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce projet ?');">Supprimer</a>

        <?php
        $taskQuery = "SELECT * FROM tasks WHERE projet_id = :projet_id AND user_id = :user_id AND deleted_at IS NULL";
        $taskStmt = $conn->prepare($taskQuery);
        $taskStmt->execute([
          ':projet_id' => $project['id'],
          ':user_id' => $userId
        ]);
        $tasks = $taskStmt->fetchAll(PDO::FETCH_ASSOC);
        ?>

        <ul>
          <?php foreach ($tasks as $task): ?>
            <li>
              <strong><?= htmlspecialchars($task['task']) ?></strong>: <?= htmlspecialchars($task['description']) ?>
              <a href="../tache/add_task.php?projet_id=<?= htmlspecialchars($project['id']) ?>&task_id=<?= htmlspecialchars($task['id']) ?>" onclick="return confirm('Êtes-vous sûr de vouloir modifier cette tâche ?');">Modifier</a>
              <a href="../traitement/delete_task.php?task_id=<?= htmlspecialchars($task['id']) ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette tâche ?');">Supprimer</a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endforeach; ?>

  </section>
</body>

</html>
