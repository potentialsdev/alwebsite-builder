<?php
require 'includes/session_security.php';
check_session_security();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Affordable Website Builder Plans for Startups</title>
    <meta name="description" content="View transparent pricing for AI web builder and SEO tools. Plans include hosting, templates, and expert support.">
    <link href="style.css" rel="stylesheet">
    <style>
        .pricing-toggle {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 1rem;
            margin: 2rem 0;
        }

        .toggle-button {
            background: none;
            border: none;
            color: #ccc;
            cursor: pointer;
            font-size: 1.1rem;
            transition: color 0.3s ease;
        }

        .toggle-button.active {
            color: #00fff7;
        }

        .toggle-switch {
            width: 50px;
            height: 26px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 13px;
            position: relative;
            cursor: pointer;
        }

        .toggle-switch::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            background: #00fff7;
            border-radius: 50%;
            top: 3px;
            left: 3px;
            transition: transform 0.3s ease;
        }

        .toggle-switch.yearly::after {
            transform: translateX(24px);
        }

        .pricing-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
        }

        .pricing-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 2rem;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease;
        }

        .pricing-card:hover {
            transform: translateY(-10px);
        }

        .pricing-card.popular {
            border: 2px solid #00fff7;
            position: relative;
        }

        .popular-badge {
            position: absolute;
            top: -12px;
            right: 20px;
            background: linear-gradient(90deg, #ff00ff, #00fff7);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .plan-name {
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .plan-price {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 1rem;
            background: linear-gradient(90deg, #ff00ff, #00fff7);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .plan-price small {
            font-size: 1rem;
            opacity: 0.7;
        }

        .plan-features {
            list-style: none;
            padding: 0;
            margin: 2rem 0;
            flex-grow: 1;
        }

        .plan-features li {
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #ccc;
        }

        .plan-features li::before {
            content: '✓';
            color: #00fff7;
        }

        .plan-button {
            background: linear-gradient(90deg, #ff00ff, #00fff7);
            color: white;
            padding: 1rem;
            border-radius: 6px;
            text-align: center;
            text-decoration: none;
            font-weight: 500;
            transition: opacity 0.3s ease;
        }

        .plan-button:hover {
            opacity: 0.9;
        }

        @media (max-width: 968px) {
            .pricing-container {
                grid-template-columns: 1fr;
                max-width: 500px;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="hero-section">
        <div class="gradient-overlay"></div>
        <div class="hero-content">
            <h1>Choose Your Plan</h1>
            <p>Start building your website today with our flexible pricing options</p>
        </div>
    </section>

    <div class="pricing-toggle">
        <button class="toggle-button active" data-period="monthly">Monthly</button>
        <div class="toggle-switch" id="billingToggle"></div>
        <button class="toggle-button" data-period="yearly">Yearly (Save 20%)</button>
    </div>

    <div class="pricing-container">
        <div class="pricing-card">
            <h2 class="plan-name">Basic</h2>
            <div class="plan-price monthly">$9.99<small>/mo</small></div>
            <div class="plan-price yearly" style="display: none;">$95.90<small>/year</small></div>
            <ul class="plan-features">
                <li>1 Website</li>
                <li>5 Pages</li>
                <li>Basic AI Content Generation</li>
                <li>Basic SEO Tools</li>
                <li>SSL Certificate</li>
                <li>1GB Storage</li>
                <li>Community Support</li>
            </ul>
            <a href="#" class="plan-button" onclick="handlePlanSelection('basic')">Get Started</a>
        </div>

        <div class="pricing-card popular">
            <div class="popular-badge">Most Popular</div>
            <h2 class="plan-name">Pro</h2>
            <div class="plan-price monthly">$24.99<small>/mo</small></div>
            <div class="plan-price yearly" style="display: none;">$239.90<small>/year</small></div>
            <ul class="plan-features">
                <li>3 Websites</li>
                <li>Unlimited Pages</li>
                <li>Advanced AI Content Generation</li>
                <li>Full SEO Suite</li>
                <li>SSL Certificate</li>
                <li>10GB Storage</li>
                <li>Priority Support</li>
                <li>Custom Domain</li>
                <li>Analytics Integration</li>
            </ul>
            <a href="#" class="plan-button" onclick="handlePlanSelection('pro')">Get Started</a>
        </div>

        <div class="pricing-card">
            <h2 class="plan-name">Agency</h2>
            <div class="plan-price monthly">$49.99<small>/mo</small></div>
            <div class="plan-price yearly" style="display: none;">$479.90<small>/year</small></div>
            <ul class="plan-features">
                <li>10 Websites</li>
                <li>Unlimited Pages</li>
                <li>Premium AI Content Generation</li>
                <li>Advanced SEO Suite</li>
                <li>SSL Certificate</li>
                <li>50GB Storage</li>
                <li>24/7 Priority Support</li>
                <li>Custom Domains</li>
                <li>Advanced Analytics</li>
                <li>White Label Options</li>
                <li>API Access</li>
            </ul>
            <a href="#" class="plan-button" onclick="handlePlanSelection('agency')">Get Started</a>
        </div>
    </div>

    <script>
        const billingToggle = document.getElementById('billingToggle');
        const toggleButtons = document.querySelectorAll('.toggle-button');
        const monthlyPrices = document.querySelectorAll('.plan-price.monthly');
        const yearlyPrices = document.querySelectorAll('.plan-price.yearly');

        function toggleBilling(isYearly) {
            if (isYearly) {
                billingToggle.classList.add('yearly');
                monthlyPrices.forEach(price => price.style.display = 'none');
                yearlyPrices.forEach(price => price.style.display = 'block');
                toggleButtons[0].classList.remove('active');
                toggleButtons[1].classList.add('active');
            } else {
                billingToggle.classList.remove('yearly');
                monthlyPrices.forEach(price => price.style.display = 'block');
                yearlyPrices.forEach(price => price.style.display = 'none');
                toggleButtons[0].classList.add('active');
                toggleButtons[1].classList.remove('active');
            }
        }

        billingToggle.addEventListener('click', () => {
            toggleBilling(!billingToggle.classList.contains('yearly'));
        });

        toggleButtons.forEach(button => {
            button.addEventListener('click', () => {
                toggleBilling(button.dataset.period === 'yearly');
            });
        });

        function handlePlanSelection(plan) {
            const isYearly = billingToggle.classList.contains('yearly');
            const period = isYearly ? 'yearly' : 'monthly';
            
            // Here you would typically redirect to a checkout page or handle the subscription process
            // For demo purposes, we'll just show an alert
            alert(`Selected ${plan} plan with ${period} billing`);
        }
    </script>

    <?php include 'includes/footer.php'; ?>
</body>
</html>