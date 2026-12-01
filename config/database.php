<?php

declare(strict_types=1);

function getDatabaseConnection(): PDO
{
    $host = 'localhost';
    $port = '5432';
    $dbname = 'Cafe_booking';
    $username = 'postgres';
    $password = 'your_password_here';

    $dsn = "pgsql:host={$host};port={$port};dbname={$dbname}";

    return new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}