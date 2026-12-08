<?php
namespace App\Config;

use PDO;
use PDOException;

final class Database {
    private static $pdo = null;

    public static function pdo() {
        if (self::$pdo instanceof PDO) return self::$pdo;

        $host = '127.0.0.1';
        $db   = 'school_bus_db';
        $user = 'root';
        $pass = '';
        $dsn  = "mysql:host={$host};dbname={$db};charset=utf8mb4";

        try {
            self::$pdo = new PDO($dsn, $user, $pass, array(
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ));
        } catch (PDOException $e) {
            // Attempt to create database if it doesn't exist
            try {
                $tempPdo = new PDO("mysql:host={$host};charset=utf8mb4", $user, $pass);
                $tempPdo->exec("CREATE DATABASE IF NOT EXISTS `{$db}` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
                self::$pdo = new PDO($dsn, $user, $pass, array(
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ));
            } catch (PDOException $ex) {
                error_log('DB connection failed: ' . $ex->getMessage());
                header('HTTP/1.1 500 Internal Server Error');
                exit('Database connection failed. Please ensure MySQL is running in XAMPP.');
            }
        }

        return self::$pdo;
    }
}
