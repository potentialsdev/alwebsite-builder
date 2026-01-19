<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?auth_required=true");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>AI SiteBuilder Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: #0f001e;
      color: white;
      display: flex;
    }

    .sidebar {
      width: 240px;
      background: #1a1a2b;
      height: 100vh;
      padding: 20px;
      position: fixed;
      overflow-y: auto;
    }

    .sidebar h2 {
      font-size: 22px;
      margin-bottom: 30px;
      color: white;
      font-weight: bold;
    }

    .nav-link {
      display: block;
      color: white;
      font-weight: bold;
      text-decoration: none;
      padding: 12px 16px;
      margin-bottom: 8px;
      border-radius: 6px;
      transition: background 0.2s ease;
    }

    .nav-link:hover {
      background-color: #2e2e45;
    }

    .main-content {
      margin-left: 260px;
      padding: 30px;
      width: calc(100% - 260px);
    }

    .main-section {
      display: none;
    }

    .main-section.active {
      display: block;
    }

.logout-button {
  padding: 8px 5px;
  width: 90px;                  /* 👈 Width fix kar di */
  height: 36px;                 /* 👈 Height fix kar di */
  border: none;
  border-radius: 8px;
  background: linear-gradient(90deg, #00fff7, #ff00ff);
  color: white;
  font-weight: bold;
  cursor: pointer;
  transition: 0.3s;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);
}

  .logout-button:hover {
    background: linear-gradient(90deg, #ff00ff, #00fff7);
    transform: scale(1.03);
  }
.seo-top-button {
  display: inline-block;
  padding: 10px 20px;
  border-radius: 8px;
  background: linear-gradient(90deg, #00fff7, #ff00ff);
  color: white;
  font-weight: bold;
  font-size: 14px;
  text-decoration: none;
  box-shadow: 0 4px 10px rgba(0,0,0,0.4);
  transition: all 0.3s ease;
  margin-left:220px;
}

.seo-top-button:hover {
  opacity: 0.9;
  transform: scale(1.05);
}

  </style>
</head>
<body>

<!-- ✅ Logout Button -->
<!-- 🔘 Logout Button HTML -->
<div style="position:fixed; top:10px; right:20px; z-index:1000;">
  <form action="logout.php" method="POST">
    <button type="submit" class="logout-button">🔓 Logout</button>
  </form>
</div>
<!-- 🔘 SEO Optimizer Top Button -->
<!-- 🌟 SEO Optimizer Direct Link Button (Top Center) -->
<!-- <div style="position:fixed; top:10px; left:50%; transform:translateX(-50%); z-index:1000;">
  <a href="seo-optimizer.php" target="_blank" class="seo-top-button">✨ Open SEO Optimizer</a>
</div> -->


<div class="sidebar">
  <h2>🌐 AI SiteBuilder</h2>
  <a href="#" class="nav-link" onclick="showSection('content')">AI Content Generator</a>
  <a href="#" class="nav-link" onclick="showSection('templates')">Template library</a>
  <!-- <a href="#" class="nav-link" onclick="showSection('seo')">SEO Optimizer</a> -->
  <!-- <a href="#" class="nav-link" onclick="showSection('sitemap')">Sitemap</a> -->

   <!-- Direct SEO Optimizer link  -->
  <a href="seo-optimizer.php" class="nav-link" target="_blank">SEO Optimizer</a>
</div>

<div class="main-content">
  <div id="content" class="main-section active">
    <?php include 'contentgenerate.php'; ?>
  </div>
  <div id="templates" class="main-section">
    <?php include 'templates.php'; ?>
  </div>


</div>

<script>
  function showSection(id) {
    document.querySelectorAll('.main-section').forEach(section => {
      section.classList.remove('active');
    });
    document.getElementById(id).classList.add('active');
  }
</script>

</body>
</html>
