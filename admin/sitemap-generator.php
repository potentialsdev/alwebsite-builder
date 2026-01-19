<?php
session_start();
require_once '../includes/session_security.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once '../db.php';

$message = '';
$sitemap_url = '';

// Handle sitemap generation
if (isset($_POST['generate'])) {
    $base_url = isset($_POST['base_url']) ? trim($_POST['base_url']) : 'http://localhost/AIwebsitebuilder';
    
    // Remove trailing slash if present
    $base_url = rtrim($base_url, '/');
    
    // Run the generator
    ob_start();
    include('sitemap.php'); 
    $output = ob_get_clean();
    
    if (file_exists(__DIR__ . '/sitemap.xml')) {
        $message = "✅ Sitemap generated successfully!";
        $sitemap_url = $base_url . '/admin/sitemap.xml';
        
        // Try to ping search engines
        $ping_urls = [
            'Google' => 'http://www.google.com/ping?sitemap=' . urlencode($sitemap_url),
            'Bing' => 'http://www.bing.com/ping?sitemap=' . urlencode($sitemap_url)
        ];
        
        foreach ($ping_urls as $engine => $ping_url) {
            $ch = curl_init($ping_url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            $response = curl_exec($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($http_code == 200) {
                $message .= "<br>✅ Pinged $engine successfully!";
            }
        }
    } else {
        $message = "❌ Failed to generate sitemap. Please check permissions.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sitemap Generator | AI Website Builder</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        :root {
            --primary-bg: #0f001e;
            --secondary-bg: #1a1a2b;
            --accent-gradient: linear-gradient(90deg, #00fff7, #ff00ff);
            --text-color: #ffffff;
            --card-bg: #292944;
            --sidebar-width: 250px;
        }
        
        body {
            background-color: var(--primary-bg);
            color: var(--text-color);
            display: flex;
            min-height: 100vh;
        }
        
        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--secondary-bg);
            padding: 20px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        
        .sidebar-header {
            padding: 20px 0;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }
        
        .sidebar-header h2 {
            background: var(--accent-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 24px;
            margin-bottom: 10px;
        }
        
        .nav-menu {
            list-style: none;
        }
        
        .nav-item {
            margin-bottom: 10px;
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            text-decoration: none;
            color: var(--text-color);
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover, .nav-link.active {
            background: var(--accent-gradient);
            color: #000;
        }
        
        .nav-link i {
            margin-right: 10px;
            font-size: 18px;
        }
        
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 30px;
        }
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .page-title {
            font-size: 28px;
            font-weight: 600;
        }
        
        .sitemap-card {
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        
        .sitemap-card h3 {
            font-size: 18px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        
        .sitemap-card h3 i {
            margin-right: 10px;
            background: var(--accent-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            background-color: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            color: var(--text-color);
            font-size: 14px;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #00fff7;
        }
        
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: var(--accent-gradient);
            color: #000;
        }
        
        .btn-primary:hover {
            opacity: 0.9;
        }
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background-color: rgba(0, 255, 0, 0.1);
            border-left: 4px solid #00ff00;
            color: #00ff00;
        }
        
        .alert-danger {
            background-color: rgba(255, 0, 0, 0.1);
            border-left: 4px solid #ff0000;
            color: #ff0000;
        }
        
        .sitemap-info {
            background-color: rgba(0, 255, 247, 0.1);
            border-radius: 8px;
            padding: 20px;
            margin-top: 30px;
        }
        
        .sitemap-info h4 {
            font-size: 16px;
            margin-bottom: 15px;
            color: #00fff7;
        }
        
        .sitemap-info p {
            margin-bottom: 10px;
            font-size: 14px;
            line-height: 1.6;
        }
        
        .sitemap-info ul, .sitemap-info ol {
            margin-left: 20px;
            margin-bottom: 15px;
        }
        
        .sitemap-info li {
            margin-bottom: 5px;
        }
        
        .sitemap-url {
            background-color: rgba(255, 255, 255, 0.1);
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            word-break: break-all;
        }
        
        .sitemap-url a {
            color: #00fff7;
            text-decoration: none;
        }
        
        .sitemap-url a:hover {
            text-decoration: underline;
        }
        
        .result {
            margin-top: 20px;
            background: rgba(0, 0, 0, 0.2);
            padding: 15px;
            border-radius: 8px;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>AI Website Builder</h2>
        </div>
        
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="index.php" class="nav-link">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="admin.php" class="nav-link">
                    <i class="fas fa-file-alt"></i> Content
                </a>
            </li>
            <li class="nav-item">
                <a href="admin-templates.php" class="nav-link">
                    <i class="fas fa-layer-group"></i> Templates
                </a>
            </li>
            <li class="nav-item">
                <a href="admin-sites.php" class="nav-link">
                    <i class="fas fa-globe"></i> Websites
                </a>
            </li>
            <li class="nav-item">
                <a href="user.php" class="nav-link">
                    <i class="fas fa-users"></i> Users
                </a>
            </li>
            <li class="nav-item">
                <a href="payments.php" class="nav-link">
                    <i class="fas fa-credit-card"></i> Payments
                </a>
            </li>
            <li class="nav-item">
                <a href="admin-seo-reports.php" class="nav-link">
                    <i class="fas fa-chart-line"></i> SEO Reports
                </a>
            </li>
            <li class="nav-item">
                <a href="sitemap-generator.php" class="nav-link active">
                    <i class="fas fa-sitemap"></i> Sitemap
                </a>
            </li>
            <li class="nav-item">
                <a href="settings.php" class="nav-link">
                    <i class="fas fa-cog"></i> Settings
                </a>
            </li>
            <li class="nav-item">
                <a href="logout.php" class="nav-link">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="page-header">
            <h1 class="page-title">Sitemap Generator</h1>
        </div>
        
        <?php if ($message): ?>
            <div class="alert <?php echo strpos($message, '✅') !== false ? 'alert-success' : 'alert-danger'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <!-- Sitemap Generator Form -->
        <div class="sitemap-card">
            <h3><i class="fas fa-sitemap"></i> Generate XML Sitemap</h3>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="base_url">Website Base URL</label>
                    <input type="text" id="base_url" name="base_url" class="form-control" placeholder="https://example.com" value="http://localhost/AIwebsitebuilder">
                    <small style="display: block; margin-top: 5px; opacity: 0.7;">Enter your website's base URL without trailing slash</small>
                </div>
                
                <button type="submit" name="generate" class="btn btn-primary">
                    <i class="fas fa-cog"></i> Generate Sitemap
                </button>
            </form>
            
            <?php if ($sitemap_url): ?>
                <div class="sitemap-url">
                    <p>Your sitemap is available at:</p>
                    <a href="<?php echo $sitemap_url; ?>" target="_blank"><?php echo $sitemap_url; ?></a>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_POST['generate'])): ?>
                <div class="result">
                    <strong>Generation Log:</strong><br>
                    <?php 
                    if (file_exists(__DIR__ . '/sitemap.xml')) {
                        echo "✅ Sitemap file created successfully<br>";
                        echo "📊 Total URLs indexed: " . count(simplexml_load_file(__DIR__ . '/sitemap.xml')->url) . "<br>";
                        echo "📅 Last modified: " . date("F j, Y, g:i a", filemtime(__DIR__ . '/sitemap.xml'));
                    } else {
                        echo "❌ Sitemap generation failed";
                    }
                    ?>
                </div>
            <?php endif; ?>
            
            <div class="sitemap-info">
                <h4>What is a Sitemap?</h4>
                <p>A sitemap is an XML file that lists the URLs for a site. It allows webmasters to include additional information about each URL: when it was last updated, how often it changes, and how important it is in relation to other URLs in the site.</p>
                
                <h4>Benefits of Using a Sitemap</h4>
                <ul>
                    <li>Helps search engines discover and index all your website pages</li>
                    <li>Provides valuable metadata about your pages to search engines</li>
                    <li>Improves your website's SEO performance</li>
                    <li>Ensures new or updated content is discovered quickly</li>
                </ul>
                
                <h4>After Generating Your Sitemap</h4>
                <p>Once your sitemap is generated, you should:</p>
                <ol>
                    <li>Submit it to Google Search Console and Bing Webmaster Tools</li>
                    <li>Add a reference to your sitemap in your robots.txt file:<br>
                    <code>Sitemap: https://example.com/sitemap.xml</code></li>
                    <li>Regenerate your sitemap whenever you make significant changes to your website</li>
                </ol>
            </div>
        </div>
    </div>
    
    <script>
        // Add active class to current nav item
        document.addEventListener('DOMContentLoaded', function() {
            const currentLocation = window.location.pathname;
            const navLinks = document.querySelectorAll('.nav-link');
            
            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentLocation.split('/').pop()) {
                    link.classList.add('active');
                } else {
                    link.classList.remove('active');
                }
            });
        });
    </script>
</body>
</html>
