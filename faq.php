<?php
require 'includes/session_security.php';
check_session_security();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Builder FAQs | MobileHost.biz Support</title>
    <meta name="description" content="Get answers to common questions about AI website building, SEO features, and hosting integration.">
    <link href="style.css" rel="stylesheet">
    <style>
        .faq-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 2rem;
        }
        .faq-categories {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            overflow-x: auto;
            padding-bottom: 1rem;
            -webkit-overflow-scrolling: touch;
        }
        .category-tab {
            padding: 0.75rem 1.5rem;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.3s ease;
        }
        .category-tab.active {
            background: linear-gradient(90deg, #ff00ff, #00fff7);
        }
        .faq-item {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            margin-bottom: 1rem;
            overflow: hidden;
        }
        .faq-question {
            padding: 1.5rem;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 500;
        }
        .faq-question:after {
            content: '+';
            font-size: 1.5rem;
            transition: transform 0.3s ease;
        }
        .faq-item.active .faq-question:after {
            transform: rotate(45deg);
        }
        .faq-answer {
            padding: 0 1.5rem;
            max-height: 0;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .faq-item.active .faq-answer {
            padding: 0 1.5rem 1.5rem;
            max-height: 500px;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="hero-section">
        <div class="gradient-overlay"></div>
        <div class="hero-content">
            <h1>Frequently Asked Questions</h1>
            <p>Find answers to common questions about our AI Website Builder</p>
        </div>
    </section>

    <div class="faq-container">
        <div class="faq-categories">
            <div class="category-tab active" data-category="general">General</div>
            <div class="category-tab" data-category="ai">AI Features</div>
            <div class="category-tab" data-category="seo">SEO & Performance</div>
            <div class="category-tab" data-category="hosting">Hosting & Security</div>
            <div class="category-tab" data-category="billing">Billing</div>
        </div>

        <div class="faq-list" data-category="general">
            <div class="faq-item">
                <div class="faq-question">Do I need coding skills to use MobileHost.biz?</div>
                <div class="faq-answer">
                    <p>No coding skills required! Our AI-powered website builder is designed for everyone. The drag-and-drop interface and AI content generation tools make it easy to create professional websites without any technical knowledge.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">Can I connect my custom domain?</div>
                <div class="faq-answer">
                    <p>Yes! You can easily connect your existing domain or purchase a new one through us. We provide step-by-step instructions for domain configuration and offer free SSL certificates for secure connections.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">How long does it take to build a website?</div>
                <div class="faq-answer">
                    <p>With our AI-powered tools, you can have a basic website up and running in minutes. A more customized site typically takes 1-2 hours. Our AI assists with content generation and design suggestions to speed up the process.</p>
                </div>
            </div>
        </div>

        <div class="faq-list hidden" data-category="ai">
            <div class="faq-item">
                <div class="faq-question">How does the AI content generation work?</div>
                <div class="faq-answer">
                    <p>Our AI uses advanced language models to generate relevant, engaging content for your website. Simply describe your business or goals, and the AI will create customized text, headlines, and even suggest images that match your brand voice.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">Can I edit the AI-generated content?</div>
                <div class="faq-answer">
                    <p>Absolutely! All AI-generated content is fully editable. You can modify, refine, or completely rewrite any text to ensure it perfectly matches your vision and brand voice.</p>
                </div>
            </div>
        </div>

        <div class="faq-list hidden" data-category="seo">
            <div class="faq-item">
                <div class="faq-question">How does the SEO tool work?</div>
                <div class="faq-answer">
                    <p>Our built-in SEO tools analyze your content in real-time and provide actionable suggestions to improve your search engine rankings. This includes optimizing meta tags, headings, content structure, and automatically generating sitemaps and robots.txt files.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">Will my website be mobile-friendly?</div>
                <div class="faq-answer">
                    <p>Yes! All our templates are mobile-first and responsive by design. Your website will automatically adjust to look great on all devices - from smartphones to desktop computers.</p>
                </div>
            </div>
        </div>

        <div class="faq-list hidden" data-category="hosting">
            <div class="faq-item">
                <div class="faq-question">Is hosting included with my subscription?</div>
                <div class="faq-answer">
                    <p>Yes! All plans include fast, secure hosting on our Canadian servers. This includes automatic backups, SSL certificates, and 24/7 monitoring for optimal performance and security.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">Where is my website data stored?</div>
                <div class="faq-answer">
                    <p>Your website and all associated data are stored securely in Canadian data centers, ensuring fast loading times for Canadian visitors and compliance with Canadian data privacy regulations.</p>
                </div>
            </div>
        </div>

        <div class="faq-list hidden" data-category="billing">
            <div class="faq-item">
                <div class="faq-question">Can I try before I buy?</div>
                <div class="faq-answer">
                    <p>Yes! We offer a free trial that lets you explore all our features and start building your website. No credit card required to get started.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">What payment methods do you accept?</div>
                <div class="faq-answer">
                    <p>We accept all major credit cards, PayPal, and Interac e-Transfer for Canadian customers. All transactions are secure and processed in Canadian dollars.</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Category tabs
            const tabs = document.querySelectorAll('.category-tab');
            const faqLists = document.querySelectorAll('.faq-list');

            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    const category = tab.dataset.category;

                    // Update active tab
                    tabs.forEach(t => t.classList.remove('active'));
                    tab.classList.add('active');

                    // Show selected category
                    faqLists.forEach(list => {
                        if (list.dataset.category === category) {
                            list.classList.remove('hidden');
                        } else {
                            list.classList.add('hidden');
                        }
                    });
                });
            });

            // FAQ accordions
            const faqItems = document.querySelectorAll('.faq-item');

            faqItems.forEach(item => {
                const question = item.querySelector('.faq-question');
                question.addEventListener('click', () => {
                    const isActive = item.classList.contains('active');
                    
                    // Close other items
                    faqItems.forEach(i => i.classList.remove('active'));
                    
                    // Toggle clicked item
                    if (!isActive) {
                        item.classList.add('active');
                    }
                });
            });
        });
    </script>

    <?php include 'includes/footer.php'; ?>
</body>
</html>