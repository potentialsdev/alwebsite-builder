<?php
session_start();
require_once 'includes/session_security.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$plan = $_POST['plan'] ?? '';
$price = $_POST['price'] ?? '';

if (empty($plan) || empty($price)) {
    header('Location: pricing-plans.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choose Payment Method</title>
    <script src="https://js.stripe.com/v3/"></script>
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
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }

        .payment-methods {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .payment-method {
            padding: 15px 30px;
            border: 2px solid #ddd;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .payment-method.active {
            border-color: #4CAF50;
            background: #f8fff8;
        }

        .payment-form {
            display: none;
            max-width: 500px;
            margin: 0 auto;
        }

        .payment-form.active {
            display: block;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
        }

        #card-element {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background: white;
        }

        #card-errors {
            color: #dc3545;
            margin-top: 8px;
            font-size: 14px;
        }

        .save-card-checkbox {
            margin-top: 15px;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }

        button {
            background: #4CAF50;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            margin-top: 20px;
        }

        button:hover {
            background: #45a049;
        }

        #card-element {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background: white;
        }

        #card-errors {
            color: #dc3545;
            margin-top: 8px;
            font-size: 14px;
        }

        .save-card-checkbox {
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>💳 Choose Payment Method</h2>
        
        <div class="payment-methods">
            <div class="payment-method active" data-method="card">Credit Card</div>
            <div class="payment-method" data-method="bank">Bank Transfer</div>
        </div>

        <!-- Bank Transfer Form -->
        <form id="form-bank" class="payment-form" action="process-bank-payment.php" method="POST">
            <input type="hidden" name="plan" value="<?= htmlspecialchars($plan) ?>">
            <input type="hidden" name="price" value="<?= htmlspecialchars($price) ?>">
            
            <div class="form-group">
                <label for="bank_name">Bank Name</label>
                <input type="text" id="bank_name" name="bank_name" required>
            </div>
            
            <div class="form-group">
                <label for="account_number">Account Number</label>
                <input type="text" id="account_number" name="account_number" required>
            </div>
            
            <div class="form-group">
                <label for="transaction_id">Transaction ID</label>
                <input type="text" id="transaction_id" name="transaction_id" required>
            </div>
            
            <div class="form-group">
                <label for="notes">Notes</label>
                <input type="text" id="notes" name="notes">
            </div>
            
            <button type="submit">Submit Bank Payment</button>
        </form>

        <!-- Credit Card Form (Stripe) -->
        <form id="form-card" class="payment-form active" data-secret="<?php echo $clientSecret ?? ''; ?>">
            <input type="hidden" name="plan" value="<?= htmlspecialchars($plan) ?>">
            <input type="hidden" name="price" value="<?= htmlspecialchars($price) ?>">
            
            <!-- User Details for Credit Card Verification -->
            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" placeholder="Full legal name" required>
            </div>
            
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" placeholder="Mobile or landline number" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="Valid email ID" required>
            </div>
            
            <div class="form-group">
                <label for="address">Billing Address</label>
                <input type="text" id="address" name="address" placeholder="Complete billing address" required>
            </div>
            
            <div class="form-group">
                <label for="card-element">Credit Card</label>
                <div id="card-element"></div>
                <div id="card-errors" role="alert"></div>
            </div>

            <div class="save-card-checkbox">
                <label>
                    <input type="checkbox" id="save-card" name="save-card">
                    Save card for future payments
                </label>
            </div>
            
            <button type="submit">Pay Now</button>
        </form>
    </div>

    <?php
    // Get Stripe publishable key from environment
    $stripePublishableKey = getenv('STRIPE_PUBLISHABLE_KEY') ?: 'pk_test_your_publishable_key';
    ?>
    <script>
        // Initialize Stripe
        const stripe = Stripe('<?php echo $stripePublishableKey; ?>');
        const elements = stripe.elements();
        const card = elements.create('card');
        card.mount('#card-element');

        // Handle payment method selection
        document.querySelectorAll('.payment-method').forEach(method => {
            method.addEventListener('click', () => {
                document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('active'));
                method.classList.add('active');
                
                document.querySelectorAll('.payment-form').forEach(f => f.classList.remove('active'));
                document.getElementById(`form-${method.dataset.method}`).classList.add('active');
            });
        });

        // Handle card payment submission
        document.getElementById('form-card').addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitButton = e.target.querySelector('button');
            submitButton.disabled = true;
            submitButton.textContent = 'Processing...';

            try {
                const { paymentMethod, error } = await stripe.createPaymentMethod({
                    type: 'card',
                    card: card,
                });

                if (error) {
                    throw new Error(error.message);
                }

                // Send payment info to server
                const response = await fetch('process-stripe-payment.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        paymentMethodId: paymentMethod.id,
                        amount: <?= json_encode((float)$price) ?>,
                        plan: <?= json_encode($plan) ?>,
                        savePaymentMethod: document.getElementById('save-card').checked,
                        // Include user details for credit card verification
                        fullName: document.getElementById('full_name').value,
                        phone: document.getElementById('phone').value,
                        email: document.getElementById('email').value,
                        address: document.getElementById('address').value
                    }),
                });

                const result = await response.json();

                if (result.error) {
                    throw new Error(result.error);
                }

                // Payment successful
                alert('Payment successful!');
                window.location.href = 'builder.php';

            } catch (error) {
                const errorElement = document.getElementById('card-errors');
                errorElement.textContent = error.message;
                submitButton.disabled = false;
                submitButton.textContent = 'Pay Now';
            }
        });
    </script>
</body>
</html>