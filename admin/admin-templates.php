<?php
require 'db.php';

// ✅ Handle delete action first
$message = '';
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $get = $conn->query("SELECT file_path, preview_image FROM templates WHERE id = $id")->fetch_assoc();

  if ($get) {
    if (!empty($get['file_path']) && file_exists($get['file_path'])) {
      unlink($get['file_path']);
    }
    if (!empty($get['preview_image']) && file_exists($get['preview_image'])) {
      unlink($get['preview_image']);
    }

    $conn->query("DELETE FROM templates WHERE id = $id");
    $message = "✅ Template deleted successfully.";
  } else {
    $message = "⚠️ Template not found.";
  }
}

// ✅ Get all templates after deletion
$result = $conn->query("SELECT * FROM templates ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin - Template Library</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #0f001e;
      color: white;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 40px 20px;
    }

    h2 {
      background: linear-gradient(90deg, #ff00ff, #00fff7);
      -webkit-background-clip: text;
      color: transparent;
      font-size: 26px;
      margin-bottom: 20px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: #1a1a2b;
      border-radius: 8px;
      overflow: hidden;
    }

    th, td {
      padding: 12px 15px;
      border-bottom: 1px solid #333;
    }

    th {
      background: #272742;
    }

    .btn {
      text-decoration: none;
      padding: 6px 12px;
      border-radius: 4px;
      font-size: 13px;
      font-weight: bold;
      margin-right: 5px;
    }

    .edit-btn { background: #00bcd4; color: #fff; }
    .delete-btn { background: #f44336; color: #fff; }
    .create-btn {
      background: #4CAF50;
      color: white;
      margin-bottom: 20px;
      display: inline-block;
      padding: 8px 14px;
    }

    img {
      border-radius: 6px;
      margin-top: 6px;
    }

    .alert {
      background: #222;
      padding: 12px 18px;
      border-left: 4px solid #00ffc3;
      margin-bottom: 20px;
      border-radius: 8px;
    }
  </style>
</head>
<body>
<div class="container">
  <h2>🧩 Template Library - Admin</h2>

  <?php if ($message): ?>
    <div class="alert"><?= $message ?></div>
  <?php endif; ?>

  <a href="create-template.php" class="btn create-btn">➕ Add New Template</a>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Category</th>
        <th>Name</th>
        <th>Preview</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['category']) ?></td>
          <td><?= htmlspecialchars($row['name']) ?></td>
          <td>
            <?= htmlspecialchars(substr($row['preview'], 0, 50)) ?>...<br>
            <?php if ($row['preview_image']): ?>
              <img src="<?= $row['preview_image'] ?>" width="100"><br>
            <?php endif; ?>
            <?php if ($row['file_path']): ?>
              <a href="<?= $row['file_path'] ?>" download style="color:#4CAF50;">📥 Download</a>
            <?php endif; ?>
          </td>
          <td>
            <a href="edit-template.php?id=<?= $row['id'] ?>" class="btn edit-btn">✏️ Edit</a>
            <a href="<?= $_SERVER['PHP_SELF'] ?>?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this template?');" class="btn delete-btn">🗑️ Delete</a>
          </td>
        </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="5" style="text-align:center;">No templates found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
</body>
</html>
