<?php
require 'db.php';       // ✅ MySQL database connection
require 'openai.php';   // ✅ OpenAI API call functions

$textOutput = $imageURL = $layoutOutput = "";

// Save generated response to DB
function saveToDB($conn, $type, $prompt, $response) {
    $stmt = $conn->prepare("INSERT INTO ai_generated_content (prompt_type, prompt, response) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $type, $prompt, $response);
    $stmt->execute();
    $stmt->close();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // TEXT
    if (!empty($_POST['text_prompt'])) {
        $prompt = trim($_POST['text_prompt']);
        $textOutput = callOpenAI($prompt, 'text');
        saveToDB($conn, 'text', $prompt, $textOutput);
    }

    // IMAGE
    if (!empty($_POST['image_prompt'])) {
        $prompt = trim($_POST['image_prompt']);
        $imageURL = callOpenAI($prompt, 'image');
        saveToDB($conn, 'image', $prompt, $imageURL);
    }

    // LAYOUT
    if (!empty($_POST['layout_prompt'])) {
        $prompt = trim($_POST['layout_prompt']);
        $layoutOutput = callOpenAI("Suggest a web layout for: " . $prompt, 'text');
        saveToDB($conn, 'layout', $prompt, $layoutOutput);
    }
}
?>



<!DOCTYPE html>
<html>
<head>
    <title>AI Content Generator</title>
<style>
.ai-section {
  font-family: 'Poppins', sans-serif;
  color: white;
  max-width: 900px;
  margin: 40px auto;
  background: #1a1a2b;
  padding: 30px;
  border-radius: 12px;
  
}

.ai-section h2 {
  text-align: center;
  margin-bottom: 20px;
  font-size: 26px;
  font-weight: 600;
}

textarea {
  width: 90%;
  height: 180px;
  padding: 15px;
  font-size: 16px;
  border-radius: 12px;
  background-color: #19192a;
  border: 2px solid transparent;
  background-image: 
    linear-gradient(#19192a, #19192a),   /* Inner BG */
    linear-gradient(90deg, #ff00ff, #00fff7);  /* Border Gradient */
  background-origin: border-box;
  background-clip: padding-box, border-box;
  color: white;
  resize: vertical;
  margin: 0 auto 15px auto;
  display: block;
}

button {
  width: 200px;
  background: linear-gradient(90deg, #ff00ff, #00fff7);
  color: white;
  padding: 10px 20px;
  border-radius: 8px;
  border: none;
  font-weight: bold;
  font-size: 14px;
  cursor: pointer;
  display: block;
  margin: 0 auto 30px;
}

button:hover {
  opacity: 0.9;
}

.output {
  background: #2a2a3b;
  padding: 15px;
  border-radius: 8px;
  margin-bottom: 30px;
}

.output img {
  max-width: 100%;
  border-radius: 8px;
}
</style>

<div class="ai-section">
  <form method="POST">
    <!-- Text Generator -->
    <h2>📝 Text Generator</h2>
    <textarea name="text_prompt" placeholder="Enter your prompt for text generation..."></textarea>
    <button type="submit">Generate Text</button>
    <?php if ($textOutput): ?>
      <div class="output">
        <h4>Generated Text:</h4>
        <p><?= nl2br(htmlspecialchars($textOutput)) ?></p>
      </div>
    <?php endif; ?>

    <!-- Image Generator -->
    <h2>🖼️ Image Generator</h2>
    <textarea name="image_prompt" placeholder="Describe the image you want..."></textarea>
    <button type="submit">Generate Image</button>
    <?php if ($imageURL): ?>
      <div class="output">
        <h4>Generated Image:</h4>
        <img src="<?= $imageURL ?>" alt="Generated Image">
      </div>
    <?php endif; ?>

    <!-- Layout Suggestion -->
    <h2>📐 Layout Suggestion</h2>
    <textarea name="layout_prompt" placeholder="e.g. portfolio homepage with gallery and contact form"></textarea>
    <button type="submit">Generate Layout</button>
    <?php if ($layoutOutput): ?>
      <div class="output">
        <h4>Suggested Layout:</h4>
        <p><?= nl2br(htmlspecialchars($layoutOutput)) ?></p>
      </div>
    <?php endif; ?>
  </form>
</div>
