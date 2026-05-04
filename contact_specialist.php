<<?php
include 'db.php';
$specialty = $_GET['specialty'] ?? 'General Physician';

$stmt = $pdo->prepare("SELECT * FROM specialists WHERE specialty = ? LIMIT 1");
$stmt->execute([$specialty]);
$specialist = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$specialist) {
    $specialist = [
        'name' => 'Doctor Not Found',
        'specialty' => $specialty,
        'phone' => 'N/A',
        'email' => 'N/A',
        'availability' => 'N/A'
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact <?php echo htmlspecialchars($specialist['specialty']); ?> - Smart Health Care System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link href="theme.css" rel="stylesheet">
    <style>
        /* Contact specialist specific */
        body { background: linear-gradient(135deg, var(--primary), var(--accent)); }
        .card { box-shadow: var(--glow); }
    </style>
</head>
<body class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-5 text-center">
                        <i class="fas fa-user-md fa-3x text-primary mb-4"></i>
                        <h2><?php echo htmlspecialchars($specialist['name']); ?></h2>
                        <p class="lead mb-2"><?php echo htmlspecialchars($specialist['specialty']); ?></p>
                        <p class="text-muted mb-4">Availability: <?php echo htmlspecialchars($specialist['availability']); ?></p>
                        <div class="list-group list-group-flush">
                            <a href="tel:<?php echo htmlspecialchars($specialist['phone']); ?>" class="list-group-item list-group-item-action d-flex align-items-center">
                                <i class="fas fa-phone me-3 text-success"></i> Call: <?php echo htmlspecialchars($specialist['phone']); ?>
                            </a>
                            <a href="mailto:<?php echo htmlspecialchars($specialist['email']); ?>" class="list-group-item list-group-item-action d-flex align-items-center">
                                <i class="fas fa-envelope me-3 text-info"></i> Email: <?php echo htmlspecialchars($specialist['email']); ?>
                            </a>
                            <a href="appointments.php" class="list-group-item list-group-item-action d-flex align-items-center">
                                <i class="fas fa-calendar-plus me-3 text-warning"></i> Book Appointment
                            </a>
                        </div>
                        <a href="index.php" class="btn btn-primary mt-4">Back to Home</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
