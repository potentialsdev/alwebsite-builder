<?php
session_start();

if (!isset($_SESSION['download_path'])) {
    die('No website available to download.');
}

$filePath = $_SESSION['download_path'];
$zipPath = str_replace('.html', '.zip', $filePath);
$siteName = basename($filePath, '.html');

// Create ZIP
$zip = new ZipArchive();
if ($zip->open($zipPath, ZipArchive::CREATE) === TRUE) {
    $zip->addFile($filePath, "$siteName.html");
    $zip->close();
} else {
    die('Failed to create ZIP.');
}

// Output ZIP for download
header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="' . basename($zipPath) . '"');
header('Content-Length: ' . filesize($zipPath));
readfile($zipPath);
exit;
