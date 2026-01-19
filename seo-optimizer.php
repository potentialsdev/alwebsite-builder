<?php
require 'db.php';
require 'seoopenai.php';

function fetchHTML($url) {
    return @file_get_contents($url);
}

function extractTags($html) {
    $dom = new DOMDocument();
    @$dom->loadHTML($html);

    $tags = [];

    // ✅ Meta
    $metaTags = $dom->getElementsByTagName('meta');
    foreach ($metaTags as $tag) {
        $name = $tag->getAttribute('name') ?: $tag->getAttribute('property');
        $content = $tag->getAttribute('content');
        if ($name && $content) {
            $tags['meta'][$name] = $content;
        }
    }

    // ✅ H1
    $h1 = $dom->getElementsByTagName('h1');
    $tags['h1'] = $h1->length ? $h1->item(0)->nodeValue : '';

    // ✅ Keywords
    $bodyText = strip_tags($html);
    $tags['keywords'] = array_count_values(str_word_count(strtolower($bodyText), 1));
    arsort($tags['keywords']);
    $tags['body'] = substr($bodyText, 0, 500);

    return $tags;
}

$analysis = $suggestions = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['url'])) {
    $url = trim($_POST['url']);
    $html = fetchHTML($url);

    if ($html) {
        $analysis = extractTags($html);

        $prompt = "Analyze this HTML:\n" . $analysis['body'] . "\nSuggest SEO improvements (title, meta description, h1).";
        $suggestions = callOpenAI($prompt);

        // Save to DB
        $title = $analysis['meta']['title'] ?? '';
        $desc  = $analysis['meta']['description'] ?? '';
        $h1    = $analysis['h1'] ?? '';
        $keywords = implode(", ", array_keys(array_slice($analysis['keywords'], 0, 10)));

        $stmt = $conn->prepare("INSERT INTO seo_reports (url, meta_title, meta_description, h1_tag, keywords, suggestion) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $url, $title, $desc, $h1, $keywords, $suggestions);
        $stmt->execute();
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>SEO Optimizer</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
  <style>
    

  body {
  font-family: 'Poppins', sans-serif;
  background: #0f001e;
  color: white;
  margin: 0;
  padding: 0; /* Removed padding */
}

/* Centering Wrapper */
/* Centering Wrapper */
.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 40px 20px;
}

h2 {
  background: linear-gradient(90deg, #ff00ff, #00fff7);
  -webkit-background-clip: text;
  color: transparent;
  margin-top: 20px;
 
}

.card {
  background: #1a1a2b;
  padding: 20px;
  border-radius: 12px;
  margin-top: 20px;
   margin-left: 10px;
}

input[type='url'] {
  padding: 12px;
  width: 100%;
  margin-top: 10px;
  background: #19192a;
  color: white;
  border-radius: 8px;
  border: 1px solid #444;
 
}
form {
  margin-top: 20px;
}
form label {
  display: block;
  margin-top: 20px;
}


button {
  padding: 12px;
  width: 100%;
  margin-top: 10px;
  background: #19192a;
  color: white;
  border-radius: 8px;
  border: 1px solid #444;
  cursor: pointer;
}

pre {
  white-space: pre-wrap;
  color: #ccc;
}

.top-keywords span {
  background: #333;
  padding: 4px 8px;
  margin-right: 8px;
  border-radius: 6px;
  display: inline-block;
}

.analyze-btn {
  padding: 10px 20px;
  background: linear-gradient(90deg, #00fff7, #ff00ff);
  border: none;
  border-radius: 8px;
  color: white;
  font-weight: bold;
  cursor: pointer;
  box-shadow: 0 2px 8px rgba(0,0,0,0.4);
  transition: all 0.3s ease;
  margin-top: 25px;
  white-space: nowrap;
  width: 100px;
}

.analyze-btn:hover {
  transform: scale(1.05);
  opacity: 0.9;
}


  </style>
</head>
<body>
    <!-- Header  -->
<header class="header">
  <div class="logo">🌐 AI SiteBuilder</div>
</header>
 <div class="container">
  <h2>🔍 SEO Optimizer</h2>

  <form method="POST">
    <label>🌐 Enter a Page URL:</label>
    <input type="url" name="url" placeholder="https://example.com" required>
    <button class="analyze-btn" type="submit">Analyze</button>
  </form>

  <?php if ($analysis): ?>
    <div class="card">
      <h3>📊 Page Analysis</h3>
      <strong>Meta Tags:</strong>
      <pre><?= print_r($analysis['meta'], true) ?></pre>
      <strong>H1 Tag:</strong> <?= htmlspecialchars($analysis['h1']) ?><br><br>
      <strong>Top Keywords:</strong><br>
      <div class="top-keywords">
        <?php foreach (array_slice($analysis['keywords'], 0, 10) as $word => $count): ?>
          <span><?= htmlspecialchars($word) ?> (<?= $count ?>)</span>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>

  <?php if ($suggestions): ?>
    <div class="card">
      <h3>✨ AI SEO Suggestions</h3>
      <pre><?= htmlspecialchars($suggestions) ?></pre>
    </div>
  <?php endif; ?>
</div>

<!-- footer  -->
<?php include("includes/footer.php"); ?>


</body>
</html>
