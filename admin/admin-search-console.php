<?php
session_start();
require 'vendor/autoload.php';

$client = new Google_Client();
$client->setAuthConfig('credentials.json');
$client->addScope('https://www.googleapis.com/auth/webmasters.readonly');
$client->setRedirectUri('http://localhost/admin-search-console-callback.php');

if (!isset($_SESSION['access_token'])) {
    $authUrl = $client->createAuthUrl();
    echo "<a href='$authUrl'>Connect Google Search Console</a>";
    exit;
}

$client->setAccessToken($_SESSION['access_token']);
$service = new Google_Service_Webmasters($client);

$siteUrl = 'https://yourdomain.com'; // Replace with your actual verified URL

// Request data
$request = new Google_Service_Webmasters_SearchAnalyticsQueryRequest();
$request->setStartDate(date('Y-m-d', strtotime('-7 days')));
$request->setEndDate(date('Y-m-d'));
$request->setDimensions(['date']);
$request->setRowLimit(10);

$response = $service->searchanalytics->query($siteUrl, $request);

echo "<h2>Last 7 Days Search Performance</h2>";
echo "<table border='1' cellpadding='10'><tr><th>Date</th><th>Clicks</th><th>Impressions</th><th>CTR</th><th>Position</th></tr>";
foreach ($response->getRows() as $row) {
    $keys = $row->getKeys();
    printf(
        "<tr><td>%s</td><td>%d</td><td>%d</td><td>%.2f%%</td><td>%.2f</td></tr>",
        $keys[0],
        $row->getClicks(),
        $row->getImpressions(),
        $row->getCtr() * 100,
        $row->getPosition()
    );
}
echo "</table>";
