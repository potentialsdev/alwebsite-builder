<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>AI SiteBuilder Admin Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
    }
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: #0f001e;
      color: white;
      display: flex;
    }

    .sidebar {
      width: 200px;
      background: #1a1a2b;
      height: 100vh;
      padding: 20px;
      position: fixed;
      overflow-y: auto;
    }

    .sidebar h2 {
      font-size: 18px;
      margin-bottom: 25px;
      color: #fff;
    }

    .nav-btn {
      width: 100%;
      padding: 10px 15px;
      margin-bottom: 10px;
      background: #292944;
      color: white;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .nav-btn:hover {
      background: linear-gradient(90deg, #00fff7, #ff00ff);
      color: black;
    }

    .main-content {
      margin-left: 220px;
      padding: 30px;
      width: calc(100% - 220px);
    }

    .main-section {
      display: none;
    }

    .main-section.active {
      display: block;
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h2>🌐 Admin Dashboard</h2>
    <button class="nav-btn" onclick="showSection('content')">📝 Content</button>
    <button class="nav-btn" onclick="showSection('templates')">📂 Templates</button>
    <button class="nav-btn" onclick="showSection('seo_reports')">📑 SEO Reports</button>
    <button class="nav-btn" onclick="showSection('users')">👥 Users</button>
    
  <!-- ✅ Payments & Sitemap as simple link-buttons -->
  <a href="payments.php"><button class="nav-btn">💳 Payments</button></a>
    <a href="admin-sites.php"><button class="nav-btn">💳 Sites Builder</button></a>
  <a href="sitemap-generator.php"><button class="nav-btn">🗺️ Sitemap</button></a>  <!-- ✅ Button -->
    <a href="logout.php" class="nav-btn" style="background:#ff0033;">🚪 Logout</a>
  </div>

  <!-- Main Content Area -->
  <div class="main-content">
    <div id="content" class="main-section active">
      <?php include 'admin.php'; ?>
    </div>
    <div id="templates" class="main-section">
      <?php include 'admin-templates.php'; ?>
    </div>
    <div id="seo_reports" class="main-section">
      <?php include 'admin-seo-reports.php'; ?>
    </div>
    <div id="users" class="main-section">
      <?php include 'user.php'; ?>
    </div>
  </div>

  <!-- JavaScript -->
  <script>
  function showSection(id) {
    document.querySelectorAll('.main-section').forEach(function (section) {
      section.classList.remove('active');
    });
    const target = document.getElementById(id);
    if (target) {
      target.classList.add('active');
    }
  }

  // Auto-select tab based on ?section= from URL
  const urlParams = new URLSearchParams(window.location.search);
  const section = urlParams.get('section') || 'content';
  showSection(section);
</script>


</body>
</html>
