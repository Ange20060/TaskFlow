<?php

require_once '../app/Core/Database.php';

$conn = Database::connect();

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if the username or email already exists
    $checkQuery = "SELECT COUNT(*) FROM users WHERE username = ? OR email = ?";
    $stmt = $conn->prepare($checkQuery);
    $stmt->execute(
      [
        $username,
        $email
      ]
    );
    $exists = $stmt->fetchColumn();

    if ($exists>0) {
        echo "Username or email already exists.";
    } else {
        // Hash the password before storing it
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert the new user into the database
        $insertQuery = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($insertQuery);
        $stmt->execute(
          [
            $username,
            $email,
            $hashedPassword
          ]
        );
        header("Location: /evolution/taskflow/users/login.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscription</title>
</head>
<body>
  <h2>Inscription</h2>
  <form method="POST" action="">
    <label for="username">Nom d'utilisateur:</label>
    <input type="text" id="username" name="username" required>
    <br>
    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required>
    <br>
    <label for="password">Mot de passe:</label>
    <input type="password" id="password" name="password" required>
    <br>
    <button type="submit" name="submit">S'inscrire</button>
  </form>
</body>
</html>
