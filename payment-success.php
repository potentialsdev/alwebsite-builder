<?php
session_start();
require_once 'includes/session_security.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$transaction_id = $_GET['transaction_id'] ?? '';

if (empty($transaction_id)) {
    header('Location: pricing-plans.php');
    exit;
}

// Get payment details from database
require_once 'db.php';
$stmt = $conn->prepare("SELECT p.*, s.plan as subscription_plan, s.status as subscription_status 
                       FROM payments p 
                       LEFT JOIN subscriptions s ON p.user_id = s.user_id 
                       WHERE p.transaction_id = ? AND p.user_id = ?");
$stmt->bind_param("si", $transaction_id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$payment = $result->fetch_assoc();

if (!$payment) {
    header('Location: pricing-plans.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background: #f4f4f4;
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .success-icon {
            font-size: 64px;
            color: #4CAF50;
            margin-bottom: 20px;
        }

        h1 {
            color: #333;
            margin-bottom: 30px;
        }

        .payment-details {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
            text-align: left;
        }

        .payment-details p {
            margin: 10px 0;
        }

        .btn {
            display: inline-block;
            background: #4CAF50;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 20px;
            transition: background 0.3s ease;
        }

        .btn:hover {
            background: #45a049;
        }

        .subscription-status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-active {
            background: #e8f5e9;
            color: #4caf50;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="success-icon">✓</div>
        <h1>Payment Successful!</h1>
        
        <div class="payment-details">
            <p><strong>Transaction ID:</strong> <?= htmlspecialchars($payment['transaction_id']) ?></p>
            <p><strong>Plan:</strong> <?= htmlspecialchars($payment['plan']) ?></p>
            <p><strong>Amount Paid:</strong> $<?= htmlspecialchars(number_format($payment['price'], 2)) ?></p>
            <p><strong>Payment Method:</strong> <?= htmlspecialchars(ucfirst($payment['payment_method'])) ?></p>
            <p><strong>Date:</strong> <?= htmlspecialchars(date('F j, Y', strtotime($payment['created_at']))) ?></p>
            <?php if ($payment['subscription_status']): ?>
            <p>
                <strong>Subscription Status:</strong> 
                <span class="subscription-status status-active"><?= htmlspecialchars($payment['subscription_status']) ?></span>
            </p>
            <?php endif; ?>
        </div>

        <p>Thank you for your payment! Your account has been upgraded to <?= htmlspecialchars($payment['plan']) ?> plan.</p>
        
        <a href="builder.php" class="btn">Start Building Your Website</a>
    </div>
</body>
</html>