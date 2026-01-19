<?php
require 'includes/session_security.php';
check_session_security();
require 'db.php';
$categories = ['Blog', 'Business', 'eCommerce', 'Portfolio', 'Personal/Resume', 'Nonprofit'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Our AI Website Templates | MobileHost.biz</title>
    <meta name="description" content="Choose from professionally designed templates for blogs, online stores, portfolios, and more — all mobile-friendly and SEO-ready.">
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #0f001e;
      color: white;
      margin: 0;
    }

    .category-filter {
      display: flex;
      gap: 1rem;
      padding: 2rem;
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
    }

    .category-btn {
      padding: 0.5rem 1rem;
      border: 1px solid #00fff7;
      border-radius: 20px;
      background: transparent;
      color: #fff;
      cursor: pointer;
      transition: all 0.3s ease;
      white-space: nowrap;
    }

    .category-btn:hover,
    .category-btn.active {
      background: #00fff7;
      color: #0f001e;
    }

    h2 {
      font-size: 30px;
      background: linear-gradient(90deg, #ff00ff, #00fff7);
      -webkit-background-clip: text;
      color: transparent;
      margin-bottom: 30px;
    }

    h3 {
      margin-top: 50px;
      font-size: 22px;
      background: linear-gradient(90deg, #00fff7, #ff00ff);
      -webkit-background-clip: text;
      color: transparent;
    }

    .template-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }

    .card {
      background: #1a1a2b;
      padding: 20px;
      border-radius: 12px;
      text-align: center;
      transition: transform 0.3s ease;
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card img {
      width: 100%;
      height: 140px;
      object-fit: cover;
      border-radius: 6px;
      cursor: pointer;
    }

    .card h4 {
      margin: 10px 0 5px;
      font-size: 16px;
    }

    .card p {
      font-size: 13px;
      color: #ccc;
      min-height: 40px;
    }

    .buttons {
      margin-top: 10px;
    }

    .download {
      display: inline-block;
      background: linear-gradient(90deg, #00fff7, #ff00ff);
      padding: 8px 12px;
      border-radius: 6px;
      text-decoration: none;
      color: white;
      font-size: 13px;
      margin: 3px;
    }

    /* Modal Styles */
    .preview-modal {
      display: none;
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.9);
      justify-content: center;
      align-items: center;
      z-index: 1000;
    }

    .preview-modal img {
      max-width: 90%;
      max-height: 90%;
      border-radius: 10px;
    }

    .preview-modal span {
      position: absolute;
      top: 20px;
      right: 30px;
      font-size: 28px;
      color: #fff;
      cursor: pointer;
    }
  </style>
</head>
<body>
  <h2>🧩 Template Library</h2>

  <?php foreach ($categories as $cat): ?>
    <h3>📂 <?= $cat ?> Templates</h3>
    <div class="template-grid">
      <?php
      $res = $conn->query("SELECT * FROM templates WHERE category = '$cat' ORDER BY created_at DESC LIMIT 6");
      while ($row = $res->fetch_assoc()):
      ?>
        <div class="card">
          <?php if ($row['preview_image']): ?>
            <img src="<?= htmlspecialchars($row['preview_image']) ?>" alt="Preview" onclick="showPreview('<?= htmlspecialchars($row['preview_image']) ?>')">
          <?php endif; ?>
          <h4><?= htmlspecialchars($row['name']) ?></h4>
          <p><?= htmlspecialchars(substr($row['preview'], 0, 60)) ?>...</p>
          <div class="buttons">
            <a class="download" href="<?= htmlspecialchars($row['file_path']) ?>" download>📥 Download</a>
            <?php if (!empty($row['preview_url'])): ?>
              <a class="download" href="<?= htmlspecialchars($row['preview_url']) ?>" target="_blank">🔗 Preview</a>
            <?php endif; ?>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php endforeach; ?>

  <!-- 🔍 Preview Modal -->
  <div class="preview-modal" id="previewModal">
    <span onclick="closePreview()">&times;</span>
    <img id="previewImg" src="" alt="Preview Full">
  </div>

  <script>
    function showPreview(src) {
      document.getElementById('previewImg').src = src;
      document.getElementById('previewModal').style.display = 'flex';
    }

    function closePreview() {
      document.getElementById('previewModal').style.display = 'none';
    }

    document.getElementById('previewModal').addEventListener('click', function(e) {
      if (e.target.id === 'previewModal') {
        closePreview();
      }
    });
  </script>
</body>
</html>
