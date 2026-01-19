<?php
session_start();
require 'db.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$result = $conn->query("SELECT * FROM generated_sites ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin - Generated Sites</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #111;
      color: #eee;
      padding: 40px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: #222;
      margin-top: 30px;
    }

    th, td {
      padding: 12px;
      border: 1px solid #444;
      text-align: left;
    }

    a {
      color: #00e5ff;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
    }

    h2 {
      margin-bottom: 20px;
    }

    .btn-delete {
      color: #ff4444;
    }
  </style>
</head>
<body>
  <h2>🌐 All AI Generated Sites</h2>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Site Name</th>
        <th>Prompt</th>
        <th>ZIP</th>
        <th>Created</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['site_name']) ?></td>
          <td><?= htmlspecialchars(substr($row['prompt'], 0, 50)) ?>...</td>
          <td><a href="<?= $row['zip_path'] ?>" download>Download</a></td>
          <td><?= $row['created_at'] ?></td>
          <td>
            <a class="btn-delete" href="websitebuilder.php?delete=<?= $row['folder_name'] ?>" onclick="return confirm('Delete this site?')">🗑 Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</body>
</html>
