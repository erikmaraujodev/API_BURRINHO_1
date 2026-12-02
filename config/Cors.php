<?php

declare(strict_types=1);

class Cors
{
    public static function handle(): void
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization");
        header("Content-Type: application/json; charset=UTF-8");

        if (self::getMethod() === "OPTIONS") {
            http_response_code(200);
            exit;
        }
    }

    public static function getMethod(): string
    {
        return $_SERVER["REQUEST_METHOD"] ?? 'GET';
    }
}
