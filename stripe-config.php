<?php
require_once 'vendor/autoload.php';
require_once 'db.php';

// Load environment variables if using .env file
if (file_exists(__DIR__ . '/.env')) {
    $env = parse_ini_file(__DIR__ . '/.env');
    foreach ($env as $key => $value) {
        putenv("$key=$value");
    }
}

// Get Stripe keys from environment variables
$stripeSecretKey = getenv('STRIPE_SECRET_KEY') ?: 'sk_test_your_secret_key';
$stripePublishableKey = getenv('STRIPE_PUBLISHABLE_KEY') ?: 'pk_test_your_publishable_key';

// Initialize Stripe with the secret key
\Stripe\Stripe::setApiKey($stripeSecretKey);

class StripePayment {
    private $stripe;
    
    public function __construct() {
        $this->stripe = new \Stripe\StripeClient($stripeSecretKey);
    }

    // Create a payment intent
    public function createPaymentIntent($amount, $currency = 'usd', $customerDetails = null) {
        try {
            $paymentIntentData = [
                'amount' => $amount * 100, // Convert to cents
                'currency' => $currency,
                'payment_method_types' => ['card'],
            ];
            
            // Add customer details if provided (for fraud prevention)
            if ($customerDetails) {
                $paymentIntentData['shipping'] = [
                    'name' => $customerDetails['fullName'] ?? '',
                    'phone' => $customerDetails['phone'] ?? '',
                    'address' => [
                        'line1' => $customerDetails['address'] ?? '',
                        'country' => 'US', // Default to US, can be made dynamic
                    ],
                ];
                
                // Add receipt email if provided
                if (isset($customerDetails['email']) && !empty($customerDetails['email'])) {
                    $paymentIntentData['receipt_email'] = $customerDetails['email'];
                }
            }
            
            $paymentIntent = $this->stripe->paymentIntents->create($paymentIntentData);
            return $paymentIntent;
        } catch (\Stripe\Exception\ApiErrorException $e) {
            return ['error' => $e->getMessage()];
        }
    }

    // Process the payment
    public function processPayment($paymentIntentId) {
        try {
            $paymentIntent = $this->stripe->paymentIntents->retrieve($paymentIntentId);
            if ($paymentIntent->status === 'succeeded') {
                return ['success' => true, 'transaction_id' => $paymentIntent->id];
            } else {
                return ['success' => false, 'message' => 'Payment failed'];
            }
        } catch (\Stripe\Exception\ApiErrorException $e) {
            return ['error' => $e->getMessage()];
        }
    }

    // Save payment method for future use
    public function savePaymentMethod($userId, $paymentMethodId) {
        try {
            $paymentMethod = $this->stripe->paymentMethods->retrieve($paymentMethodId);
            $customer = $this->createOrGetCustomer($userId);
            
            $this->stripe->paymentMethods->attach($paymentMethodId, [
                'customer' => $customer->id,
            ]);

            // Save to database
            global $conn;
            $stmt = $conn->prepare("INSERT INTO payment_methods (user_id, payment_type, last_four, expiry_date) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("isss", $userId, $paymentMethod->type, $paymentMethod->card->last4, $paymentMethod->card->exp_month . '/' . $paymentMethod->card->exp_year);
            $stmt->execute();

            return ['success' => true];
        } catch (\Stripe\Exception\ApiErrorException $e) {
            return ['error' => $e->getMessage()];
        }
    }

    // Create or get Stripe customer
    private function createOrGetCustomer($userId) {
        global $conn;
        $stmt = $conn->prepare("SELECT stripe_customer_id FROM users WHERE id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && $user['stripe_customer_id']) {
            return $this->stripe->customers->retrieve($user['stripe_customer_id']);
        }

        // Create new customer
        $customer = $this->stripe->customers->create();
        
        // Save customer ID
        $stmt = $conn->prepare("UPDATE users SET stripe_customer_id = ? WHERE id = ?");
        $stmt->bind_param("si", $customer->id, $userId);
        $stmt->execute();

        return $customer;
    }
}
?>