<?php
require 'db.php';

if (!is_admin()) {
    header('Location: login.php');
    exit;
}

// Handle email verification
$verify_message = '';
if (isset($_POST['verify_user']) && isset($_POST['user_id'])) {
    $user_id = intval($_POST['user_id']);
    $stmt = $pdo->prepare("UPDATE users SET email_verified = 1 WHERE id = ?");
    $stmt->execute([$user_id]);
    $verify_message = 'User email verified successfully!';
}

// Get filter parameters
$search = $_GET['search'] ?? '';
$filter_role = $_GET['role'] ?? 'all';

// Fetch users with search and filter
$query = "SELECT * FROM users WHERE 1=1";
$params = [];

if ($search) {
    $query .= " AND (username LIKE ? OR email LIKE ?)";
    $params = ["%$search%", "%$search%"];
}

if ($filter_role !== 'all') {
    $query .= " AND role = ?";
    $params[] = $filter_role;
}

$query .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$users = $stmt->fetchAll();

// Fetch user diagnoses
$stmt = $pdo->query("SELECT d.*, u.username FROM diagnoses d JOIN users u ON d.user_id = u.id ORDER BY d.created_at DESC LIMIT 20");
$diagnoses = $stmt->fetchAll();

// Fetch user chat messages
$stmt = $pdo->query("SELECT m.*, u.username FROM messages m JOIN users u ON m.user_id = u.id ORDER BY m.created_at DESC LIMIT 20");
$messages = $stmt->fetchAll();

// Fetch appointments
$stmt = $pdo->query("SELECT a.*, u.username FROM appointments a JOIN users u ON a.user_id = u.id ORDER BY a.date_time DESC LIMIT 50");
$appointments = $stmt->fetchAll();

// Fetch payments
$stmt = $pdo->query("SELECT p.*, a.specialist, u.username FROM payments p JOIN appointments a ON p.appointment_id = a.id JOIN users u ON a.user_id = u.id ORDER BY p.created_at DESC LIMIT 20");
$payments = $stmt->fetchAll();

// Fetch stats
$stmt = $pdo->query("SELECT COUNT(*) as total_diagnoses FROM diagnoses");
$total_diagnoses = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) as total_payments FROM payments");
$total_payments = $stmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Smart Health Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="theme.css" rel="stylesheet">
    <style>
        /* Admin specific styles */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1974&q=80');
            background-size: cover;
            background-position: center;
            opacity: 0.08;
            z-index: -1;
        }

        .table-light thead th { 
            text-align: center;
        }

        .table-light thead th::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--success), var(--accent));
        }

        .stats-card i { 
            color: var(--primary) !important; 
        }

        .badge:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container-fluid">
            <div class="d-flex align-items-center">
                <button class="navbar-toggler me-2 d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminOffcanvas" aria-controls="adminOffcanvas">
                    <i class="fas fa-ellipsis-v"></i>
                </button>
                <span class="navbar-brand"><i class="fas fa-shield-alt text-warning me-2"></i>Admin Panel</span>
            </div>
            <div class="ms-auto d-flex align-items-center">
                <span class="text-light me-3"><i class="fas fa-user-shield me-2"></i><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="logout.php" class="btn btn-outline-warning btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Options Offcanvas -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="adminOffcanvas" aria-labelledby="adminOffcanvasLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="adminOffcanvasLabel"><i class="fas fa-cogs me-2"></i>Admin Options</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <ul class="list-unstyled">
                <li><a href="#" class="text-decoration-none d-block py-2"><i class="fas fa-database me-2"></i>System Stats</a></li>
                <li><a href="#" class="text-decoration-none d-block py-2"><i class="fas fa-users-cog me-2"></i>Manage Roles</a></li>
                <li><a href="fix_db.php" class="text-decoration-none d-block py-2"><i class="fas fa-tools me-2"></i>DB Reset</a></li>
                <li><a href="#" class="text-decoration-none d-block py-2"><i class="fas fa-chart-line me-2"></i>Analytics</a></li>
                <li><hr class="my-3"></li>
                <li><a href="logout.php" class="text-decoration-none d-block py-2 text-danger"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
            </ul>
        </div>
    </div>

    <div class="container py-5">
        <!-- Header removed as requested -->

        <?php if ($verify_message): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($verify_message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Statistics Cards & Navigation Buttons -->
        <div class="row mb-5">
            <!-- Stats Cards -->
            <div class="col-lg-2 col-md-3 col-sm-6 mb-3">
                <div class="card stats-card text-center p-4 h-100">
                    <i class="fas fa-users fa-3x text-info mb-3"></i>
                    <h3 class="fw-bold"><?php echo count($users); ?></h3>
                    <p class="mb-0 text-muted fs-6">Total Users</p>
                </div>
            </div>
            <div class="col-lg-2 col-md-3 col-sm-6 mb-3">
                <div class="card stats-card text-center p-4 h-100">
                    <i class="fas fa-user-shield fa-3x text-warning mb-3"></i>
                    <h3 class="fw-bold"><?php $admin_count = count(array_filter($users, fn($u) => $u['role'] === 'admin')); echo $admin_count; ?></h3>
                    <p class="mb-0 text-muted fs-6">Admin Users</p>
                </div>
            </div>
            <div class="col-lg-2 col-md-3 col-sm-6 mb-3">
                <div class="card stats-card text-center p-4 h-100">
                    <i class="fas fa-calendar-check fa-3x text-primary mb-3"></i>
                    <h3 class="fw-bold"><?php echo count($appointments); ?></h3>
                    <p class="mb-0 text-muted fs-6">Appointments</p>
                </div>
            </div>
            <div class="col-lg-2 col-md-3 col-sm-6 mb-3">
                <div class="card stats-card text-center p-4 h-100">
                    <i class="fas fa-notes-medical fa-3x text-success mb-3"></i>
                    <h3 class="fw-bold"><?php echo $total_diagnoses; ?></h3>
                    <p class="mb-0 text-muted fs-6">Diagnoses</p>
                </div>
            </div>
            <div class="col-lg-2 col-md-3 col-sm-6 mb-3">
                <div class="card stats-card text-center p-4 h-100">
                    <i class="fas fa-credit-card fa-3x text-danger mb-3"></i>
                    <h3 class="fw-bold"><?php echo $total_payments; ?></h3>
                    <p class="mb-0 text-muted fs-6">Payments</p>
                </div>
            </div>
            <!-- Pending Email Verifications Button -->
            <div class="col-lg-2 col-md-6 col-sm-12 mb-3">
                <div class="card stats-card text-center p-4 h-100 d-flex align-items-center justify-content-center">
                    <button class="btn btn-outline-primary btn-lg w-100 h-100 p-3 rounded-4 border-0 shadow" onclick="showPendingVerifications()">
                        <i class="fas fa-envelope fa-2x mb-3 d-block"></i>
                        <h5 class="fw-bold mb-0">Pending Email<br>Verifications</h5>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Pending Verifications Modal (Hidden by default) -->
        <div class="modal fade" id="pendingVerificationsModal" tabindex="-1">
            <div class="modal-dialog modal-xl">
                <div class="modal-content rounded-4 shadow-lg">
                    <div class="modal-header bg-gradient border-0 rounded-top-4 text-white">
                        <h5 class="modal-title mb-0">
                            <i class="fas fa-envelope me-2"></i>Pending Email Verifications
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <?php 
                        $stmt = $pdo->query("SELECT * FROM users WHERE email_verified = 0 ORDER BY created_at DESC");
                        $unverified = $stmt->fetchAll();
                        ?>
                        <?php if (empty($unverified)): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                                <h5 class="text-success">All users verified!</h5>
                                <p class="text-muted">No pending email verifications.</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-light table-striped rounded">
                                    <thead>
                                        <tr>
                                            <th>Username</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Registered</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($unverified as $user): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($user['username']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                                            <td><small><?php echo htmlspecialchars($user['phone'] ?? 'Not provided'); ?></small></td>
                                            <td><small><?php echo date('Y-m-d H:i', strtotime($user['created_at'])); ?></small></td>
                                            <td>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                    <button type="submit" name="verify_user" class="btn btn-sm btn-success">
                                                        <i class="fas fa-check me-1"></i>Verify
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>



        <!-- User Management Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card p-4">
                    <h4 class="mb-4"><i class="fas fa-users text-info me-2"></i>User Management</h4>
                    
                    <!-- Search and Filter -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <form method="GET" class="d-flex gap-2">
                                <input type="text" name="search" class="form-control" placeholder="Search by username or email..." value="<?php echo htmlspecialchars($search); ?>">
                                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
                                <?php if ($search): ?>
                                    <a href="admin.php" class="btn btn-secondary">Clear</a>
                                <?php endif; ?>
                            </form>
                        </div>
                        <div class="col-md-3">
                            <form method="GET" class="d-flex gap-2">
                                <select name="role" class="form-select" onchange="this.form.submit();">
                                    <option value="all">All Roles</option>
                                    <option value="user" <?php echo $filter_role === 'user' ? 'selected' : ''; ?>>Users</option>
                                    <option value="admin" <?php echo $filter_role === 'admin' ? 'selected' : ''; ?>>Admins</option>
                                </select>
                            </form>
                        </div>
                    </div>

                    <!-- Users Table -->
                    <div class="table-responsive">
                        <table class="table table-light table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Verified</th>
                                    <th>Joined</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($users)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">No users found</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td><small>#<?php echo $user['id']; ?></small></td>
                                        <td><strong><?php echo htmlspecialchars($user['username']); ?></strong></td>
                                        <td><small><?php echo htmlspecialchars($user['email']); ?></small></td>
                                        <td>
                                            <span class="badge bg-<?php echo $user['role'] === 'admin' ? 'warning' : 'info'; ?>">
                                                <i class="fas fa-<?php echo $user['role'] === 'admin' ? 'shield-alt' : 'user'; ?> me-1"></i><?php echo ucfirst($user['role']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($user['email_verified']): ?>
                                                <span class="badge bg-success"><i class="fas fa-check me-1"></i>Verified</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger"><i class="fas fa-times me-1"></i>Pending</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><small><?php echo date('Y-m-d H:i', strtotime($user['created_at'])); ?></small></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Diagnoses Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card p-4">
                    <h4 class="mb-4"><i class="fas fa-diagnoses text-success me-2"></i>Recent Diagnoses</h4>
                    <div class="table-responsive">
                        <table class="table table-light table-striped">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Disease</th>
                                    <th>Symptoms</th>
                                    <th>Probability</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($diagnoses)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">No diagnoses yet</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($diagnoses as $diag): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($diag['username']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($diag['disease']); ?></td>
                                        <td><small><?php echo htmlspecialchars(substr($diag['symptoms'], 0, 30)); ?>...</small></td>
                                        <td><span class="badge bg-success"><?php echo $diag['probability']; ?>%</span></td>
                                        <td><small><?php echo date('Y-m-d H:i', strtotime($diag['created_at'])); ?></small></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Appointments Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card p-4">
                    <h4 class="mb-4"><i class="fas fa-calendar-check text-primary me-2"></i>Recent Appointments</h4>
                    <div class="table-responsive">
                        <table class="table table-light table-striped">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Specialist</th>
                                    <th>Date/Time</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($appointments)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">No appointments yet</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach (array_slice($appointments, 0, 20) as $appt): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($appt['username']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($appt['specialist']); ?></td>
                                        <td><small><?php echo date('Y-m-d H:i', strtotime($appt['date_time'])); ?></small></td>
                                        <td>
                                            <span class="badge bg-<?php echo isset($appt['status']) && $appt['status'] === 'completed' ? 'success' : 'warning'; ?>">
                                                <?php echo isset($appt['status']) ? ucfirst($appt['status']) : 'Pending'; ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Messages Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card p-4">
                    <h4 class="mb-4"><i class="fas fa-comments text-warning me-2"></i>Recent Chat Messages</h4>
                    <div class="table-responsive">
                        <table class="table table-light table-striped">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Message</th>
                                    <th>Type</th>
                                    <th>Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($messages)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">No messages yet</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($messages as $msg): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($msg['username']); ?></strong></td>
                                        <td><small><?php echo htmlspecialchars(substr($msg['message'], 0, 50)); ?>...</small></td>
                                        <td>
                                            <span class="badge bg-<?php echo $msg['sender'] === 'user' ? 'info' : 'warning'; ?>">
                                                <?php echo ucfirst($msg['sender']); ?>
                                            </span>
                                        </td>
                                        <td><small><?php echo date('Y-m-d H:i', strtotime($msg['created_at'])); ?></small></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payments Section -->
        <div class="row">
            <div class="col-12">
                <div class="card p-4">
                    <h4 class="mb-4"><i class="fas fa-credit-card text-danger me-2"></i>Payment Transactions</h4>
                    <div class="table-responsive">
                        <table class="table table-light table-striped">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Specialist</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($payments)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">No payments yet</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($payments as $pay): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($pay['username']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($pay['specialist']); ?></td>
                                        <td><strong>$<?php echo number_format($pay['amount'], 2); ?></strong></td>
                                        <td>
                                            <span class="badge bg-<?php echo $pay['status'] === 'completed' ? 'success' : ($pay['status'] === 'pending' ? 'warning' : 'danger'); ?>">
                                                <?php echo ucfirst($pay['status']); ?>
                                            </span>
                                        </td>
                                        <td><small><?php echo date('Y-m-d H:i', strtotime($pay['created_at'])); ?></small></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showPendingVerifications() {
            const modal = new bootstrap.Modal(document.getElementById('pendingVerificationsModal'));
            modal.show();
        }
    </script>
</body>
</html>

