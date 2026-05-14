<?php
$host = 'localhost';
$db   = 'dev_site'; 
$user = 'dev_user'; 
$pass = 'password123';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
     // Connection successful!
} catch (\PDOException $e) {
     // If there is an error, this will show it clearly
     die("Connection failed: " . $e->getMessage());
}
?>