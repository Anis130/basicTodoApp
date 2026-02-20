<?php

function getConnection() {
    $host = 'localhost';
    $dbname = 'todolistdb';
    $port = 3307;
    $username = 'root';
    $password = '';

    try {
        $pdo = new PDO(
            "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
            $username,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
        return $pdo;
    } catch (PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
}

// $pdo = getConnection();
// echo "Connected successfully! 🎉";