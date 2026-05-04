<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Required</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        html, body { height: 100%; margin: 0; }
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #eef5ff 0%, #dbe9ff 100%);
        }
        .login-card {
            background: #fff;
            border-radius: 24px;
            padding: 50px 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.12);
            text-align: center;
            max-width: 480px;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card">
            <i class="fas fa-lock fa-4x text-warning mb-4"></i>
            <h4 class="mb-3 fw-bold">Please login to book appointments.</h4>
            <p class="text-muted mb-4">You need to be signed in to schedule a consultation with our specialists.</p>
            <a href="login.php" target="_top" class="btn btn-primary btn-lg px-5 rounded-pill"><i class="fas fa-sign-in-alt me-2"></i>Login</a>
        </div>
    </div>
</body>
</html>
HTML;
    exit;
}
if ($_POST) {
    $specialist = $_POST['specialist'];
    $date_time = $_POST['date_time'];
    $stmt = $pdo->prepare("INSERT INTO appointments (user_id, specialist, date_time) VALUES (?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $specialist, $date_time]);
    $success = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - Smart Health</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #eef5ff 0%, #dbe9ff 100%); }
        .card { border-radius: 24px; box-shadow: 0 10px 30px rgba(11,61,145,0.1); }
    </style>
</head>
<body class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-body p-5">
                        <?php if (isset($success)): ?>
                            <div class="alert alert-success">Appointment booked successfully!</div>
                        <?php endif; ?>
                        <h3 class="text-center mb-4"><i class="fas fa-calendar-plus text-primary me-2"></i>Book Appointment</h3>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Select Specialist</label>
                                <select name="specialist" class="form-select" id="specialistSelect">
                                    <option value="">Select Specialist</option>
                                    <option value="General Physician">General Physician - Dr. John Doe</option>
                                    <option value="Pulmonologist">Pulmonologist - Dr. Jane Smith</option>
                                    <option value="Cardiologist">Cardiologist - Dr. Sarah Johnson</option>
                                    <option value="Neurologist">Neurologist - Dr. Michael Chen</option>
                                    <option value="Pediatrician">Pediatrician - Dr. Emily Rodriguez</option>
                                    <option value="Dermatologist">Dermatologist - Dr. David Kim</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Preferred Date & Time</label>
                                <input type="datetime-local" name="date_time" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100"><i class="fas fa-check me-2"></i>Book Now</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

