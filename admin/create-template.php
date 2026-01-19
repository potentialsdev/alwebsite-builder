<?php
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $category = $_POST['category'];
  $name = $_POST['name'];
  $preview = $_POST['preview'];
  $filePath = '';
  $imagePath = '';

  if (!empty($_FILES['template_file']['name'])) {
    $filePath = 'uploads/' . basename($_FILES['template_file']['name']);
    move_uploaded_file($_FILES['template_file']['tmp_name'], $filePath);
  }

  if (!empty($_FILES['preview_image']['name'])) {
    $imagePath = 'uploads/' . basename($_FILES['preview_image']['name']);
    move_uploaded_file($_FILES['preview_image']['tmp_name'], $imagePath);
  }

  $stmt = $conn->prepare("INSERT INTO templates (category, name, preview, file_path, preview_image) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("sssss", $category, $name, $preview, $filePath, $imagePath);
  $stmt->execute();
  $stmt->close();

  header("Location: admin-templates.php");
  exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Create Template</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #0f001e;
      color: white;
      padding: 40px;
    }
    input, textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 8px;
      border: none;
    }
    button {
      padding: 10px 20px;
      border: none;
      border-radius: 6px;
      background: linear-gradient(90deg, #ff00ff, #00fff7);
      color: white;
      font-weight: bold;
      cursor: pointer;
    }
  </style>
</head>
<body>
  <h2>➕ Upload New Template</h2>
  <form method="POST" enctype="multipart/form-data">
    <label>Category</label>
    <select name="category" required>
      <option value="Blog">Blog</option>
      <option value="Portfolio">Portfolio</option>
      <option value="Ecommerce">Ecommerce</option>
    </select>
    <label>Template Name</label>
    <input type="text" name="name" required>
    <label>Description</label>
    <textarea name="preview" rows="4"></textarea>
    <label>Upload Template File (zip/html)</label>
    <input type="file" name="template_file">
    <label>Preview Image</label>
    <input type="file" name="preview_image">
    <button type="submit">Upload</button>
  </form>
</body>
</html>
