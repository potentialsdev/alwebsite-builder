<?php
// Get base URL from form or use default
$baseUrl = isset($_POST['base_url']) ? trim($_POST['base_url']) : "http://localhost/AIwebsitebuilder";

// Ensure trailing slash
$baseUrl = rtrim($baseUrl, '/') . '/';

// Get project root directory (one level up from admin folder)
$projectRoot = dirname(__DIR__);

// Create new XML document
$xml = new DOMDocument('1.0', 'UTF-8');
$xml->formatOutput = true;

$urlset = $xml->createElement('urlset');
$urlset->setAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');

// Add main pages
$mainPages = [
    '' => ['priority' => '1.0', 'changefreq' => 'daily'],  // Homepage
    'features.php' => ['priority' => '0.9', 'changefreq' => 'weekly'],
    'pricing.php' => ['priority' => '0.9', 'changefreq' => 'weekly'],
    'about.php' => ['priority' => '0.8', 'changefreq' => 'monthly'],
    'contact.php' => ['priority' => '0.8', 'changefreq' => 'monthly'],
    'login.php' => ['priority' => '0.7', 'changefreq' => 'monthly'],
    'register.php' => ['priority' => '0.7', 'changefreq' => 'monthly'],
];

// Add main pages to sitemap
foreach ($mainPages as $page => $metadata) {
    $urlTag = $xml->createElement('url');
    
    $loc = $xml->createElement('loc', htmlspecialchars($baseUrl . $page));
    $lastmod = $xml->createElement('lastmod', date('Y-m-d'));
    $changefreq = $xml->createElement('changefreq', $metadata['changefreq']);
    $priority = $xml->createElement('priority', $metadata['priority']);
    
    $urlTag->appendChild($loc);
    $urlTag->appendChild($lastmod);
    $urlTag->appendChild($changefreq);
    $urlTag->appendChild($priority);
    
    $urlset->appendChild($urlTag);
}

// Connect to database to get dynamic content
require_once '../db.php';

// Add generated websites if they exist
if ($conn) {
    // Get public projects/sites
    $query = "SHOW TABLES LIKE 'projects'";
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        $query = "SELECT id, title, created_at FROM projects ORDER BY created_at DESC";
        $result = $conn->query($query);
        
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $urlTag = $xml->createElement('url');
                
                $loc = $xml->createElement('loc', htmlspecialchars($baseUrl . 'site.php?id=' . $row['id']));
                $lastmod = $xml->createElement('lastmod', date('Y-m-d', strtotime($row['created_at'])));
                $changefreq = $xml->createElement('changefreq', 'weekly');
                $priority = $xml->createElement('priority', '0.7');
                
                $urlTag->appendChild($loc);
                $urlTag->appendChild($lastmod);
                $urlTag->appendChild($changefreq);
                $urlTag->appendChild($priority);
                
                $urlset->appendChild($urlTag);
            }
        }
    }
    
    // Get blog posts if they exist
    $query = "SHOW TABLES LIKE 'blog_posts'";
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        $query = "SELECT id, title, created_at FROM blog_posts WHERE published = 1 ORDER BY created_at DESC";
        $result = $conn->query($query);
        
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $urlTag = $xml->createElement('url');
                
                $loc = $xml->createElement('loc', htmlspecialchars($baseUrl . 'blog.php?id=' . $row['id']));
                $lastmod = $xml->createElement('lastmod', date('Y-m-d', strtotime($row['created_at'])));
                $changefreq = $xml->createElement('changefreq', 'weekly');
                $priority = $xml->createElement('priority', '0.6');
                
                $urlTag->appendChild($loc);
                $urlTag->appendChild($lastmod);
                $urlTag->appendChild($changefreq);
                $urlTag->appendChild($priority);
                
                $urlset->appendChild($urlTag);
            }
        }
    }
}

// Add PHP files from the project root (excluding admin and certain directories)
$excludeDirs = ['admin', 'includes', 'vendor', 'node_modules', 'assets'];
$files = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($projectRoot),
    RecursiveIteratorIterator::LEAVES_ONLY
);

foreach ($files as $file) {
    if (!$file->isDir()) {
        $ext = pathinfo($file->getFilename(), PATHINFO_EXTENSION);
        if ($ext === 'php') {
            // Convert file path to URL
            $filePath = str_replace("\\", "/", $file->getRealPath());
            $relativePath = str_replace(str_replace("\\", "/", $projectRoot), '', $filePath);
            
            // Skip files in excluded directories
            $skipFile = false;
            foreach ($excludeDirs as $dir) {
                if (strpos($relativePath, "/$dir/") === 0) {
                    $skipFile = true;
                    break;
                }
            }
            
            // Skip files already added (main pages)
            foreach ($mainPages as $page => $metadata) {
                if ($relativePath === "/$page") {
                    $skipFile = true;
                    break;
                }
            }
            
            if (!$skipFile) {
                $url = $baseUrl . ltrim($relativePath, "/");
                
                // Check if URL already exists in sitemap
                $exists = false;
                foreach ($urlset->childNodes as $node) {
                    if ($node->nodeName === 'url') {
                        foreach ($node->childNodes as $child) {
                            if ($child->nodeName === 'loc' && $child->nodeValue === $url) {
                                $exists = true;
                                break 2;
                            }
                        }
                    }
                }
                
                if (!$exists) {
                    $urlTag = $xml->createElement('url');
                    
                    $loc = $xml->createElement('loc', htmlspecialchars($url));
                    $lastmod = $xml->createElement('lastmod', date('Y-m-d', filemtime($file->getRealPath())));
                    $changefreq = $xml->createElement('changefreq', 'monthly');
                    $priority = $xml->createElement('priority', '0.5');
                    
                    $urlTag->appendChild($loc);
                    $urlTag->appendChild($lastmod);
                    $urlTag->appendChild($changefreq);
                    $urlTag->appendChild($priority);
                    
                    $urlset->appendChild($urlTag);
                }
            }
        }
    }
}

$xml->appendChild($urlset);

// Save to sitemap.xml
file_put_contents(__DIR__ . '/sitemap.xml', $xml->saveXML());

// Also save a copy to the project root for search engines
file_put_contents($projectRoot . '/sitemap.xml', $xml->saveXML());

echo "<strong style='color: #00ffd5;'>✅ Sitemap generated successfully!</strong><br>";
echo "📂 Files saved as: <br>";
echo "- <a href='sitemap.xml' style='color: #ff00ff;'>admin/sitemap.xml</a><br>";
echo "- <a href='../sitemap.xml' style='color: #ff00ff;'>sitemap.xml</a> (root directory)<br>";
echo "📊 Total URLs: " . $urlset->childNodes->length;
?>
