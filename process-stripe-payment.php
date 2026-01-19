<?php
session_start();
require_once 'includes/session_security.php';
require_once 'stripe-config.php';
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'User not authenticated']);
    exit;
}

// Get POST data
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['paymentMethodId']) || !isset($data['amount']) || !isset($data['plan']) || 
    !isset($data['fullName']) || !isset($data['phone']) || !isset($data['email']) || !isset($data['address'])) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Missing required parameters']);
    exit;
}

$stripePayment = new StripePayment();

try {
    // Create payment intent with customer details for fraud prevention
    $customerDetails = [
        'fullName' => $data['fullName'],
        'phone' => $data['phone'],
        'email' => $data['email'],
        'address' => $data['address']
    ];
    $paymentIntent = $stripePayment->createPaymentIntent($data['amount'], 'usd', $customerDetails);
    
    if (isset($paymentIntent['error'])) {
        throw new Exception($paymentIntent['error']);
    }

    // Process the payment
    $result = $stripePayment->processPayment($paymentIntent->id);
    
    if ($result['success']) {
        // Save payment method for future use if requested
        if (isset($data['savePaymentMethod']) && $data['savePaymentMethod']) {
            $stripePayment->savePaymentMethod($_SESSION['user_id'], $data['paymentMethodId']);
        }

        // Record payment in database
        $stmt = $conn->prepare("INSERT INTO payments (user_id, plan, price, full_name, email, phone, address, payment_method, transaction_id, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'stripe', ?, 'completed')");
        $stmt->bind_param("isdsssss", $_SESSION['user_id'], $data['plan'], $data['amount'], $data['fullName'], $data['email'], $data['phone'], $data['address'], $result['transaction_id']);
        
        if ($stmt->execute()) {
            // Update user's subscription status or credits here
            // This depends on your business logic
            
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'message' => 'Payment processed successfully',
                'transaction_id' => $result['transaction_id']
            ]);
        } else {
            throw new Exception('Failed to record payment');
        }
    } else {
        throw new Exception($result['message']);
    }

} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode([
        'error' => $e->getMessage()
    ]);
}
?>