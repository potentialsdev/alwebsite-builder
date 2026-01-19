<!-- header.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>AI SiteBuilder Admin</title>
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
    }

    .top-header {
      background: #1a1a2b;
      padding: 15px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: sticky;
      top: 0;
      z-index: 999;
    }

    .top-header h1 {
      margin: 0;
      font-size: 20px;
    }

    .top-nav {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }

    .top-nav a {
      text-decoration: none;
      color: white;
      padding: 8px 12px;
      border-radius: 6px;
      background: #2b2b44;
      transition: background 0.3s;
      font-size: 14px;
      font-weight: 500;
    }

    .top-nav a:hover {
      background: linear-gradient(90deg, #00fff7, #ff00ff);
      color: white;
    }

    .main-content {
      padding: 30px;
    }
  </style>
</head>
<body>

<div class="top-header">
  <h1>🌐 Admin Dashboard</h1>
  <div class="top-nav">
    <a href="admin.php">📝 Content Generator</a>
    <a href="admin-templates.php">📂 Templates</a>
    <a href="admin-seo-reports.php">📑 SEO Reports</a>
    <a href="user.php">👥 Users</a>
    <a href="sitemap-generator.php">🗺 Sitemap</a>
    <a href="payments.php">💳 Payments</a>
    <a href="logout.php" style="background:#ff0033;">🚪 Logout</a>
  </div>
</div>

<div class="main-content">
