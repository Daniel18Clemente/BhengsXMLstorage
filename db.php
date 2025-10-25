<?php
$host = 'localhost';
$db = 'bhengs_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

try {
    // Connect to MySQL without selecting a DB
    $pdo = new PDO("mysql:host=$host;charset=$charset", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    // Create DB if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET $charset COLLATE utf8mb4_general_ci");

    // Use the DB
    $pdo->exec("USE `$db`");

    // Create users table if not exists
   $pdo->exec("
    CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role VARCHAR(50) DEFAULT 'user',
        verification_token VARCHAR(255) DEFAULT NULL,
        is_verified TINYINT(1) DEFAULT 0
    )
");


    // Check if admin user exists, if not create it
    $adminEmail = 'admin@example.com';
    $adminPassword = 'admin123'; 

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
    $stmt->execute([$adminEmail]);
    if ($stmt->fetchColumn() == 0) {
        $hashed = password_hash($adminPassword, PASSWORD_DEFAULT);
        $insert = $pdo->prepare("INSERT INTO users (email, password, role, is_verified) VALUES (?, ?, 'admin', 1)");
$insert->execute([$adminEmail, $hashed]);

    }

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
