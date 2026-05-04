<?php
require 'db.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$success = '';
if (isset($_GET['reset'])) {
    $success = 'System reset complete. Please register a new account.';
}

if ($_POST) {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $phone = trim($_POST['phone'] ?? '');

    if (!$username || !$email || !$password || !$confirm_password) {
        $error = 'Please fill in all fields.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            $error = 'Username or email already exists.';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $verificationToken = bin2hex(random_bytes(32));
            
            $stmt = $pdo->prepare('INSERT INTO users (username, email, password, phone, role, verification_token, email_verified) VALUES (?, ?, ?, ?, "user", ?, 0)'); 
            $stmt->execute([$username, $email, $hashedPassword, $phone, $verificationToken]);
            
            $success = 'Registration successful! Your email verification token has been generated. You can login after admin verifies your account.';
            $_POST = [];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Smart Health Care</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="theme.css" rel="stylesheet">
    <style>
        /* Register specific */
        .login-card { box-shadow: 0 25px 50px rgba(0,188,212,0.15); }
        .btn-primary { background: var(--primary); }
    </style>
</head>
<body class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg">
                    <div class="card-body p-5">
                        <h3 class="text-center mb-4">Create Account</h3>
                        <?php if ($success): ?>
                            <div class="alert alert-success"><?=htmlspecialchars($success)?></div>
                        <?php endif; ?>
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?=htmlspecialchars($error)?></div>
                        <?php endif; ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-user me-2"></i>Username</label>
                                <input type="text" name="username" class="form-control" placeholder="Choose a username" value="<?=htmlspecialchars($_POST['username'] ?? '')?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-envelope me-2"></i>Email</label>
                                <input type="email" name="email" class="form-control" placeholder="Your email address" value="<?=htmlspecialchars($_POST['email'] ?? '')?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-phone me-2"></i>Phone (Optional)</label>
                                <input type="tel" name="phone" class="form-control" placeholder="Your phone number" value="<?=htmlspecialchars($_POST['phone'] ?? '')?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-lock me-2"></i>Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Minimum 6 characters" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-lock me-2"></i>Confirm Password</label>
                                <input type="password" name="confirm_password" class="form-control" placeholder="Re-enter password" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Register & Verify Email</button>
                            <a href="login.php" class="d-block text-center mt-3">Already have account? Login</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
