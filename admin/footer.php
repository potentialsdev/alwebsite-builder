<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Simple Footer</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <style>
    body, html {
      margin: 0;
      padding: 0;
      font-family: 'Poppins', sans-serif;
    }

    .ai-footer {
      background: linear-gradient(135deg, #1f0036, #000000);
      color: #ccc;
      padding: 20px 0;
      text-align: center;
      font-size: 14px;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      width: 100%;
    }

    .ai-footer p {
      margin: 0;
      color: #999;
    }
  </style>
</head>
<body>

  <!-- Page content here -->

  <footer class="ai-footer">
    <p>© <?= date('Y') ?> AI SiteBuilder. All rights reserved.</p>
  </footer>

</body>
</html>
