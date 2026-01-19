<?php
require 'db.php';

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM ai_generated_content WHERE id = $id");
$data = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $prompt = $_POST['prompt'];
    $response = $_POST['response'];

    $stmt = $conn->prepare("UPDATE ai_generated_content SET prompt = ?, response = ? WHERE id = ?");
    $stmt->bind_param("ssi", $prompt, $response, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: adimindex.php?section=content");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Content</title>
  <style>
    body {
      background: #0f001e;
      font-family: 'Poppins', sans-serif;
      color: white;
      padding: 40px;
    }

    form {
      background: #1a1a2b;
      padding: 20px;
      border-radius: 10px;
      max-width: 600px;
      margin: auto;
    }

    textarea, input {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 6px;
      border: none;
      background: #2e2e45;
      color: white;
    }

    button {
      background: linear-gradient(90deg, #ff00ff, #00fff7);
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
    }
  </style>
</head>
<body>

  <h2>✏️ Edit AI Generated Content</h2>

  <form method="POST">
    <label>Prompt:</label>
    <textarea name="prompt" rows="3"><?= htmlspecialchars($data['prompt']) ?></textarea>

    <label>Response:</label>
    <textarea name="response" rows="6"><?= htmlspecialchars($data['response']) ?></textarea>

    <button type="submit">Update</button>
  </form>

</body>
</html>
