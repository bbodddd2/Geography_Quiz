<?php
namespace App\Database;

use PDO;
use PDOException;
class Connection
{
    private static ?PDO $instance = null;

    public static function get(): PDO
    {
        if (self:: $instance === null) {
            $host = $_ENV['DB_HOST'];
            $port = $_ENV['DB_PORT'];
            $db = $_ENV['DB_NAME'];
            $user = $_ENV['DB_USER'];
            $pass = $_ENV['DB_PASS'];

        $dsn = "pgsql:host=$host;port=$port;dbname=$db";
        try {
            self::$instance = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            throw new PDOException("Ошибка подключения к БД: " . $e->getMessage(), (int)$e->getCode());
        }
    }
    return self::$instance;
    }

}