<?php
include 'db.php';
if (!isset($_SESSION['user_id'])) {
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT message, sender FROM messages WHERE user_id = ? ORDER BY created_at ASC");
$stmt->execute([$user_id]);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($messages)) {
    echo '<div class="message doctor">Hello! How can I help you today?</div>';
} else {
    foreach ($messages as $msg) {
        $class = $msg['sender'] == 'user' ? 'user' : 'doctor';
        echo '<div class="message ' . $class . '">' . htmlspecialchars($msg['message']) . '</div>';
    }
}
?>