<?php require 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Health Care System - Amazing Health Assistant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="theme.css" rel="stylesheet">
    <style>
        /* Index specific styles */
        .hero { 
            background: #0f172a !important;
            background-size: cover;
        }
        .symptom-item { background: rgba(0,188,212,0.1); }
        .btn-primary { background: var(--primary); }
        .diagnosis-card { background: var(--accent); }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark position-fixed top-0 w-100" style="background: #7c3aed !important; z-index: 9999; backdrop-filter: blur(20px);">
        <div class="container">
            <a class="navbar-brand fw-bold fs-2" href="dashboard.php"><i class="fas fa-heartbeat me-3 text-danger"></i>🏥 Smart Health Portal</a>
            <div class="navbar-nav ms-auto">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if (is_admin()): ?>
                        <a class="nav-link me-3" href="admin.php"><i class="fas fa-crown"></i> Admin</a>
                    <?php endif; ?>
                    <a class="nav-link me-3" href="dashboard.php">Dashboard</a>
                    <a class="nav-link" href="logout.php">Logout</a>
                <?php else: ?>
                    <a class="nav-link me-3" href="login.php">Login</a>
                    <a class="nav-link" href="register.php">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <style>
        iframe { min-height: 600px; }
        .nav-tabs .nav-link { border-radius: 15px 15px 0 0 !important; font-weight: bold; }
        .nav-tabs .nav-link.active { background: linear-gradient(45deg, #667eea, #764ba2); border-color: transparent; color: white !important; }
    </style>

    <section id="home" class="hero">
        <div class="container">
            <h1 class="display-3 fw-bold mb-4 floating"><i class="fas fa-stethoscope"></i> Your Personal Health Assistant</h1>
            <p class="lead mb-5">AI-Powered Symptom Checker • Instant Diagnosis • Expert Recommendations</p>
            <a href="#diagnose" class="btn btn-primary btn-lg"><i class="fas fa-search me-2"></i>Start Diagnosis</a>
        </div>
    </section>

    <section id="diagnose" class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card p-5">
                        <h2 class="text-center mb-4"><i class="fas fa-notes-medical text-primary me-2"></i>Tell us your symptoms</h2>
                        <form id="symptomForm" method="POST" action="diagnose.php">
                            <div id="symptomsList">
                                <div class="symptom-item">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="symptoms[]" value="fever" id="fever">
                                        <label class="form-check-label fw-bold" for="fever"><i class="fas fa-thermometer-half text-warning"></i> Fever</label>
                                    </div>
                                </div>
                                <div class="symptom-item">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="symptoms[]" value="cough" id="cough">
                                        <label class="form-check-label fw-bold" for="cough"><i class="fas fa-lungs text-danger"></i> Cough</label>
                                    </div>
                                </div>
                                <div class="symptom-item">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="symptoms[]" value="headache" id="headache">
                                        <label class="form-check-label fw-bold" for="headache"><i class="fas fa-head-side-cough-slash text-secondary"></i> Headache</label>
                                    </div>
                                </div>
                                <div class="symptom-item">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="symptoms[]" value="fatigue" id="fatigue">
                                        <label class="form-check-label fw-bold" for="fatigue"><i class="fas fa-bed text-muted"></i> Fatigue</label>
                                    </div>
                                </div>
                                <div class="symptom-item">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="symptoms[]" value="sore_throat" id="sore_throat">
                                        <label class="form-check-label fw-bold" for="sore_throat"><i class="fas fa-microphone-slash text-info"></i> Sore Throat</label>
                                    </div>
                                </div>
                                <!-- More symptoms -->
                            </div>
                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-diagnoses me-2"></i>Analyze Symptoms</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="specialists" class="py-5 bg-light">
        <div class="container">
            <button class="btn btn-primary btn-lg mb-4" onclick="window.location.href='doctors.php'"><i class="fas fa-user-md me-2"></i>View All Certified Doctors</button>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({ behavior: 'smooth' });
            });
        });
    </script>
</body>
</html>
