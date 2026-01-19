<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $type = $_POST['prompt_type'];
    $prompt = $_POST['prompt'];
    $response = $_POST['response'];

    $stmt = $conn->prepare("INSERT INTO ai_generated_content (prompt_type, prompt, response) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $type, $prompt, $response);
    $stmt->execute();
    $stmt->close();

    header("Location: adimindex.php?section=content");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Create New AI Content</title>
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

    input, textarea, select {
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

  <h2>➕ Create New AI Content</h2>

  <form method="POST">
    <label>Prompt Type:</label>
    <select name="prompt_type">
      <option value="text">Text</option>
      <option value="image">Image</option>
      <option value="layout">Layout</option>
    </select>

    <label>Prompt:</label>
    <textarea name="prompt" rows="3" required></textarea>

    <label>Response:</label>
    <textarea name="response" rows="6" required></textarea>

    <button type="submit">Add Record</button>
  </form>

</body>
</html>
