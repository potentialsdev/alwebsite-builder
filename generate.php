<?php
session_start();

$prompt = $_POST['prompt'] ?? '';
$siteName = $_POST['site_name'] ?? '';

if (empty($prompt) || empty($siteName)) {
    die('Prompt or site name missing!');
}

$apiKey = 'YOUR_OPENAI_API_KEY'; // Replace this with your actual API key

$enhancedPrompt = <<<EOT
Create a professional, responsive multi-page website based on this idea: "$prompt".

- Use clean white background with black fonts
- Font: Poppins or modern Google Fonts
- Include:
    - Home page (intro, services/skills, CTA)
    - About page
    - Contact page (with form)
    - Navigation menu linking all pages
- Use beautiful CSS with hover effects, buttons, and sections
- Use no external libraries except Google Fonts
- Return full HTML files for each page, properly structured
- Each file should be complete (HTML+CSS)
- Start each page with <!DOCTYPE html>

Site name: "$siteName"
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
    'messages' => [
        ['role' => 'user', 'content' => $enhancedPrompt]
    ],
    'temperature' => 0.6,
    'max_tokens' => 4096,
];

curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
$response = curl_exec($ch);

if (curl_errno($ch)) {
    die('Request Error: ' . curl_error($ch));
}

curl_close($ch);

$result = json_decode($response, true);
$responseContent = $result['choices'][0]['message']['content'] ?? '';

$siteFolder = __DIR__ . "/websites/" . preg_replace('/[^a-zA-Z0-9_-]/', '_', $siteName);
if (!file_exists($siteFolder)) mkdir($siteFolder, 0777, true);

// Parse pages
preg_match_all('/<!DOCTYPE html>.*?(<\/html>)/is', $responseContent, $matches);
$pages = $matches[0];

$pageNames = ['index.html', 'about.html', 'contact.html'];
$_SESSION['page_links'] = [];

foreach ($pages as $i => $page) {
    $filename = $pageNames[$i] ?? "page{$i}.html";
    $fullPath = "$siteFolder/$filename";
    file_put_contents($fullPath, $page);
    $_SESSION['page_links'][] = str_replace(__DIR__, '', $fullPath);
}

$_SESSION['generated_html'] = file_get_contents("$siteFolder/index.html");
$_SESSION['download_path'] = $siteFolder . '.zip';

// Optional: zip the whole folder
$zip = new ZipArchive();
$zip->open($_SESSION['download_path'], ZipArchive::CREATE | ZipArchive::OVERWRITE);
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($siteFolder));
foreach ($files as $file) {
    if (!$file->isDir()) {
        $filePath = $file->getRealPath();
        $relativePath = substr($filePath, strlen($siteFolder) + 1);
        $zip->addFile($filePath, $relativePath);
    }
}
$zip->close();

header("Location: websitebuilder.php");
exit;
