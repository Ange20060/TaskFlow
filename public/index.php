<?php
require_once '../app/Core/Database.php';

$conn = Database::connect();

require_once 'users/login.php';
