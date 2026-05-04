<?php
$host = 'localhost';
$dbname = 'healthcare_db';
$username = 'root';
$password = '';

$pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Add role column if not exists
try {
    $pdo->exec("ALTER TABLE users ADD COLUMN role ENUM('user','admin') DEFAULT 'user' AFTER password");
} catch (PDOException $e) {
    // Column already exists
}

echo "Database fixed! Role column added.";
?>

