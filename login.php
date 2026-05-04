<?php
require 'db.php';

if (isset($_SESSION['user_id'])) {
    // If already logged in, redirect to appropriate dashboard
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        header('Location: admin.php');
    } else {
        header('Location: dashboard.php');
    }
    exit;
}

$error = '';
$loginType = $_GET['login'] ?? 'user'; // Determine if user or admin login

if ($_POST) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? OR email = ?');
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Check if email is verified
            if (!$user['email_verified'] && $loginType === 'user') {
                $error = 'Your email has not been verified yet. Please wait for admin verification.';
            } else if ($loginType === 'admin' && $user['role'] !== 'admin') {
                $error = 'This is not an admin account. Please use User Login.';
            } else if ($loginType === 'user' && $user['role'] === 'admin') {
                $error = 'Admin accounts must use Admin Login.';
            } else {
                // Valid login - set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'] ?? 'user';
                
                // Redirect based on role
                if ($user['role'] === 'admin') {
                    header('Location: admin.php');
                } else {
                    header('Location: dashboard.php');
                }
                exit;
            }
        } else {
            $error = 'Invalid username/email or password.';
        }
    } else {
        $error = 'Please fill in all fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Smart Health Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #eef5ff 0%, #dbe9ff 100%); }
        .login-card { border-radius: 24px; box-shadow: 0 25px 50px rgba(11,61,145,0.12); }
        .btn-primary { background: #0b3d91; border: none; }
        .nav-tabs .nav-link { color: #0b3d91; font-weight: 600; }
        .nav-tabs .nav-link.active { background: #0b3d91; color: white; }
        .admin-alert { background: #fff3cd; border: 2px solid #ffc107; border-radius: 12px; }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card login-card">
                    <div class="card-body p-5">
                        <h3 class="text-center mb-4"><i class="fas fa-heartbeat text-primary me-2"></i>Smart Health Care</h3>
                        
                        <!-- Tabs for User/Admin Login -->
                        <ul class="nav nav-tabs mb-4" id="loginTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="user-tab" data-bs-toggle="tab" data-bs-target="#user-login" type="button" role="tab">
                                    <i class="fas fa-user me-2"></i>User Login
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="admin-tab" data-bs-toggle="tab" data-bs-target="#admin-login" type="button" role="tab">
                                    <i class="fas fa-shield-alt me-2"></i>Admin Login
                                </button>
                            </li>
                        </ul>

                        <!-- Tab Content -->
                        <div class="tab-content" id="loginTabContent">
                            <!-- User Login Tab -->
                            <div class="tab-pane fade show active" id="user-login" role="tabpanel">
                                <?php if ($error && !isset($_GET['admin'])): ?>
                                    <div class="alert alert-danger"><?=htmlspecialchars($error)?></div>
                                <?php endif; ?>
                                <form method="POST" action="?login=user">
                                    <div class="mb-3">
                                        <label class="form-label"><i class="fas fa-user me-2"></i>Username or Email</label>
                                        <input type="text" name="username" class="form-control" placeholder="Enter username or email" value="<?=htmlspecialchars($_POST['username'] ?? '')?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label"><i class="fas fa-lock me-2"></i>Password</label>
                                        <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100 mb-3">Login</button>
                                    <a href="register.php" class="d-block text-center mb-2">Don't have an account? Register</a>
                                    <a href="reset.php" class="d-block text-center text-decoration-none text-muted small">Reset System</a>
                                </form>
                            </div>

                            <!-- Admin Login Tab -->
                            <div class="tab-pane fade" id="admin-login" role="tabpanel">
                                <div class="admin-alert mb-3 p-3">
                                    <small><i class="fas fa-info-circle me-2"></i><strong>Admin Only:</strong> Use your admin credentials to access the admin panel and view all user data.</small>
                                </div>
                                <?php if ($error && isset($_GET['admin'])): ?>
                                    <div class="alert alert-danger"><?=htmlspecialchars($error)?></div>
                                <?php endif; ?>
                                <form method="POST" action="?login=admin">
                                    <div class="mb-3">
                                        <label class="form-label"><i class="fas fa-user-shield me-2"></i>Admin Username</label>
                                        <input type="text" name="username" class="form-control" placeholder="Enter admin username" value="<?=htmlspecialchars($_POST['username'] ?? '')?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label"><i class="fas fa-lock me-2"></i>Admin Password</label>
                                        <input type="password" name="password" class="form-control" placeholder="Enter admin password" required>
                                    </div>
                                    <button type="submit" class="btn btn-warning w-100 mb-3"><i class="fas fa-key me-2"></i>Admin Login</button>
                                    <div class="alert alert-info" style="font-size: 0.85em;">
                                        <strong>Demo Admin Credentials:</strong><br>
                                        Username: <code>admin</code><br>
                                        Password: <code>admin123</code>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
