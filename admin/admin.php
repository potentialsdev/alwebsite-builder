<?php
require 'db.php';

// Delete Record
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM ai_generated_content WHERE id = $id");
    header("Location: admin.php");
    exit();
}

// Get all records
$result = $conn->query("SELECT * FROM ai_generated_content ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Panel - AI Content</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <style>
    body {
  font-family: 'Poppins', sans-serif;
  background: #0f001e;
  color: white;
  margin: 0;
  padding: 14px; /* Removed padding */
}

    table {
      width: 100%;
      border-collapse: collapse;
      background: #1a1a2b;
      border-radius: 8px;
      overflow: hidden;
      margin-top: 20px;
    }

    th, td {
      padding: 12px 15px;
      border-bottom: 1px solid #333;
    }

    th {
      background: #272742;
    }

    a.btn {
      text-decoration: none;
      padding: 6px 12px;
      border-radius: 4px;
      font-size: 13px;
      font-weight: bold;
      margin-right: 5px;
    }

    .edit-btn {
      background: #00bcd4;
      color: #fff;
    }

    .delete-btn {
      background: #f44336;
      color: #fff;
    }

    .create-btn {
      background: #4CAF50;
      color: white;
      padding: 8px 14px;
      display: inline-block;
      margin-bottom: 20px;
      text-decoration: none;
      border-radius: 6px;
    }

    h2 {
      margin-bottom: 10px;
    }
  </style>
</head>
<body>

  <h2>🛠️ Admin Panel - Generated AI Content</h2>

  <a href="create.php" class="create-btn">➕ Create New</a>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Type</th>
        <th>Prompt</th>
        <th>Response</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= ucfirst($row['prompt_type']) ?></td>
        <td><?= htmlspecialchars($row['prompt']) ?></td>
        <td style="max-width:300px; overflow:auto;"><?= nl2br(htmlspecialchars(substr($row['response'], 0, 300))) ?>...</td>
        <td>
          <a href="edit.php?id=<?= $row['id'] ?>" class="btn edit-btn">Edit</a>
          <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this?');" class="btn delete-btn">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

</body>
</html>
