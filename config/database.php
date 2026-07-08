<?php

require '../vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;


$host = "localhost";
$db_name = "taskflow";
$user = "root";
$pass = "";

define('DB_HOST', $host);
define('DB_NAME', $db_name);
define('DB_USER', $user);
define('DB_PASS', $pass);

try {
	$conn = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
	$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
	// Pour l'instant, afficher l'erreur; en production, logguer proprement
	die('Database connection failed: ' . $e->getMessage());
}
