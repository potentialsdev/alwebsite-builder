<?php
require 'includes/session_security.php';
check_session_security();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Features for Effortless Website Creation & SEO</title>
    <meta name="description" content="Explore AI content generation, real-time SEO optimization, and one-click publishing with MobileHost.biz's web builder.">
    <link href="style.css" rel="stylesheet">
    <style>
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            padding: 2rem;
        }
        .feature-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 2rem;
            transition: transform 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-5px);
        }
        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        .feature-title {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            background: linear-gradient(90deg, #ff00ff, #00fff7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="hero-section">
        <div class="gradient-overlay"></div>
        <div class="hero-content">
            <h1>Smart Features for Effortless Website Creation & SEO</h1>
            <p>Build your dream website with powerful AI tools and real-time optimization</p>
        </div>
    </section>

    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon">🎨</div>
            <h3 class="feature-title">Drag-and-Drop Editor</h3>
            <p>Intuitive visual builder with real-time preview. Move elements freely, adjust layouts, and see changes instantly.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">🤖</div>
            <h3 class="feature-title">AI Content Generation</h3>
            <p>Powered by OpenAI technology. Generate engaging copy, headlines, and product descriptions tailored to your brand.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">📱</div>
            <h3 class="feature-title">Mobile-First Templates</h3>
            <p>Responsive designs that look perfect on all devices. Automatically optimized for speed and user experience.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">🔍</div>
            <h3 class="feature-title">Real-Time SEO Analyzer</h3>
            <p>Get instant optimization tips, meta tag suggestions, and content recommendations while you build.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">🗺️</div>
            <h3 class="feature-title">SEO Tools Suite</h3>
            <p>Auto-generated sitemaps, robots.txt configuration, and Google Search Console integration for better rankings.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">💾</div>
            <h3 class="feature-title">Smart File Management</h3>
            <p>Secure file storage with automatic versioning, backups, and easy media organization tools.</p>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>