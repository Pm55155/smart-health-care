<?php
include 'db.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$user_id = $_SESSION['user_id'];

// Get the latest appointment for payment
$stmt = $pdo->prepare("SELECT id, specialist FROM appointments WHERE user_id = ? AND status = 'booked' ORDER BY date_time DESC LIMIT 1");
$stmt->execute([$user_id]);
$appointment = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$appointment) {
    echo '<div class="container text-center py-5"><h3>No pending appointment found for payment.</h3></div>';
    exit;
}

$payment_method = $_POST['payment_method'] ?? 'card';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['pay'])) {
    // Validate selection
    if (empty($payment_method)) {
        $error = 'Please select a payment method.';
    } else {
        // Simulate payment processing
        $amount = 29.99;
        $method_label = '';
        
        if ($payment_method === 'card') {
            $method_label = 'Credit Card';
        } elseif ($payment_method === 'paypal') {
            $method_label = 'PayPal';
        } elseif ($payment_method === 'phone') {
            $method_label = 'Phone: 7411201442';
        } elseif ($payment_method === 'bank') {
            $method_label = 'Bank Transfer';
        }
        
        $stmt = $pdo->prepare("INSERT INTO payments (appointment_id, amount, status, payment_method) VALUES (?, ?, 'completed', ?)");
        $stmt->execute([$appointment['id'], $amount, $method_label]);

        // Update appointment status
        $stmt = $pdo->prepare("UPDATE appointments SET status = 'completed' WHERE id = ?");
        $stmt->execute([$appointment['id']]);

        echo '<div class="container text-center py-5"><div class="alert alert-success"><h3>Payment Successful!</h3><p>Amount: $' . $amount . '</p><p>Method: ' . htmlspecialchars($method_label) . '</p><p>Consultation confirmed. Our team will contact you shortly.</p></div></div>';
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Payment - Smart Health</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #eef5ff 0%, #dbe9ff 100%); }
        .payment-card { border-radius: 24px; box-shadow: 0 25px 50px rgba(11,61,145,0.12); border: none; }
        .btn-primary { background: #0b3d91; border: none; }
    </style>
</head>
<body class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card payment-card shadow-lg">
                    <div class="card-body p-5 text-center">
                        <i class="fas fa-credit-card fa-4x text-primary mb-4"></i>
                        <h2 class="fw-bold">Secure Payment</h2>
                        <p class="lead text-muted mb-2">Consultation Fee: $29.99</p>
                        <p class="text-muted mb-4">Specialist: <?php echo htmlspecialchars($appointment['specialist']); ?></p>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>
                        
                        <form method="post">
                            <div class="mb-4">
                                <label class="form-label"><strong><i class="fas fa-wallet me-2"></i>Select Payment Method</strong></label>
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="payment_method" value="card" id="card" checked required>
                                            <label class="form-check-label w-100 p-2 border rounded" for="card" style="cursor: pointer;">
                                                <i class="fas fa-credit-card me-2"></i>Credit/Debit Card
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="payment_method" value="paypal" id="paypal" required>
                                            <label class="form-check-label w-100 p-2 border rounded" for="paypal" style="cursor: pointer;">
                                                <i class="fab fa-paypal me-2"></i>PayPal
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="payment_method" value="phone" id="phone" required>
                                            <label class="form-check-label w-100 p-2 border rounded" for="phone" style="cursor: pointer;">
                                                <i class="fas fa-phone me-2"></i>Phone: 7411201442
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="payment_method" value="bank" id="bank" required>
                                            <label class="form-check-label w-100 p-2 border rounded" for="bank" style="cursor: pointer;">
                                                <i class="fas fa-university me-2"></i>Bank Transfer
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="terms" required>
                                    <label class="form-check-label small" for="terms">I agree to terms &amp; conditions and security policy</label>
                                </div>
                            </div>
                            <button type="submit" name="pay" class="btn btn-primary btn-lg mt-2 w-100">
                                <i class="fas fa-lock me-2"></i>Secure Payment $29.99
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>