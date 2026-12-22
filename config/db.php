<?php
$pdo = new PDO(
    'mysql:host=mysql;dbname=SmartWallet_db;charset=utf8mb4',
    'root', 'root',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);

?>