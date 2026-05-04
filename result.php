<?php
session_start();
$diagnosis = $_SESSION['diagnosis'] ?? [
    'disease' => 'Healthy - No symptoms match serious conditions',
    'probability' => 95,
    'specialist' => 'General Physician'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diagnosis Result - Smart Health Care System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #eef5ff 0%, #dbe9ff 100%); min-height: 100vh; }
        .diagnosis-card { background: #ffffff; color: #0b3d91; border-radius: 25px; box-shadow: 0 25px 50px rgba(11,61,145,0.12); }
        .probability-bar { height: 12px; background: rgba(11,61,145,0.1); border-radius: 6px; overflow: hidden; }
        .probability-fill { height: 100%; background: #0b3d91; transition: width 2s ease; border-radius: 6px; }
    </style>
</head>
<body class="d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card diagnosis-card p-5 text-center">
                    <i class="fas fa-chart-line fa-4x mb-4"></i>
                    <h1 class="display-4 fw-bold mb-4"><?php echo $diagnosis['disease']; ?></h1>
                    <div class="probability-bar mb-4">
                        <div class="probability-fill" style="width: <?php echo $diagnosis['probability']; ?>%;"></div>
                    </div>
                    <h5 class="mb-4">Confidence: <?php echo $diagnosis['probability']; ?>%</h5>
                    <p class="lead mb-5">Recommended Specialist: <strong><?php echo $diagnosis['specialist']; ?></strong></p>
                    <a href="contact_specialist.php?type=<?php echo urlencode($diagnosis['specialist']); ?>" class="btn btn-light btn-lg px-5"><i class="fas fa-user-md me-2"></i>Consult Now</a>
                    <a href="index.php" class="btn btn-outline-light btn-lg px-5 ms-3"><i class="fas fa-redo me-2"></i>New Diagnosis</a>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
