<?php
require 'db.php';

$id = $_GET['id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category = $_POST['category'];
    $name = $_POST['name'];
    $preview = $_POST['preview'];

    $stmt = $conn->prepare("UPDATE templates SET category=?, name=?, preview=? WHERE id=?");
    $stmt->bind_param("sssi", $category, $name, $preview, $id);
    $stmt->execute();
    header("Location: admin-templates.php");
    exit();
}

$result = $conn->query("SELECT * FROM templates WHERE id=$id");
$template = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Template</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <h2>✏️ Edit Template</h2>
  <form method="POST">
    <label>Category:</label>
    <select name="category">
      <option value="blog" <?= $template['category'] == 'blog' ? 'selected' : '' ?>>Blog</option>
      <option value="portfolio" <?= $template['category'] == 'portfolio' ? 'selected' : '' ?>>Portfolio</option>
      <option value="ecommerce" <?= $template['category'] == 'ecommerce' ? 'selected' : '' ?>>eCommerce</option>
    </select><br><br>

    <label>Name:</label>
    <input type="text" name="name" value="<?= htmlspecialchars($template['name']) ?>" required><br><br>

    <label>Preview HTML:</label><br>
    <textarea name="preview" rows="10" style="width: 100%"><?= htmlspecialchars($template['preview']) ?></textarea><br>

    <button type="submit">Update</button>
  </form>
</body>
</html>
