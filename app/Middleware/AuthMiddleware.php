<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once '../app/Core/Database.php';

$conn = Database::connect();
include_once __DIR__ . '/../config/jwt.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

if(!isset($_COOKIE['token'])){
    header("location: login.php");
    exit();
}

$token = $_COOKIE['token'] ?? null;
$key = JWT_SECRET;

try {

    $decoded = JWT::decode(
        $token,
        new Key($key, "HS256")
    );
    $userId = $decoded->user_id;

    $stmt = $conn->prepare(
        "SELECT * FROM users WHERE id = :id"
    );
    $stmt->execute([':id' => $userId]);
    $currentUser = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$currentUser) {
        header("Location: login.php");
        exit();
    }

} catch (Exception $e) {

    header("Location: ../users/login.php");
    exit();

}
