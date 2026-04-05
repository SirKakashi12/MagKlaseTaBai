<?php

$host = 'localhost';
$dbname = 'ustpdata';
$dbusername = 'root';
$dbpassword = '';

try {
    $ustppdo = new PDO("mysql:host=$host", $dbusername, $dbpassword);
    $ustppdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $ustppdo->exec("CREATE DATABASE IF NOT EXISTS $dbname");
    $ustppdo->exec("USE $dbname");

    $ustppdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            user_id INT AUTO_INCREMENT PRIMARY KEY,
            ustp_id INT,
            role VARCHAR(20) DEFAULT 'user',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    $ustppdo->exec("
        INSERT INTO users (ustp_id,role) VALUES
        (2024300789,'student'),
        (2024201780,'teacher'),
        (2024700700,'student')
    ");

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}