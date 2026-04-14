<?php
// config/tenant-database.php

function getTenantConnection(string $dbName): PDO
{
    static $connections = [];

    if (isset($connections[$dbName])) {
        return $connections[$dbName];
    }

    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . $dbName . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

    $connections[$dbName] = $pdo;

    return $pdo;
}