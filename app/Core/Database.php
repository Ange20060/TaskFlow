<?php

require_once __DIR__ . '/../../config/database.php';

class Database
{
    private static $connection = null;

    public static function connect()
    {
        if (self::$connection === null) {

            // Support both constant-based config and older variable-based config
            $dbHost = defined('DB_HOST') ? DB_HOST : (isset($GLOBALS['host']) ? $GLOBALS['host'] : 'localhost');
            $dbName = defined('DB_NAME') ? DB_NAME : (isset($GLOBALS['db_name']) ? $GLOBALS['db_name'] : '');
            $dbUser = defined('DB_USER') ? DB_USER : (isset($GLOBALS['user']) ? $GLOBALS['user'] : 'root');
            $dbPass = defined('DB_PASS') ? DB_PASS : (isset($GLOBALS['pass']) ? $GLOBALS['pass'] : '');

            $dsn = "mysql:host=" . $dbHost . ";dbname=" . $dbName . ";charset=utf8";

            try {
                self::$connection = new PDO($dsn, $dbUser, $dbPass);
                self::$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                // En développement afficher l'erreur ; en production, logguer et masquer
                die('Database connection failed: ' . $e->getMessage());
            }
        }

        return self::$connection;
    }
}
