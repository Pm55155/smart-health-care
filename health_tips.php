<?php
$tips = [
    "Stay hydrated by drinking at least 8 glasses of water a day.",
    "Eat a balanced diet rich in fruits and vegetables.",
    "Exercise regularly for at least 30 minutes a day.",
    "Get 7-9 hours of sleep every night.",
    "Wash your hands frequently to prevent infections.",
    "Practice stress management techniques like meditation.",
    "Schedule regular health check-ups with your doctor.",
    "Avoid smoking and limit alcohol consumption.",
    "Maintain a healthy weight through diet and exercise.",
    "Take breaks from screens to protect your eyes."
];
$randomTip = $tips[array_rand($tips)];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Tips - Smart Health</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #eef5ff 0%, #dbe9ff 100%); }
        .card { border-radius: 24px; box-shadow: 0 10px 30px rgba(11,61,145,0.1); }
    </style>
</head>
<body class="py-5">
    <div class="container">
        <h2 class="text-center mb-4"><i class="fas fa-lightbulb text-warning me-2"></i>Daily Health Tips</h2>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card p-5 text-center">
                    <i class="fas fa-heartbeat fa-4x text-primary mb-4"></i>
                    <h4>Tip of the Day</h4>
                    <p class="lead"><?php echo $randomTip; ?></p>
                    <button class="btn btn-primary mt-3" onclick="location.reload()">Get Another Tip</button>
                </div>

                <div class="card p-4 mt-4">
                    <h4 class="mb-3"><i class="fas fa-list-check text-success me-2"></i>All Health Tips</h4>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($tips as $tip): ?>
                            <li class="list-group-item"><?php echo $tip; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>