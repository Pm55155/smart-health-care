<?php require 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Doctors - Smart Health Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="theme.css" rel="stylesheet">
    <style>
        .doctor-card { transition: all 0.3s; cursor: pointer; }
        .doctor-card:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,188,212,0.2); }
        .symptoms-list { background: rgba(0,188,212,0.05); padding: 15px; border-radius: 10px; }
        .symptom-tag { font-size: 0.8em; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light position-fixed top-0 w-100" style="background: rgba(255,255,255,0.98)!important; z-index: 9999; backdrop-filter: blur(20px);">
        <div class="container">
            <a class="navbar-brand fw-bold fs-2" href="index.php"><i class="fas fa-heartbeat me-3 text-danger"></i>🏥 Smart Health Portal</a>
            <div class="navbar-nav ms-auto">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a class="nav-link me-3" href="dashboard.php">Dashboard</a>
                    <a class="nav-link" href="logout.php">Logout</a>
                <?php else: ?>
                    <a class="nav-link me-3" href="login.php">Login</a>
                    <a class="nav-link" href="register.php">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container py-5 mt-5">
        <div class="text-center mb-5">
            <h1 class="display-5 mb-4"><i class="fas fa-user-md text-primary me-3"></i>Our Verified Doctors</h1>
            <p class="lead text-muted">Choose the right specialist for your symptoms. All doctors are certified professionals.</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="doctor-card card h-100">
                    <div class="card-body text-center d-flex flex-column">
                        <i class="fas fa-user-md fa-4x text-primary mb-3"></i>
                        <h5 class="card-title">Dr. John Doe</h5>
                        <p class="card-text fw-bold text-primary mb-3">General Physician</p>
                        <div class="badge bg-success mb-3 d-block">MBBS, MD Certified</div>
                        <div class="symptoms-list">
                            <h6 class="mb-2"><i class="fas fa-notes-medical me-2"></i>Common Symptoms:</h6>
                            <ul class="list-unstyled small">
                                <li><i class="fas fa-check text-success me-1"></i>Fever, Cough, Fatigue</li>
                                <li><i class="fas fa-check text-success me-1"></i>General pain, Cold</li>
                                <li><i class="fas fa-check text-success me-1"></i>Routine checkups</li>
                            </ul>
                        </div>
                        <a href="contact_specialist.php?type=General Physician" class="btn btn-primary mt-auto w-100">Book Appointment</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="doctor-card card h-100">
                    <div class="card-body text-center d-flex flex-column">
                        <i class="fas fa-lung fa-4x text-success mb-3"></i>
                        <h5 class="card-title">Dr. Jane Smith</h5>
                        <p class="card-text fw-bold text-success mb-3">Pulmonologist</p>
                        <div class="badge bg-success mb-3 d-block">FCCP Certified</div>
                        <div class="symptoms-list">
                            <h6 class="mb-2"><i class="fas fa-notes-medical me-2"></i>Common Symptoms:</h6>
                            <ul class="list-unstyled small">
                                <li><i class="fas fa-check text-success me-1"></i>Shortness of breath</li>
                                <li><i class="fas fa-check text-success me-1"></i>Chronic cough</li>
                                <li><i class="fas fa-check text-success me-1"></i>Asthma, COPD</li>
                            </ul>
                        </div>
                        <a href="contact_specialist.php?type=Pulmonologist" class="btn btn-success mt-auto w-100">Book Appointment</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="doctor-card card h-100">
                    <div class="card-body text-center d-flex flex-column">
                        <i class="fas fa-heart fa-4x text-danger mb-3"></i>
                        <h5 class="card-title">Dr. Sarah Johnson</h5>
                        <p class="card-text fw-bold text-danger mb-3">Cardiologist</p>
                        <div class="badge bg-success mb-3 d-block">FACC Certified</div>
                        <div class="symptoms-list">
                            <h6 class="mb-2"><i class="fas fa-notes-medical me-2"></i>Common Symptoms:</h6>
                            <ul class="list-unstyled small">
                                <li><i class="fas fa-check text-success me-1"></i>Chest pain</li>
                                <li><i class="fas fa-check text-success me-1"></i>Palpitations</li>
                                <li><i class="fas fa-check text-success me-1"></i>High blood pressure</li>
                            </ul>
                        </div>
                        <a href="contact_specialist.php?type=Cardiologist" class="btn btn-danger mt-auto w-100">Book Appointment</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="doctor-card card h-100">
                    <div class="card-body text-center d-flex flex-column">
                        <i class="fas fa-brain fa-4x text-warning mb-3"></i>
                        <h5 class="card-title">Dr. Michael Chen</h5>
                        <p class="card-text fw-bold text-warning mb-3">Neurologist</p>
                        <div class="badge bg-success mb-3 d-block">FAAN Certified</div>
                        <div class="symptoms-list">
                            <h6 class="mb-2"><i class="fas fa-notes-medical me-2"></i>Common Symptoms:</h6>
                            <ul class="list-unstyled small">
                                <li><i class="fas fa-check text-success me-1"></i>Headaches</li>
                                <li><i class="fas fa-check text-success me-1"></i>Dizziness</li>
                                <li><i class="fas fa-check text-success me-1"></i>Memory issues</li>
                            </ul>
                        </div>
                        <a href="contact_specialist.php?type=Neurologist" class="btn btn-warning mt-auto w-100">Book Appointment</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="doctor-card card h-100">
                    <div class="card-body text-center d-flex flex-column">
                        <i class="fas fa-child fa-4x text-info mb-3"></i>
                        <h5 class="card-title">Dr. Emily Rodriguez</h5>
                        <p class="card-text fw-bold text-info mb-3">Pediatrician</p>
                        <div class="badge bg-success mb-3 d-block">FAAP Certified</div>
                        <div class="symptoms-list">
                            <h6 class="mb-2"><i class="fas fa-notes-medical me-2"></i>Common Symptoms:</h6>
                            <ul class="list-unstyled small">
                                <li><i class="fas fa-check text-success me-1"></i>Fever in children</li>
                                <li><i class="fas fa-check text-success me-1"></i>Growth concerns</li>
                                <li><i class="fas fa-check text-success me-1"></i>Vaccinations</li>
                            </ul>
                        </div>
                        <a href="contact_specialist.php?type=Pediatrician" class="btn btn-info mt-auto w-100">Book Appointment</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="doctor-card card h-100">
                    <div class="card-body text-center d-flex flex-column">
                        <i class="fas fa-hand-holding-medical fa-4x text-purple mb-3"></i>
                        <h5 class="card-title">Dr. David Kim</h5>
                        <p class="card-text fw-bold text-purple mb-3">Dermatologist</p>
                        <div class="badge bg-success mb-3 d-block">FAAD Certified</div>
                        <div class="symptoms-list">
                            <h6 class="mb-2"><i class="fas fa-notes-medical me-2"></i>Common Symptoms:</h6>
                            <ul class="list-unstyled small">
                                <li><i class="fas fa-check text-success me-1"></i>Skin rashes</li>
                                <li><i class="fas fa-check text-success me-1"></i>Acne</li>
                                <li><i class="fas fa-check text-success me-1"></i>Hair loss</li>
                            </ul>
                        </div>
                        <a href="contact_specialist.php?type=Dermatologist" class="btn btn-purple mt-auto w-100">Book Appointment</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="index.php" class="btn btn-primary btn-lg"><i class="fas fa-arrow-left me-2"></i>Back to Home</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scrolling and doctor card interactions
        document.querySelectorAll('.doctor-card').forEach(card => {
            card.addEventListener('click', function(e) {
                if (!e.target.closest('a')) {
                    const specialty = this.querySelector('p.fw-bold').textContent.trim();
                    window.location.href = `contact_specialist.php?type=${encodeURIComponent(specialty)}`;
                }
            });
        });
    </script>
</body>
</html>

