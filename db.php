<?php
$host = 'localhost'; // Change as per your setup
$db   = 'server_monitoring'; // Database name
$user = 'root'; // Change to your MySQL username
$pass = ''; // Change to your MySQL password
$charset = 'utf8mb4';

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // Attempt connecting to specific database
    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // If unknown database error (1049), auto-create database
    if ($e->getCode() == 1049) {
        try {
            $root_dsn = "mysql:host=$host;charset=$charset";
            $temp_pdo = new PDO($root_dsn, $user, $pass, $options);
            $temp_pdo->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            
            // Connect again to newly created database
            $pdo = new PDO($dsn, $user, $pass, $options);
        } catch (\PDOException $ex) {
            throw new \PDOException($ex->getMessage(), (int)$ex->getCode());
        }
    } else {
        throw new \PDOException($e->getMessage(), (int)$e->getCode());
    }
}
?>
