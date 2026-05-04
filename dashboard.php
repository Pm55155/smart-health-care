<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$user_id = $_SESSION['user_id'];

// Fetch history
$stmt = $pdo->prepare("SELECT * FROM diagnoses WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$user_id]);
$history = $stmt->fetchAll();

// Set default username if not set
$username = $_SESSION['username'] ?? 'Patient';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🏥 Smart Health Portal - Complete Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        body {
            background: linear-gradient(135deg, #2196f3 0%, #42a5f5 50%, #90caf9 100%);
            font-family: 'Segoe UI', sans-serif;
            padding-top: 100px;
            min-height: 100vh;
            color: #ffffff;
            position: relative;
        }
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background: url('https://images.unsplash.com/photo-1559839734-2b71ea197ec2?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
            opacity: 0.12;
            z-index: -1;
        }
        .navbar {
            background: linear-gradient(135deg, #0b3d91 0%, #1f6ab7 100%)!important;
            backdrop-filter: blur(20px);
            box-shadow: 0 4px 20px rgba(11,61,145,0.25);
        }
        .tab-pane iframe {
            width: 100%; 
            height: 650px; 
            border-radius: 20px; 
            border: none; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            transition: transform 0.3s;
        }
        .tab-pane iframe:hover { transform: scale(1.02); }
        .nav-tabs .nav-link {
            border: none;
            border-radius: 20px 20px 0 0;
            margin: 0 5px;
            font-weight: 600;
            color: #666;
        }
        .nav-tabs .nav-link.active {
            background: linear-gradient(135deg, #0b3d91, #1f6ab7) !important;
            color: white !important;
            box-shadow: 0 5px 15px rgba(11,61,145,0.25);
        }
        .hero-welcome {
            background: linear-gradient(180deg, rgba(11,61,145,0.95), rgba(15,86,173,0.80)), url('https://images.unsplash.com/photo-1532938911079-1b06ac7ceec7?auto=format&fit=crop&w=1400&q=80');
            background-size: cover;
            background-position: center;
            color: #ffffff;
            backdrop-filter: blur(2px);
            border-radius: 25px;
            padding: 40px;
            margin-bottom: 30px;
            border: 1px solid rgba(255,255,255,0.18);
        }
        .feature-card {
            background: rgba(255,255,255,0.95);
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            transition: all 0.3s;
            height: 100%;
        }
        .feature-card:hover { transform: translateY(-10px); box-shadow: 0 25px 50px rgba(0,0,0,0.2); }
    </style>
</head>
<body>
    <!-- Premium Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold fs-2" href="#">
                <i class="fas fa-heartbeat text-danger me-2"></i>Smart Health Portal
            </a>
            <div class="navbar-nav ms-auto align-items-center">
                <span class="nav-link text-white me-3 fs-6">
                    👋 Welcome, <?php echo htmlspecialchars($username); ?>
                </span>
                <a href="logout.php" class="btn btn-outline-light px-4">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-5">
        <!-- Hero Welcome Section -->
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="hero-welcome text-center text-white">
                    <h1 class="display-5 fw-bold mb-3">
                        <i class="fas fa-hospital-user me-3"></i>
                        Complete Health Dashboard
                    </h1>
                    <p class="lead mb-0 opacity-90">
                        All your health features in one place. No more page navigation needed!
                    </p>
                </div>
            </div>
        </div>

        <!-- Feature Quick Access Cards -->
        <div class="row g-4 mb-5">
            <div class="col-lg-3 col-md-6">
                <div class="feature-card text-center">
                    <i class="fas fa-diagnoses fa-3x text-primary mb-3"></i>
                    <h5>AI Diagnosis</h5>
                    <p class="text-muted">Symptom checker with 95% accuracy</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="feature-card text-center">
                    <i class="fas fa-comments fa-3x text-success mb-3"></i>
                    <h5>Live Chat</h5>
                    <p class="text-muted">24/7 doctor responses</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="feature-card text-center">
                    <i class="fas fa-calendar-check fa-3x text-info mb-3"></i>
                    <h5>Appointments</h5>
                    <p class="text-muted">Book with any specialist</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="feature-card text-center">
                    <i class="fas fa-credit-card fa-3x text-warning mb-3"></i>
                    <h5>Secure Payment</h5>
                    <p class="text-muted">Stripe verified payments</p>
                </div>
            </div>
        </div>

        <!-- Main Functionality Tabs -->
        <div class="row">
            <div class="col-12">
                <ul class="nav nav-tabs nav-fill mb-4 justify-content-center" id="mainTabs" role="tablist">
                    <li class="nav-item"><a class="nav-link active" href="#diagnosis" data-bs-toggle="tab" role="tab">🔬 AI Diagnosis</a></li>
                    <li class="nav-item"><a class="nav-link" href="#livechat" data-bs-toggle="tab" role="tab">💬 Live Chat</a></li>
                    <li class="nav-item"><a class="nav-link" href="#appointments" data-bs-toggle="tab" role="tab">📅 Appointments</a></li>
                    <li class="nav-item"><a class="nav-link" href="#payments" data-bs-toggle="tab" role="tab">💳 Payments</a></li>
                    <li class="nav-item"><a class="nav-link" href="#history" data-bs-toggle="tab" role="tab">📊 History</a></li>
                    <li class="nav-item"><a class="nav-link" href="#medical" data-bs-toggle="tab" role="tab">🏥 Medical Records</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tips" data-bs-toggle="tab" role="tab">💡 Health Tips</a></li>
                </ul>

                <div class="tab-content" style="min-height: 700px;">
                    <!-- AI Diagnosis Tab -->
                    <div class="tab-pane fade show active p-4" id="diagnosis" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <iframe src="diagnose_content.php" frameborder="0"></iframe>
                            </div>
                            <div class="col-md-6">
                                <iframe src="result.php" frameborder="0"></iframe>
                            </div>
                        </div>
                    </div>

                    <!-- Live Chat Tab -->
                    <div class="tab-pane fade p-4" id="livechat" role="tabpanel">
                        <iframe src="chat.php" frameborder="0"></iframe>
                    </div>

                    <!-- Appointments Tab -->
                    <div class="tab-pane fade p-4" id="appointments" role="tabpanel">
                        <iframe src="appointments_content.php" frameborder="0"></iframe>
                    </div>

                    <!-- Payments Tab -->
                    <div class="tab-pane fade p-4" id="payments" role="tabpanel">
                        <iframe src="payment_content.php" frameborder="0"></iframe>
                    </div>

                    <!-- History Tab -->
                    <div class="tab-pane fade p-4" id="history" role="tabpanel">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="card shadow-lg">
                                    <div class="card-header bg-primary text-white">
                                        <h5><i class="fas fa-history me-2"></i>Diagnosis History</h5>
                                    </div>
                                    <div class="card-body">
                                        <?php if (empty($history)): ?>
                                            <div class="text-center py-5">
                                                <i class="fas fa-clipboard-list fa-4x text-muted mb-3"></i>
                                                <h6 class="text-muted">No diagnoses yet</h6>
                                                <p class="text-muted">Start your first diagnosis above!</p>
                                            </div>
                                        <?php else: ?>
                                            <?php foreach ($history as $diag): ?>
                                                <div class="card mb-3">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between align-items-start">
                                                            <div>
                                                                <h6 class="fw-bold"><?php echo htmlspecialchars($diag['disease']); ?></h6>
                                                                <small class="badge bg-success"><?php echo $diag['probability']; ?>% Confidence</small>
                                                            </div>
                                                            <small class="text-muted"><?php echo date('M j, Y H:i', strtotime($diag['created_at'])); ?></small>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card shadow-lg">
                                    <div class="card-header bg-info text-white">
                                        <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Quick Stats</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Total Diagnoses:</span>
                                            <strong><?php echo count($history); ?></strong>
                                        </div>
                                        <hr>
                                        <div class="text-center">
                                            <a href="#" class="btn btn-outline-primary w-100">View All Records</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Medical Records Tab -->
                    <div class="tab-pane fade p-4" id="medical" role="tabpanel">
                        <iframe src="medical_history.php" frameborder="0"></iframe>
                    </div>

                    <!-- Health Tips Tab -->
                    <div class="tab-pane fade p-4" id="tips" role="tabpanel">
                        <iframe src="health_tips.php" frameborder="0"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
