<?php
include 'db.php';
if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit;
}

$user_id = $_SESSION['user_id'];
$message = trim($_POST['message'] ?? '');
$sender = $_POST['sender'] ?? 'user';

if (empty($message)) {
    http_response_code(400);
    exit;
}

$stmt = $pdo->prepare("INSERT INTO messages (user_id, message, sender) VALUES (?, ?, ?)");
$stmt->execute([$user_id, $message, $sender]);

echo 'OK';
?>