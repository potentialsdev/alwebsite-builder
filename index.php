<?php
// Set secure session parameters before session start
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 1);

session_start();

require 'db.php'; // your DB connection

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subscribe'])) {
  $email = trim($_POST['email']);

  if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $stmt = $conn->prepare("INSERT IGNORE INTO newsletter_subscribers (email) VALUES (?)");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    header("Location: " . $_SERVER['PHP_SELF'] . "?subscribed=1");
    exit;
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Instantly build and optimize your website using AI. MobileHost.biz offers a complete web builder and SEO tool for Canadian businesses.">
  <title>Create AI-Driven Websites & Rank Higher | MobileHost.biz</title>
  <link href="style.css?v=1.0" rel="stylesheet">
  <style>
  .pragrah{
     margin-bottom: 30px;
  }
  </style>
</head>

<body>
  <!-- Header  -->

  <?php include("includes/header.php"); ?>
  <!-- HeroBanner Section -->
  <section class="hero-section">
    <!-- Pink gradient overlay -->
    <div class="gradient-overlay"></div>

    <div class="hero-content">
      <h1>Build & Launch Smarter Websites — Powered by AI</h1>
      <p>Create beautiful, responsive websites in minutes with our AI Website Builder & built-in SEO Optimizer — fully integrated with MobileHost.biz hosting. No coding. No stress. Just results.</p>
      <ul class="key-features">
        <li>✨ AI-generated content, layouts, and images</li>
        <li>🔍 Real-time SEO optimization suggestions</li>
        <li>🧩 Drag-and-drop editor with prebuilt templates</li>
        <li>📱 100% mobile-friendly & blazing fast</li>
        <li>🇨🇦 Hosted securely on MobileHost.biz servers</li>
      </ul>
      <div class="cta-buttons">
      <div>
        <a href="builder.php" onclick="return handleAuthClick('builder.php')" class="hero-button primary">Start Building for Free</a>
        
      </div>
      <div>
        <a href="#demo-video" class="hero-button secondary">Watch Demo</a>
        
      </div>
    </div>
    </div>

    <div class="hero-image">
      <img src="assets/bannerImg.png" alt="AI Website Builder" />
    </div>
  </section>

  <!-- VR Cards Section -->
  <section class="vr-section">
    <div class="card-container">
      <div class="vr-card">
        <img src="assets/image1.png" alt="VR Card 1">
      </div>
      <div class="vr-card">
        <img src="assets/image2.png" alt="VR Card 2">
      </div>
      <div class="vr-card">
        <img src="assets/image3.png" alt="VR Card 3">
      </div>
    </div>
  </section>

  <!-- Metaverse Section -->
  <section class="metaverse-section">
    <h1>Smart Features for Effortless Website Creation & SEO</h1>
    <div class="meta-images">
      <img src="assets/image7.png" alt="VR1" />
      <img src="assets/image6.png" alt="VR2" />
      <img src="assets/image5.png" alt="VR3" />
    </div>

    <div class="meta-content">
      <h2>
        <span class="meta-title-main">Create AI-Driven Websites & Rank Higher | UltimateIDEApp.com</span>
      </h2>
      <p>
      Instantly build and optimize your website using AI. UltimateIDEApp.com offers a complete web builder and SEO tool for Canadian businesses.
      </p>
      <a href="pricing-plans.php" onclick="return handleAuthClick('pricing-plans.php')" class="meta-button">Buy Now</a>
    </div>
  </section>

  <!-- Touch Reality Section -->
  <section class="touch-section">
    <h1 class="touch-heading">
      
      <strong>Explore Our AI Website Templates | UltimateIDEApp.com</strong>
    </h1>
    <div class="touch">
      <div class="touch-left">
        <p>
        Choose from professionally designed templates for blogs,<br> online stores, portfolios, and more — all mobile-friendly <br>and SEO-ready.
        </p>
        <a href="builder.php" class="touch-button">Play Now</a>
      </div>

      <div class="touch-right">
        <div class="image-bg-shape">
          <img src="assets/round.png" alt="VR User" />
        </div>
      </div>
    </div>
  </section>

  <section class="testimonial-section">
    <h1>What Our Users Say</h1>

    <div class="testimonial-cards">
      <div class="testimonial-card">
        <img src="https://i.pravatar.cc/100?img=1" alt="User 1">
        <h3>Sarah Blake</h3>
        <p class="title">AR Developer</p>
        <p class="quote">"This VR experience changed how I see the digital world. Absolute game-changer!"</p>
      </div>

      <div class="testimonial-card">
        <img src="https://i.pravatar.cc/100?img=5" alt="User 2">
        <h3>James Liu</h3>
        <p class="title">Tech Blogger</p>
        <p class="quote">"The interface, the immersion, the design – all felt futuristic and flawless."</p>
      </div>

      <div class="testimonial-card">
        <img src="https://i.pravatar.cc/100?img=8" alt="User 3">
        <h3>Anika Rao</h3>
        <p class="title">Product Designer</p>
        <p class="quote">"Never thought virtual reality could feel this real. The platform is 🔥!"</p>
      </div>
    </div>
  </section>

  <!-- Newsletter Section -->
  <div class="newsletter-page">
    <div class="newsletter-box">
      <h2 class="newsletter-heading">SUBSCRIBE TO OUR NEWSLETTER</h2>
      <p class="newsletter-text">
        Stay updated with the latest features, tips & offers from AI SiteBuilder.
      </p>

      <form method="POST" style="margin-top: 15px;">
        <div class="newsletter-input-wrapper">
          <input type="email" name="email" placeholder="Enter your email" class="newsletter-input" required />
          <button type="submit" name="subscribe" class="subscribe-button">Subscribe</button>
        </div>
      </form>

      <?php if (isset($_GET['subscribed']) && $_GET['subscribed'] == '1'): ?>
        <script>
          alert("✅ You have successfully subscribed to the newsletter!");

          // This removes the URL parameter so alert doesn't show again on refresh
          if (history.replaceState) {
            const url = new URL(window.location.href);
            url.searchParams.delete('subscribed');
            window.history.replaceState({}, document.title, url.toString());
          }
        </script>
      <?php endif; ?>

    </div>
  </div>

  <!-- footer  -->
  <?php include("includes/footer.php"); ?>

  <script src="script.js"></script>
  <script>
    window.onload = function() {
      const urlParams = new URLSearchParams(window.location.search);
      if (urlParams.get('auth_required')) {
        openModal('login');
        sessionStorage.setItem('redirectAfterLogin', 'builder.php');
      }
    };

    function handleAuthClick(targetPage) {
      const isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
      if (!isLoggedIn) {
        openModal('login');
        sessionStorage.setItem('redirectAfterLogin', targetPage);
        return false;
      }
      return true;
    }


  </script>

</body>

</html>