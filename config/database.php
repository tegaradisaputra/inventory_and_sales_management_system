<?php

$host = '127.0.0.1';
$dbname = 'stockflow';
$username = 'straa';
$password = 53715;

$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $username, $password);
    echo "database conected";
} catch (PDOException $e) {
    echo "Conection failed!";
}