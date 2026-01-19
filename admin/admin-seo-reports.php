<?php
session_start();
require_once '../includes/session_security.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once '../db.php';

// Create seo_reports table if it doesn't exist
$check_table = $conn->query("SHOW TABLES LIKE 'seo_reports'");
if ($check_table->num_rows == 0) {
    $create_table = "CREATE TABLE seo_reports (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        url VARCHAR(255) NOT NULL,
        meta_title VARCHAR(255),
        meta_description TEXT,
        h1_tag VARCHAR(255),
        keywords TEXT,
        word_count INT(11),
        load_time FLOAT,
        mobile_friendly TINYINT(1),
        suggestion TEXT,
        score INT(11),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->query($create_table);
}

// Handle actions
$message = '';

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($conn->query("DELETE FROM seo_reports WHERE id = $id")) {
        $message = "✅ Report deleted successfully!";
    } else {
        $message = "❌ Failed to delete report!";
    }
}

// Handle new SEO analysis
if (isset($_POST['analyze_url'])) {
    $url = trim($_POST['url']);
    
    if (empty($url)) {
        $message = "❌ Please enter a URL to analyze!";
    } else {
        // Basic URL validation
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            $message = "❌ Please enter a valid URL!";
        } else {
            // Perform SEO analysis
            $analysis = performSeoAnalysis($url);
            
            // Save to database
            $stmt = $conn->prepare("INSERT INTO seo_reports (url, meta_title, meta_description, h1_tag, keywords, word_count, load_time, mobile_friendly, suggestion, score) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssiidsi", $analysis['url'], $analysis['meta_title'], $analysis['meta_description'], $analysis['h1_tag'], $analysis['keywords'], $analysis['word_count'], $analysis['load_time'], $analysis['mobile_friendly'], $analysis['suggestion'], $analysis['score']);
            
            if ($stmt->execute()) {
                $message = "✅ SEO analysis completed and saved!";
            } else {
                $message = "❌ Failed to save SEO analysis!";
            }
            
            $stmt->close();
        }
    }
}

// Function to perform SEO analysis
function performSeoAnalysis($url) {
    $start_time = microtime(true);
    
    // Initialize cURL session
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (compatible; AIWebsiteBuilderBot/1.0; +http://localhost)');
    
    // Execute cURL session
    $html = curl_exec($ch);
    $info = curl_getinfo($ch);
    curl_close($ch);
    
    // Calculate load time
    $load_time = $info['total_time'];
    
    // Create a DOMDocument object
    $dom = new DOMDocument();
    @$dom->loadHTML($html);
    $xpath = new DOMXPath($dom);
    
    // Extract meta title
    $title_nodes = $xpath->query('//title');
    $meta_title = $title_nodes->length > 0 ? trim($title_nodes->item(0)->nodeValue) : '';
    
    // Extract meta description
    $meta_desc_nodes = $xpath->query('//meta[@name="description"]/@content');
    $meta_description = $meta_desc_nodes->length > 0 ? trim($meta_desc_nodes->item(0)->nodeValue) : '';
    
    // Extract H1 tag
    $h1_nodes = $xpath->query('//h1');
    $h1_tag = $h1_nodes->length > 0 ? trim($h1_nodes->item(0)->nodeValue) : '';
    
    // Extract keywords (meta keywords or content analysis)
    $meta_keywords_nodes = $xpath->query('//meta[@name="keywords"]/@content');
    $keywords = $meta_keywords_nodes->length > 0 ? trim($meta_keywords_nodes->item(0)->nodeValue) : '';
    
    // If no meta keywords, extract common words from content
    if (empty($keywords)) {
        $body_nodes = $xpath->query('//body');
        if ($body_nodes->length > 0) {
            $body_text = trim($body_nodes->item(0)->nodeValue);
            $body_text = preg_replace('/[^a-zA-Z0-9\s]/', '', $body_text);
            $body_text = preg_replace('/\s+/', ' ', $body_text);
            $words = explode(' ', strtolower($body_text));
            
            // Filter out common words
            $common_words = ['the', 'and', 'a', 'to', 'of', 'in', 'is', 'it', 'you', 'that', 'was', 'for', 'on', 'are', 'with', 'as', 'this', 'be', 'at', 'by', 'have', 'from', 'or', 'an', 'but', 'not', 'what', 'all', 'were', 'we', 'when', 'your', 'can', 'said', 'there', 'use', 'each', 'which', 'she', 'do', 'how', 'their', 'if', 'will', 'up', 'other', 'about', 'out', 'many', 'then', 'them', 'these', 'so', 'some', 'her', 'would', 'make', 'like', 'him', 'into', 'time', 'has', 'look', 'two', 'more', 'go', 'see', 'no', 'way', 'could', 'my', 'than', 'been', 'call', 'who', 'its', 'now', 'find', 'long', 'down', 'day', 'did', 'get', 'come', 'made', 'may', 'part'];
            $filtered_words = array_diff($words, $common_words);
            
            // Count word frequency
            $word_count = array_count_values($filtered_words);
            arsort($word_count);
            
            // Get top 10 keywords
            $top_keywords = array_slice($word_count, 0, 10, true);
            $keywords = implode(', ', array_keys($top_keywords));
        }
    }
    
    // Count words in content
    $body_nodes = $xpath->query('//body');
    $word_count = 0;
    if ($body_nodes->length > 0) {
        $body_text = trim($body_nodes->item(0)->nodeValue);
        $body_text = preg_replace('/\s+/', ' ', $body_text);
        $words = explode(' ', $body_text);
        $word_count = count($words);
    }
    
    // Check if mobile friendly (basic check)
    $viewport_nodes = $xpath->query('//meta[@name="viewport"]/@content');
    $has_viewport = $viewport_nodes->length > 0;
    $mobile_friendly = $has_viewport ? 1 : 0;
    
    // Generate suggestions
    $suggestions = [];
    $score = 100; // Start with perfect score and deduct points
    
    if (empty($meta_title)) {
        $suggestions[] = "Missing meta title. Add a descriptive title tag.";
        $score -= 15;
    } elseif (strlen($meta_title) < 30) {
        $suggestions[] = "Meta title is too short (" . strlen($meta_title) . " chars). Aim for 50-60 characters.";
        $score -= 5;
    } elseif (strlen($meta_title) > 60) {
        $suggestions[] = "Meta title is too long (" . strlen($meta_title) . " chars). Keep it under 60 characters.";
        $score -= 5;
    }
    
    if (empty($meta_description)) {
        $suggestions[] = "Missing meta description. Add a compelling description.";
        $score -= 10;
    } elseif (strlen($meta_description) < 120) {
        $suggestions[] = "Meta description is too short (" . strlen($meta_description) . " chars). Aim for 150-160 characters.";
        $score -= 5;
    } elseif (strlen($meta_description) > 160) {
        $suggestions[] = "Meta description is too long (" . strlen($meta_description) . " chars). Keep it under 160 characters.";
        $score -= 5;
    }
    
    if (empty($h1_tag)) {
        $suggestions[] = "Missing H1 tag. Add a primary heading to your page.";
        $score -= 10;
    }
    
    if (empty($keywords)) {
        $suggestions[] = "No keywords detected. Consider adding relevant keywords to your content.";
        $score -= 10;
    }
    
    if ($word_count < 300) {
        $suggestions[] = "Content is too thin ($word_count words). Aim for at least 300 words for better SEO.";
        $score -= 10;
    }
    
    if (!$mobile_friendly) {
        $suggestions[] = "Page is not mobile-friendly. Add a viewport meta tag.";
        $score -= 15;
    }
    
    if ($load_time > 3) {
        $suggestions[] = "Page load time is slow (" . round($load_time, 2) . " seconds). Aim for under 3 seconds.";
        $score -= 10;
    }
    
    // Ensure score is between 0 and 100
    $score = max(0, min(100, $score));
    
    return [
        'url' => $url,
        'meta_title' => $meta_title,
        'meta_description' => $meta_description,
        'h1_tag' => $h1_tag,
        'keywords' => $keywords,
        'word_count' => $word_count,
        'load_time' => $load_time,
        'mobile_friendly' => $mobile_friendly,
        'suggestion' => implode("\n", $suggestions),
        'score' => $score
    ];
}

// Pagination
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Get total records
$total_records = $conn->query("SELECT COUNT(*) as count FROM seo_reports")->fetch_assoc()['count'];
$total_pages = ceil($total_records / $limit);

// Get paginated results
$results = $conn->query("SELECT * FROM seo_reports ORDER BY created_at DESC LIMIT $offset, $limit");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SEO Reports | AI Website Builder</title>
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
        
        .card {
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        
        .card h3 {
            font-size: 18px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        
        .card h3 i {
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
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            overflow: hidden;
        }
        
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        th {
            background-color: rgba(0, 0, 0, 0.2);
            font-weight: 500;
        }
        
        tr:hover {
            background-color: rgba(255, 255, 255, 0.05);
        }
        
        .score {
            display: inline-block;
            width: 40px;
            height: 40px;
            line-height: 40px;
            text-align: center;
            border-radius: 50%;
            font-weight: bold;
            font-size: 14px;
        }
        
        .score-good {
            background-color: rgba(0, 255, 0, 0.2);
            color: #00ff00;
        }
        
        .score-medium {
            background-color: rgba(255, 165, 0, 0.2);
            color: #ffa500;
        }
        
        .score-bad {
            background-color: rgba(255, 0, 0, 0.2);
            color: #ff0000;
        }
        
        .action-btn {
            display: inline-block;
            padding: 8px;
            border-radius: 4px;
            color: var(--text-color);
            text-decoration: none;
            margin-right: 5px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .action-btn:hover {
            transform: translateY(-2px);
        }
        
        .action-btn.delete {
            background-color: rgba(255, 0, 0, 0.2);
        }
        
        .action-btn.delete:hover {
            background-color: rgba(255, 0, 0, 0.4);
        }
        
        .action-btn.view {
            background-color: rgba(0, 255, 247, 0.2);
        }
        
        .action-btn.view:hover {
            background-color: rgba(0, 255, 247, 0.4);
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 30px;
        }
        
        .pagination a, .pagination span {
            display: inline-block;
            padding: 8px 16px;
            margin: 0 5px;
            border-radius: 4px;
            background-color: rgba(255, 255, 255, 0.1);
            color: var(--text-color);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .pagination a:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }
        
        .pagination .active {
            background: var(--accent-gradient);
            color: #000;
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.8);
        }
        
        .modal-content {
            background-color: var(--card-bg);
            margin: 5% auto;
            padding: 30px;
            border-radius: 10px;
            width: 80%;
            max-width: 800px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            position: relative;
        }
        
        .close {
            position: absolute;
            right: 20px;
            top: 15px;
            font-size: 28px;
            font-weight: bold;
            color: var(--text-color);
            cursor: pointer;
        }
        
        .close:hover {
            color: #00fff7;
        }
        
        .report-detail {
            margin-top: 20px;
        }
        
        .report-detail h4 {
            margin-bottom: 15px;
            color: #00fff7;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 10px;
        }
        
        .report-detail p {
            margin-bottom: 10px;
        }
        
        .report-detail .label {
            font-weight: 500;
            margin-right: 10px;
            color: rgba(255, 255, 255, 0.7);
        }
        
        .suggestions {
            background-color: rgba(0, 0, 0, 0.2);
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
        }
        
        .suggestions ul {
            margin-left: 20px;
            margin-top: 10px;
        }
        
        .suggestions li {
            margin-bottom: 8px;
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
                <a href="admin-seo-reports.php" class="nav-link active">
                    <i class="fas fa-chart-line"></i> SEO Reports
                </a>
            </li>
            <li class="nav-item">
                <a href="sitemap-generator.php" class="nav-link">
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
            <h1 class="page-title">SEO Reports</h1>
        </div>
        
        <?php if ($message): ?>
            <div class="alert <?php echo strpos($message, '✅') !== false ? 'alert-success' : 'alert-danger'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <!-- SEO Analysis Form -->
        <div class="card">
            <h3><i class="fas fa-search"></i> Analyze Website SEO</h3>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="url">Website URL</label>
                    <input type="url" id="url" name="url" class="form-control" placeholder="https://example.com" required>
                </div>
                
                <button type="submit" name="analyze_url" class="btn btn-primary">
                    <i class="fas fa-chart-line"></i> Analyze SEO
                </button>
            </form>
        </div>
        
        <!-- SEO Reports Table -->
        <div class="card">
            <h3><i class="fas fa-list"></i> SEO Reports</h3>
            
            <?php if ($results && $results->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Score</th>
                            <th>URL</th>
                            <th>Title</th>
                            <th>Words</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $results->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <div class="score <?php 
                                        if ($row['score'] >= 80) echo 'score-good';
                                        elseif ($row['score'] >= 50) echo 'score-medium';
                                        else echo 'score-bad';
                                    ?>">
                                        <?php echo $row['score']; ?>
                                    </div>
                                </td>
                                <td>
                                    <a href="<?php echo htmlspecialchars($row['url']); ?>" target="_blank">
                                        <?php echo htmlspecialchars(substr($row['url'], 0, 40) . (strlen($row['url']) > 40 ? '...' : '')); ?>
                                    </a>
                                </td>
                                <td><?php echo htmlspecialchars(substr($row['meta_title'], 0, 40) . (strlen($row['meta_title']) > 40 ? '...' : '')); ?></td>
                                <td><?php echo $row['word_count']; ?></td>
                                <td><?php echo date('M j, Y', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <a href="javascript:void(0)" class="action-btn view" onclick="openReportModal(<?php echo $row['id']; ?>)">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="?delete=<?php echo $row['id']; ?>" class="action-btn delete" onclick="return confirm('Are you sure you want to delete this report?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                
                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="?page=<?php echo $page - 1; ?>">&laquo; Previous</a>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <?php if ($i == $page): ?>
                                <span class="active"><?php echo $i; ?></span>
                            <?php else: ?>
                                <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>
                        
                        <?php if ($page < $total_pages): ?>
                            <a href="?page=<?php echo $page + 1; ?>">Next &raquo;</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <p>No SEO reports found. Use the form above to analyze a website.</p>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Report Modal -->
    <div id="reportModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeReportModal()">&times;</span>
            <h2>SEO Report Details</h2>
            <div id="reportDetails" class="report-detail">
                <!-- Report details will be loaded here via JavaScript -->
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
        
        // Modal functions
        function openReportModal(reportId) {
            // AJAX request to get report details
            const xhr = new XMLHttpRequest();
            xhr.open('GET', 'get-seo-report.php?id=' + reportId, true);
            xhr.onload = function() {
                if (this.status === 200) {
                    document.getElementById('reportDetails').innerHTML = this.responseText;
                    document.getElementById('reportModal').style.display = 'block';
                }
            };
            xhr.send();
        }
        
        function closeReportModal() {
            document.getElementById('reportModal').style.display = 'none';
        }
        
        // Close modal when clicking outside of it
        window.onclick = function(event) {
            const modal = document.getElementById('reportModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        };
    </script>
</body>
</html>
