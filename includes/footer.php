<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="../style.css">
  <style>
    .footer-intro p {
      font-size: 16px;
      color: #ccc;
      margin-bottom: 20px;
      text-align: center;
      line-height: 1.6;
      margin-bottom: 40px;
    }
  </style>
</head>

<body>
  <footer class="ai-footer">
    <div class="footer-intro" style="text-align: center; padding: 10px 20px; max-width: 900px; margin: 0 auto;">
      <p style="font-size: 16px; line-height: 1.6; color: #ccc;">
        🚀 <strong>AI Website Builder</strong> helps you launch stunning, professional websites in minutes — powered by
        smart AI tools, sleek templates, and mobile-first designs. Whether you're a freelancer, blogger, or business
        owner, our platform gives you the creative control without the code.
      </p>
    </div>

    <div class="footer-sections">
      <div class="footer-box">
    <div class="footer-bottom">
      <p>© <?= date('Y') ?> AI SiteBuilder. All rights reserved.</p>
    </div>
  </footer>


  <script>
    function toggleFeatures() {
      const menu = document.getElementById("featuresMenu");
      menu.style.display = menu.style.display === "block" ? "none" : "block";
    }
    function toggleMenu() {
      const nav = document.getElementById("mainNav");
      nav.classList.toggle("open");
    }
  </script>
</body>

</html>

</body>

</html>