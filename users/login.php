<?php
require __DIR__ . '/../vendor/autoload.php';

require_once __DIR__ . '/../traitement/jwt.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;


require_once '../app/Core/Database.php';

$conn = Database::connect();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = $_POST['username'];
  $password = $_POST['password'];

  // Prepare and execute the SQL statement to fetch user data
  $stmt = $conn->prepare("SELECT * FROM users WHERE username = :username");
  $stmt->bindParam(':username', $username);
  $stmt->execute(
    [
      ':username' => $username
    ]
  );
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  // Verify the password
  if ($user && password_verify($password, $user['password'])) {
    // Connexion avec JWT
    $key = JWT_SECRET;

    $payload = [
      "user_id" => $user["id"],
      "iat" => time(),
      "exp" => time() + 3600
    ];

    $jwt = JWT::encode($payload, $key, "HS256");
    setcookie(
      "token",
      $jwt,
      time() + 3600,
      "/",
      "",
      false,
      true
    );
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
</head>

<body>
  <h2>Login</h2>
  <form method="POST" action="">
    <label for="username">Username:</label>
    <input type="text" id="username" name="username" required>
    <br>
    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required>
    <br>
    <button type="submit">Se connecter</button>
    <a href="users/register.php">S'inscrire</a>

  </form>

</body>

</html>
