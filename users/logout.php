<?php

// Supprimer le cookie du token JWT
setcookie(
    "token",
    "",
    [
        "expires" => time() - 3600,
        "path" => "/",
        "httponly" => true,
        "secure" => false,
        "samesite" => "Lax"
    ]
);

header("Location: ../users/login.php");
exit();
