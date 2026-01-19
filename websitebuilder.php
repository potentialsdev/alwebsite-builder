<?php
session_start();

// Handle delete request
if (isset($_GET['delete'])) {
    $folder = __DIR__ . "/websites/" . basename($_GET['delete']);
    $zip = $folder . ".zip";

    function deleteFolder($folder)
    {
        if (!is_dir($folder))
            return;
        $files = array_diff(scandir($folder), ['.', '..']);
        foreach ($files as $file) {
            $path = "$folder/$file";
            is_dir($path) ? deleteFolder($path) : unlink($path);
        }
        rmdir($folder);
    }

    deleteFolder($folder);
    if (file_exists($zip))
        unlink($zip);

    $_SESSION['message'] = "Website deleted successfully.";
    header("Location: websitebuilder.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prompt = $_POST['prompt'] ?? '';
    $siteName = $_POST['site_name'] ?? '';

    if (empty($prompt) || empty($siteName)) {
        die('Prompt or site name missing!');
    }

    $apiKey = 'sk-proj-...'; // 🔐 Replace with your real OpenAI key

    $enhancedPrompt = <<<EOT
[... your long GPT prompt ...]
EOT;

    $ch = curl_init('https://api.openai.com/v1/chat/completions');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        "Authorization: Bearer $apiKey"
    ]);
    $data = [
        'model' => 'gpt-4',
        'messages' => [['role' => 'user', 'content' => $enhancedPrompt]],
        'temperature' => 0.6,
        'max_tokens' => 4096,
    ];
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    $response = curl_exec($ch);
    curl_close($ch);

    $result = json_decode($response, true);
    $responseContent = $result['choices'][0]['message']['content'] ?? '';

    $safeName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $siteName);
    $siteFolder = __DIR__ . "/websites/" . $safeName;
    if (!file_exists($siteFolder))
        mkdir($siteFolder, 0777, true);

    preg_match_all('/<!DOCTYPE html>.*?(<\/html>)/is', $responseContent, $matches);
    $pages = $matches[0];

    $pageNames = ['index.html', 'about.html', 'contact.html'];
    $_SESSION['page_links'] = [];

    foreach ($pages as $i => $page) {
        $filename = $pageNames[$i] ?? "page{$i}.html";
        $fullPath = "$siteFolder/$filename";
        file_put_contents($fullPath, $page);
        $_SESSION['page_links'][] = "websites/$safeName/$filename";
    }

    $zipPath = "$siteFolder.zip";
    $zip = new ZipArchive();
    $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($siteFolder));
    foreach ($files as $file) {
        if (!$file->isDir()) {
            $filePath = $file->getRealPath();
            $relativePath = substr($filePath, strlen($siteFolder) + 1);
            $zip->addFile($filePath, $relativePath);
        }
    }
    $zip->close();

    $_SESSION['site_folder'] = $safeName;
    $_SESSION['zip_path'] = $zipPath;

    header("Location: websitebuilder.php");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>AI Website Builder</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #0f001e;
            color: white;
            /* padding: 20px; */
            margin: 0;
        }

        .content {
            padding: 40px 20px;
        }

        h2,
        h3 {
            color: #fff;
            margin-bottom: 8px;
        }

        label {
            margin-bottom: 8px;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            background: #1a1a2b;
            color: #fff;
            border: 1px solid #333;
            border-radius: 5px;
        }

        input::placeholder,
        textarea::placeholder {
            color: #bbb;
        }

        button {
            background: #00bcd4;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            margin-bottom: 15px;
        }

        button:hover {
            background: linear-gradient(90deg, #00fff7, #ff00ff);
            color: black;
        }

        .preview {
            background: #1a1a2b;
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
            box-shadow: 0 4px 10px rgba(0, 255, 247, 0.1);
        }

        .preview iframe {
            width: 100%;
            height: 400px;
            border: 1px solid #333;
            background: none;
        }

        .links a {
            margin-right: 15px;
            color: #00fff7;
            text-decoration: none;
            font-weight: bold;
        }

        .links a:hover {
            text-decoration: underline;
        }

        .message {
            color: #00e676;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <?php include 'includes/header.php'; ?>
    <div class="content">

        <!-- <h2>🌐 AI Website Builder</h2> -->

        <?php if (isset($_SESSION['message'])): ?>
            <p class="message"><?php echo $_SESSION['message'];
            unset($_SESSION['message']); ?></p>
        <?php endif; ?>

        <form method="post">
            <label>🔤 Website Name:</label>
            <input type="text" name="site_name" placeholder="My Portfolio" required>

            <label>💡 Website Prompt / Idea:</label>
            <textarea name="prompt" rows="5"
                placeholder="Example: Personal portfolio with about, skills, projects, and contact sections."
                required></textarea>

            <button type="submit">Generate Website 🌐</button>
        </form>

        <?php if (isset($_SESSION['page_links'])): ?>
            <div class="preview">
                <h3>📄 Preview:</h3>
                <iframe src="<?php echo $_SESSION['page_links'][0]; ?>"></iframe>
            </div>
            <br>
            <!-- <div class="links">
        <?php foreach ($_SESSION['page_links'] as $link): ?>
            <a href="<?php echo $link; ?>" target="_blank">🌍 Open <?php echo basename($link); ?></a>
        <?php endforeach; ?>
        <br><br>
        <a href="<?php echo $_SESSION['zip_path']; ?>" download>⬇️ Download ZIP</a> |
        <a href="?delete=<?php echo $_SESSION['site_folder']; ?>" onclick="return confirm('Delete this website?')">🗑️ Delete</a>
    </div> -->
        <?php endif; ?>
    </div>

    <?php include 'includes/footer.php'; ?>

</body>

</html>