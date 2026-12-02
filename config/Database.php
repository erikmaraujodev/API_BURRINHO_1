<?php

declare(strict_types=1);

class Database
{
    private static ?PDO $conn = null;

    public static function getConnection(): PDO
    {
        $db_host = "localhost";
        $db_name = "cupomburrinho";
        $db_user = "root";
        $db_pass = "root";

        if (self::$conn === null) {
            self::$conn = new PDO(
                "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
                $db_user,
                $db_pass,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        }

        return self::$conn;
    }
}
