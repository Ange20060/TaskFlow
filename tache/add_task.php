<?php
session_start();
include_once __DIR__ . '/../traitement/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /evolution/taskflow/users/login.php");
    exit();
}

$query = "SELECT projet_id AS id, projet
          FROM projets
          WHERE user_id = :user_id AND deleted_at IS NULL";
$stmt = $conn->prepare($query);
$stmt->execute([
    ':user_id' => $_SESSION['user_id']
]);
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

$selectedProjectId = $_GET['projet_id'] ?? '';
$taskId = $_GET['task_id'] ?? $_GET['id'] ?? null;
$task = null;

if ($taskId) {
    $query = "SELECT id, task, description, projet_id, user_id
              FROM tasks
              WHERE id = :task_id AND user_id = :user_id AND deleted_at IS NULL";
    $stmt = $conn->prepare($query);
    $stmt->execute([
        ':task_id' => $taskId,
        ':user_id' => $_SESSION['user_id']
    ]);

    $task = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$task) {
        header("Location: /evolution/taskflow/users/dashboard.php");
        exit();
    }
}

$formAction = $task
    ? "/evolution/taskflow/traitement/modifier_task.php?task_id=" . urlencode($task['id'])
    : "/evolution/taskflow/traitement/add_task.php";
$taskName = $task['task'] ?? '';
$taskDescription = $task['description'] ?? '';
$selectedProjectId = $task['projet_id'] ?? $selectedProjectId;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $task ? 'Modifier une tâche' : 'Ajouter une tâche' ?></title>
</head>
<body>
  <form method="POST" action="<?= htmlspecialchars($formAction) ?>">
    <label for="projet_id">Projet :</label>
    <select id="projet_id" name="projet_id" required>
      <?php foreach ($projects as $project): ?>
        <option value="<?= (int) $project['id'] ?>" <?= (string) $project['id'] === (string) $selectedProjectId ? 'selected' : '' ?>>
          <?= htmlspecialchars($project['projet']) ?>
        </option>
      <?php endforeach; ?>
    </select><br>

    <label for="task_name">Nom de la tâche :</label>
    <input type="text" id="task_name" name="task_name" value="<?= htmlspecialchars($taskName) ?>" required><br>

    <label for="task_description">Description de la tâche :</label>
    <textarea id="task_description" name="task_description" required><?= htmlspecialchars($taskDescription) ?></textarea><br>

    <button type="submit"><?= $task ? 'Modifier la tâche' : 'Ajouter la tâche' ?></button>
  </form>
</body>
</html>
