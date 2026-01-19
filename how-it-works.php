<?php
require 'includes/session_security.php';
check_session_security();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>How to Build and Launch Your Site in Minutes</title>
    <meta name="description" content="Learn how to generate, customize, and publish your website with our AI Website Builder & SEO Optimizer. No coding needed.">
    <link href="style.css" rel="stylesheet">
    <style>
        .steps-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        .step-card {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 4rem;
            align-items: center;
        }
        .step-card:nth-child(even) {
            direction: rtl;
        }
        .step-content {
            direction: ltr;
            padding: 2rem;
        }
        .step-number {
            font-size: 4rem;
            background: linear-gradient(90deg, #ff00ff, #00fff7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1rem;
        }
        .step-title {
            font-size: 2rem;
            margin-bottom: 1rem;
        }
        .step-description {
            color: #ccc;
            margin-bottom: 1.5rem;
        }
        .step-features {
            list-style: none;
            padding: 0;
        }
        .step-features li {
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .step-features li:before {
            content: '✓';
            color: #00fff7;
        }
        .step-image {
            width: 100%;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }
        @media (max-width: 768px) {
            .step-card {
                grid-template-columns: 1fr;
                direction: ltr;
            }
            .step-card:nth-child(even) {
                direction: ltr;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="hero-section">
        <div class="gradient-overlay"></div>
        <div class="hero-content">
            <h1>How to Build and Launch Your Site in Minutes</h1>
            <p>Follow our simple process to create your professional website — no coding required</p>
        </div>
    </section>

    <div class="steps-container">
        <div class="step-card">
            <div class="step-content">
                <div class="step-number">01</div>
                <h2 class="step-title">Choose a Template</h2>
                <p class="step-description">Start with a professionally designed template that matches your vision.</p>
                <ul class="step-features">
                    <li>Mobile-friendly designs</li>
                    <li>Industry-specific layouts</li>
                    <li>SEO-optimized structure</li>
                    <li>Customizable elements</li>
                </ul>
                <a href="templates.php" class="hero-button">Browse Templates</a>
            </div>
            <img src="assets/step1-templates.svg" alt="Choose a template" class="step-image">
        </div>

        <div class="step-card">
            <div class="step-content">
                <div class="step-number">02</div>
                <h2 class="step-title">Customize with AI</h2>
                <p class="step-description">Let our AI tools help you create perfect content for your website.</p>
                <ul class="step-features">
                    <li>AI-generated copy</li>
                    <li>Smart image suggestions</li>
                    <li>Industry-specific content</li>
                    <li>Brand voice adaptation</li>
                </ul>
            </div>
            <img src="assets/step2-customize.svg" alt="Customize with AI" class="step-image">
        </div>

        <div class="step-card">
            <div class="step-content">
                <div class="step-number">03</div>
                <h2 class="step-title">Optimize with Built-in SEO Tools</h2>
                <p class="step-description">Ensure your website ranks well in search results with our integrated SEO tools.</p>
                <ul class="step-features">
                    <li>Real-time SEO suggestions</li>
                    <li>Automatic sitemap generation</li>
                    <li>Meta tag optimization</li>
                    <li>Search Console integration</li>
                </ul>
            </div>
            <img src="assets/step3-optimize.svg" alt="Optimize with SEO tools" class="step-image">
        </div>

        <div class="step-card">
            <div class="step-content">
                <div class="step-number">04</div>
                <h2 class="step-title">Publish Instantly</h2>
                <p class="step-description">Go live with your website on our fast, secure Canadian hosting.</p>
                <ul class="step-features">
                    <li>One-click publishing</li>
                    <li>Secure SSL certificates</li>
                    <li>Canadian data centers</li>
                    <li>24/7 monitoring</li>
                </ul>
                <a href="builder.php" class="hero-button">Start Building Now</a>
            </div>
            <img src="assets/step4-publish.svg" alt="Publish instantly" class="step-image">
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>