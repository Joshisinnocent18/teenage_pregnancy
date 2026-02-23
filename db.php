<?php
// Database connection using PDO
$dsn = 'mysql:host=127.0.0.1;dbname=teenage_pregnancy;charset=utf8mb4';
$dbUser = 'root';
$dbPass = '';
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];
try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, $options);
} catch (Exception $e) {
    http_response_code(500);
    echo "Database connection failed.";
    exit;
}