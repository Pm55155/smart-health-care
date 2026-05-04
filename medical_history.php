<?php
include 'db.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$user_id = $_SESSION['user_id'];

// Get diagnoses
$stmt = $pdo->prepare("SELECT * FROM diagnoses WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$diagnoses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get appointments
$stmt = $pdo->prepare("SELECT * FROM appointments WHERE user_id = ? ORDER BY date_time DESC");
$stmt->execute([$user_id]);
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical History - Smart Health</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #eef5ff 0%, #dbe9ff 100%); }
        .card { border-radius: 24px; box-shadow: 0 10px 30px rgba(11,61,145,0.1); }
    </style>
</head>
<body class="py-5">
    <div class="container">
        <h2 class="text-center mb-4"><i class="fas fa-history text-primary me-2"></i>Medical History</h2>

        <div class="row">
            <div class="col-md-6">
                <div class="card p-4 mb-4">
                    <h4 class="mb-3"><i class="fas fa-diagnoses text-info me-2"></i>Diagnosis History</h4>
                    <?php if (empty($diagnoses)): ?>
                        <p class="text-muted">No diagnoses yet.</p>
                    <?php else: ?>
                        <div class="list-group">
                            <?php foreach ($diagnoses as $diag): ?>
                                <div class="list-group-item">
                                    <strong><?php echo htmlspecialchars($diag['disease']); ?></strong> (<?php echo $diag['probability']; ?>%)
                                    <br><small class="text-muted">Symptoms: <?php echo htmlspecialchars($diag['symptoms']); ?> | <?php echo $diag['created_at']; ?></small>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card p-4 mb-4">
                    <h4 class="mb-3"><i class="fas fa-calendar-check text-success me-2"></i>Appointment History</h4>
                    <?php if (empty($appointments)): ?>
                        <p class="text-muted">No appointments yet.</p>
                    <?php else: ?>
                        <div class="list-group">
                            <?php foreach ($appointments as $appt): ?>
                                <div class="list-group-item">
                                    <strong><?php echo htmlspecialchars($appt['specialist']); ?></strong>
                                    <br><small class="text-muted"><?php echo $appt['date_time']; ?> | Status: <?php echo $appt['status']; ?></small>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="text-center">
            <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>