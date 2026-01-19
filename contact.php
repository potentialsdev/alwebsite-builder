<?php
require 'includes/session_security.php';
check_session_security();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Our Team | MobileHost.biz</title>
    <meta name="description" content="Have questions? Our support team is here to help you build and optimize your website with confidence.">
    <link href="style.css" rel="stylesheet">
    <style>
        .contact-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
        }

        .contact-info {
            padding: 2rem;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
        }

        .contact-method {
            margin-bottom: 2rem;
        }

        .contact-method h3 {
            font-size: 1.2rem;
            margin-bottom: 1rem;
            background: linear-gradient(90deg, #ff00ff, #00fff7);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            -webkit-text-fill-color: transparent;
        }

        .contact-method p {
            color: #ccc;
            margin-bottom: 0.5rem;
        }

        .contact-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: #00fff7;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .contact-link:hover {
            color: #ff00ff;
        }

        .contact-form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-group label {
            color: #ccc;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            padding: 0.75rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 6px;
            color: white;
            font-family: inherit;
        }

        .form-group textarea {
            min-height: 150px;
            resize: vertical;
        }

        .submit-button {
            background: linear-gradient(90deg, #ff00ff, #00fff7);
            color: white;
            padding: 1rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: opacity 0.3s ease;
        }

        .submit-button:hover {
            opacity: 0.9;
        }

        .success-message,
        .error-message {
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
            display: none;
        }

        .success-message {
            background: rgba(0, 255, 0, 0.1);
            color: #00ff00;
        }

        .error-message {
            background: rgba(255, 0, 0, 0.1);
            color: #ff0000;
        }

        @media (max-width: 768px) {
            .contact-container {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="hero-section">
        <div class="gradient-overlay"></div>
        <div class="hero-content">
            <h1>Contact Our Team</h1>
            <p>We're here to help you succeed with your website</p>
        </div>
    </section>

    <div class="contact-container">
        <div class="contact-info">
            <div class="contact-method">
                <h3>24/7 Live Chat Support</h3>
                <p>Get instant help from our team</p>
                <a href="#" class="contact-link" onclick="openLiveChat()">Start Chat →</a>
            </div>

            <div class="contact-method">
                <h3>Email Support</h3>
                <p>We typically respond within 1 business day</p>
                <a href="mailto:support@mobilehost.biz" class="contact-link">support@mobilehost.biz →</a>
            </div>

            <div class="contact-method">
                <h3>Phone Support</h3>
                <p>Available Monday-Friday, 9am-5pm EST</p>
                <a href="tel:1-800-123-4567" class="contact-link">1-800-123-4567 →</a>
            </div>

            <div class="contact-method">
                <h3>Knowledge Base</h3>
                <p>Find answers to common questions</p>
                <a href="faq.php" class="contact-link">Browse FAQs →</a>
            </div>
        </div>

        <form class="contact-form" id="contactForm">
            <div class="success-message" id="successMessage">Your message has been sent successfully! We'll get back to you soon.</div>
            <div class="error-message" id="errorMessage">There was an error sending your message. Please try again.</div>

            <div class="form-group">
                <label for="name">Your Name</label>
                <input type="text" id="name" name="name" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="subject">Subject</label>
                <select id="subject" name="subject" required>
                    <option value="">Select a topic...</option>
                    <option value="technical">Technical Support</option>
                    <option value="billing">Billing Question</option>
                    <option value="feature">Feature Request</option>
                    <option value="other">Other</option>
                </select>
            </div>

            <div class="form-group">
                <label for="message">Message</label>
                <textarea id="message" name="message" required></textarea>
            </div>

            <button type="submit" class="submit-button">Send Message</button>
        </form>
    </div>

    <script>
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Here you would typically send the form data to your server
            // For demo purposes, we'll just show the success message
            document.getElementById('successMessage').style.display = 'block';
            document.getElementById('errorMessage').style.display = 'none';
            this.reset();

            // Hide success message after 5 seconds
            setTimeout(() => {
                document.getElementById('successMessage').style.display = 'none';
            }, 5000);
        });

        function openLiveChat() {
            // Implement your live chat solution here
            alert('Live chat feature coming soon!');
        }
    </script>

    <?php include 'includes/footer.php'; ?>
</body>
</html>