<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
    $pdo->exec('TRUNCATE TABLE diagnoses');
    $pdo->exec('TRUNCATE TABLE appointments');
    $pdo->exec('TRUNCATE TABLE users');
    $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
    session_destroy();
    header('Location: register.php?reset=1');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset System - Smart Health</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #eef5ff 0%, #dbe9ff 100%); }
        .card { border-radius: 24px; box-shadow: 0 25px 50px rgba(11,61,145,0.12); }
        .btn-danger { background: #d62828; border: none; }
    </style>
</head>
<body class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg">
                    <div class="card-body p-5 text-center">
                        <h2 class="mb-4 text-primary"><i class="fas fa-sync-alt"></i> Reset Application</h2>
                        <p class="lead text-muted mb-4">This will remove all user registration and appointment data and restart the app cleanly.</p>
                        <form method="POST">
                            <button type="submit" class="btn btn-danger btn-lg w-100">Erase all data and restart</button>
                        </form>
                        <a href="login.php" class="btn btn-outline-primary w-100 mt-3">Back to Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/all.min.js"></script>
</body>
</html>
