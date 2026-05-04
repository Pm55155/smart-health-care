<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Chat - Smart Health</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #eef5ff 0%, #dbe9ff 100%); }
        #chatbox { height: 420px; overflow-y: auto; background: #f8fbff; border-radius: 20px; padding: 20px; border: 1px solid rgba(11,61,145,0.12); }
        .message { margin: 12px 0; padding: 14px 18px; border-radius: 18px; max-width: 80%; line-height: 1.5; }
        .user { background: #0b3d91; color: white; margin-left: auto; }
        .doctor { background: #ffffff; color: #0b3d91; margin-right: auto; border: 1px solid rgba(11,61,145,0.12); }
        .card { border-radius: 24px; }
    </style>
</head>
<body class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-lg border-0">
                    <div class="card-header bg-white border-bottom-0">
                        <h5 class="mb-0 text-primary"><i class="fas fa-comments"></i> Live Chat with Doctor</h5>
                    </div>
                    <div id="chatbox" class="p-3">
                        <?php
                        include 'db.php';
                        if (!isset($_SESSION['user_id'])) {
                            header('Location: login.php');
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
                    </div>
                    <div class="card-body bg-white">
                        <div class="input-group rounded-pill overflow-hidden shadow-sm">
                            <input type="text" id="messageInput" class="form-control border-0" placeholder="Type your message...">
                            <button class="btn btn-primary px-4" onclick="sendMessage()"><i class="fas fa-paper-plane"></i></button>
                        </div>
                    </div>
                </div>
                <a href="dashboard.php" class="btn btn-outline-primary mt-4 w-100">Back to Dashboard</a>
            </div>
        </div>
    </div>
    <script>
        function sendMessage() {
            const input = document.getElementById('messageInput');
            const text = input.value.trim();
            if (!text) return;

            fetch('send_message.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'message=' + encodeURIComponent(text)
            })
            .then(response => response.text())
            .then(() => {
                input.value = '';
                loadMessages();
                // Simulate doctor response
                setTimeout(() => {
                    const responses = [
                        'Thank you for that information.',
                        'I recommend resting and staying hydrated.',
                        'Please book an appointment for further checkup.',
                        'That sounds concerning. Schedule a visit soon.',
                        'Take paracetamol for fever and monitor symptoms.'
                    ];
                    const response = responses[Math.floor(Math.random() * responses.length)];
                    fetch('send_message.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: 'message=' + encodeURIComponent(response) + '&sender=doctor'
                    })
                    .then(() => loadMessages());
                }, 1200);
            });
        }

        function loadMessages() {
            fetch('load_messages.php')
            .then(response => response.text())
            .then(html => {
                document.getElementById('chatbox').innerHTML = html;
                document.getElementById('chatbox').scrollTop = document.getElementById('chatbox').scrollHeight;
            });
        }

        document.getElementById('messageInput').addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                sendMessage();
            }
        });

        // Load messages on page load
        loadMessages();
    </script>
</body>
</html>
