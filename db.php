<?php
$host = 'localhost';
$port = 8889;
$db   = 'upprustningen';
$user = 'root';
$pass = 'root';
$options = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES => false,
];

$bootstrapDsn = "mysql:host=$host;port=$port;charset=utf8mb4";
$pdo = new PDO($bootstrapDsn, $user, $pass, $options);
$pdo->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");

$dsn  = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";
$pdo = new PDO($dsn, $user, $pass, $options);
