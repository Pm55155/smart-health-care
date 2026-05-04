<?php
$host = 'localhost';
$dbname = 'healthcare_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname");
}

$pdo->exec("USE $dbname");

// Ensure required tables exist in the database.
$pdo->exec("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE,
    email VARCHAR(100),
    password VARCHAR(255),
    role ENUM('user','admin') DEFAULT 'user',
    email_verified TINYINT DEFAULT 0,
    verification_token VARCHAR(255),
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Add missing columns if they don't exist (for backward compatibility)
try {
    $pdo->exec("ALTER TABLE users ADD COLUMN role ENUM('user','admin') DEFAULT 'user' AFTER password");
} catch (PDOException $e) {
    // Column already exists
}

try {
    $pdo->exec("ALTER TABLE users ADD COLUMN email_verified TINYINT DEFAULT 0");
} catch (PDOException $e) {
    // Column already exists
}

try {
    $pdo->exec("ALTER TABLE users ADD COLUMN verification_token VARCHAR(255)");
} catch (PDOException $e) {
    // Column already exists
}

try {
    $pdo->exec("ALTER TABLE users ADD COLUMN phone VARCHAR(20)");
} catch (PDOException $e) {
    // Column already exists
}

$pdo->exec("CREATE TABLE IF NOT EXISTS diagnoses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    symptoms TEXT,
    disease VARCHAR(100),
    probability INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    specialist VARCHAR(100),
    date_time DATETIME,
    status ENUM('booked', 'completed', 'cancelled') DEFAULT 'booked',
    FOREIGN KEY (user_id) REFERENCES users(id)
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    message TEXT,
    sender ENUM('user', 'doctor') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_id INT,
    amount DECIMAL(10,2),
    status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    payment_method VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id)
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS specialists (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    specialty VARCHAR(100),
    phone VARCHAR(20),
    email VARCHAR(100),
    availability TEXT
)");

// Insert default specialists if not exists
$pdo->exec("INSERT IGNORE INTO specialists (id, name, specialty, phone, email, availability) VALUES
(1, 'Dr. John Smith', 'General Physician', '(555) 123-4567', 'john.smith@healthcare.com', 'Mon-Fri 9AM-5PM'),
(2, 'Dr. Sarah Johnson', 'Pulmonologist', '(555) 234-5678', 'sarah.johnson@healthcare.com', 'Tue-Thu 10AM-6PM'),
(3, 'Dr. Michael Brown', 'Neurologist', '(555) 345-6789', 'michael.brown@healthcare.com', 'Mon-Wed-Fri 8AM-4PM'),
(4, 'Dr. Emily Davis', 'Cardiologist', '(555) 456-7890', 'emily.davis@healthcare.com', 'Mon-Thu 9AM-5PM')");

// Insert default admin if not exists
try {
    $admin_hash = password_hash('admin123', PASSWORD_DEFAULT);
    $pdo->exec("INSERT IGNORE INTO users (username, email, password, role) VALUES ('admin', 'admin@healthcare.com', '$admin_hash', 'admin')");
} catch (PDOException $e) {
    // Admin already exists or table issue, continue
}

function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

session_start();
?>

