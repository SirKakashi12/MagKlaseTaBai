<!-- database -->
<?php

$host = 'localhost';
$dbname = 'MagKlasiTaBai_DB';
$dbusername = 'root';
$dbpassword = '';

try {
    // 1. Connect WITHOUT selecting DB first
    $pdo = new PDO("mysql:host=$host", $dbusername, $dbpassword);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname");
    $pdo->exec("USE $dbname");
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            user_id INT AUTO_INCREMENT PRIMARY KEY,
            ustp_id INT,
            username VARCHAR(50) NOT NULL UNIQUE,
            fullname VARCHAR(100) NOT NULL,
            password VARCHAR(255) NOT NULL,
            email VARCHAR(100) NOT NULL ,
            cellno VARCHAR(20),
            role VARCHAR(20) DEFAULT 'user',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");


    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
    $stmt->execute(['admin']);
    $exists = $stmt->fetchColumn();

    if (!$exists) {
        $stmt = $pdo->prepare("
            INSERT INTO users (ustp_id, username, fullname, password, email, cellno, role)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            696969,
            'admin',
            'admin',
            'admin123',
            'admin@gmail.com',
            '0000',
            'admin'
        ]);
    }


} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}