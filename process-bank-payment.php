<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// ✅ Validation functions
function is_valid_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}
function is_valid_phone($phone) {
    return preg_match('/^[0-9]{10,15}$/', $phone);
}
function is_valid_card_number($number) {
    return preg_match('/^[0-9]{16}$/', $number);
}
function is_valid_expiry($expiry) {
    return preg_match('/^(0[1-9]|1[0-2])\/\d{2}$/', $expiry);
}
function is_valid_cvc($cvc) {
    return preg_match('/^[0-9]{3,4}$/', $cvc);
}
function is_valid_name($name) {
    return preg_match("/^[a-zA-Z\s]+$/", $name);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $plan    = trim($_POST['plan'] ?? '');
    $price   = floatval($_POST['price'] ?? 0);

    if (empty($plan) || empty($price)) {
        echo "❌ Invalid plan or price.";
        exit();
    }

    // 🏦 Bank Transfer
    if (isset($_POST['bank_name'])) {
        $payment_method = 'bank';

        $full_name      = trim($_POST['full_name'] ?? '');
        $email          = trim($_POST['email'] ?? '');
        $phone          = trim($_POST['phone'] ?? '');
        $domain         = trim($_POST['domain'] ?? '');
        $bank_name      = trim($_POST['bank_name'] ?? '');
        $account_number = trim($_POST['account_number'] ?? '');
        $transaction_id = trim($_POST['transaction_id'] ?? '');
        $notes          = trim($_POST['notes'] ?? '');

        // Validation
        if (
            empty($full_name) || empty($email) || empty($phone) ||
            empty($bank_name) || empty($account_number) || empty($transaction_id)
        ) {
            echo "❌ All fields are required for bank payment.";
            exit();
        }

        if (!is_valid_email($email)) {
            echo "❌ Invalid email address.";
            exit();
        }
        if (!is_valid_phone($phone)) {
            echo "❌ Invalid phone number.";
            exit();
        }
        if (!is_numeric($account_number)) {
            echo "❌ Account number must be numeric.";
            exit();
        }

        // Insert into DB
        $stmt = $conn->prepare("
            INSERT INTO payments (
                user_id, plan, price, full_name, email, phone, domain,
                bank_name, account_number, transaction_id, notes, payment_method, status, created_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())
        ");

        $stmt->bind_param(
            "isdsssssssss",
            $user_id, $plan, $price, $full_name, $email, $phone,
            $domain, $bank_name, $account_number, $transaction_id, $notes, $payment_method
        );

        if ($stmt->execute()) {
            $conn->query("UPDATE users SET active_plan = '$plan' WHERE id = $user_id");
            header("Location: websitebuilder.php");
            exit();
        } else {
            echo "❌ Bank payment failed.";
        }

        $stmt->close();
    }

    // 💳 Credit Card Payment (Mock)
    elseif (isset($_POST['card_number'])) {
        $payment_method = 'card';

        $card_name   = trim($_POST['card_name'] ?? '');
        $card_number = trim($_POST['card_number'] ?? '');
        $expiry      = trim($_POST['expiry'] ?? '');
        $cvc         = trim($_POST['cvc'] ?? '');

        if (empty($card_name) || empty($card_number) || empty($expiry) || empty($cvc)) {
            echo "❌ All fields are required for card payment.";
            exit();
        }

        if (!is_valid_card_number($card_number)) {
            echo "❌ Invalid credit card number.";
            exit();
        }
        if (!is_valid_expiry($expiry)) {
            echo "❌ Invalid expiry date format.";
            exit();
        }
        if (!is_valid_cvc($cvc)) {
            echo "❌ Invalid CVC.";
            exit();
        }
        if (!is_valid_name($card_name)) {
            echo "❌ Invalid name on card.";
            exit();
        }

        $masked = 'Card Ending: ' . substr($card_number, -4);

        $stmt = $conn->prepare("
            INSERT INTO payments (
                user_id, plan, price, full_name, email, phone, domain,
                bank_name, account_number, transaction_id, notes, payment_method, status, created_at
            ) VALUES (?, ?, ?, ?, '', '', '', 'Card', '', '', ?, '', ?, 'paid', NOW())
        ");

        $stmt->bind_param(
            "isds",
            $user_id, $plan, $price, $card_name, $masked, $payment_method
        );

        if ($stmt->execute()) {
            $conn->query("UPDATE users SET active_plan = '$plan' WHERE id = $user_id");
            header("Location: websitebuilder.php");
            exit();
        } else {
            echo "❌ Card payment failed.";
        }

        $stmt->close();
    } else {
        echo "❌ No valid payment method found.";
    }
}
?>
