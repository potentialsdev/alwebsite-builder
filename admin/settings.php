<?php
session_start();
require_once '../includes/session_security.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once '../db.php';

// Check if settings table exists, if not create it
$conn->query("CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_name VARCHAR(100) UNIQUE,
    setting_value TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)");

// Default settings
$default_settings = [
    'site_name' => 'AI Website Builder',
    'site_description' => 'Create beautiful websites with AI',
    'contact_email' => 'contact@example.com',
    'max_websites_free' => '1',
    'max_websites_basic' => '5',
    'max_websites_premium' => '20',
    'stripe_mode' => 'test',
    'enable_registration' => 'yes',
    'maintenance_mode' => 'no',
    'google_analytics_id' => '',
    'recaptcha_site_key' => '',
    'recaptcha_secret_key' => ''
];

// Insert default settings if they don't exist
foreach ($default_settings as $name => $value) {
    $stmt = $conn->prepare("INSERT IGNORE INTO settings (setting_name, setting_value) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $value);
    $stmt->execute();
}

// Handle form submission
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update settings
    foreach ($_POST as $name => $value) {
        if (array_key_exists($name, $default_settings)) {
            $stmt = $conn->prepare("UPDATE settings SET setting_value = ? WHERE setting_name = ?");
            $stmt->bind_param("ss", $value, $name);
            $stmt->execute();
        }
    }
    $message = "✅ Settings updated successfully!";
}

// Get current settings
$settings = [];
$result = $conn->query("SELECT setting_name, setting_value FROM settings");
while ($row = $result->fetch_assoc()) {
    $settings[$row['setting_name']] = $row['setting_value'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Settings | AI Website Builder</title>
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
        
        .settings-card {
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        .settings-card h3 {
            font-size: 18px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        
        .settings-card h3 i {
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
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #00fff7;
            box-shadow: 0 0 0 2px rgba(0, 255, 247, 0.2);
        }
        
        .form-select {
            width: 100%;
            padding: 12px 15px;
            background-color: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            color: var(--text-color);
            font-size: 14px;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='white' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
        }
        
        .form-select:focus {
            outline: none;
            border-color: #00fff7;
            box-shadow: 0 0 0 2px rgba(0, 255, 247, 0.2);
        }
        
        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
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
        
        .settings-tabs {
            display: flex;
            margin-bottom: 20px;
            background-color: var(--secondary-bg);
            border-radius: 10px;
            overflow: hidden;
        }
        
        .tab-btn {
            flex: 1;
            padding: 15px;
            text-align: center;
            background: none;
            border: none;
            color: var(--text-color);
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .tab-btn.active {
            background: var(--accent-gradient);
            color: #000;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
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
                <a href="sitemap-generator.php" class="nav-link">
                    <i class="fas fa-sitemap"></i> Sitemap
                </a>
            </li>
            <li class="nav-item">
                <a href="settings.php" class="nav-link active">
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
            <h1 class="page-title">Settings</h1>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-success">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <div class="settings-tabs">
            <button class="tab-btn active" data-tab="general">General</button>
            <button class="tab-btn" data-tab="payment">Payment</button>
            <button class="tab-btn" data-tab="limits">User Limits</button>
            <button class="tab-btn" data-tab="integrations">Integrations</button>
        </div>
        
        <form method="POST" action="">
            <!-- General Settings -->
            <div id="general" class="tab-content active">
                <div class="settings-card">
                    <h3><i class="fas fa-cog"></i> General Settings</h3>
                    
                    <div class="form-group">
                        <label for="site_name">Site Name</label>
                        <input type="text" id="site_name" name="site_name" class="form-control" value="<?php echo htmlspecialchars($settings['site_name']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="site_description">Site Description</label>
                        <textarea id="site_description" name="site_description" class="form-control" rows="3"><?php echo htmlspecialchars($settings['site_description']); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="contact_email">Contact Email</label>
                        <input type="email" id="contact_email" name="contact_email" class="form-control" value="<?php echo htmlspecialchars($settings['contact_email']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="enable_registration">Enable User Registration</label>
                        <select id="enable_registration" name="enable_registration" class="form-select">
                            <option value="yes" <?php echo $settings['enable_registration'] === 'yes' ? 'selected' : ''; ?>>Yes</option>
                            <option value="no" <?php echo $settings['enable_registration'] === 'no' ? 'selected' : ''; ?>>No</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="maintenance_mode">Maintenance Mode</label>
                        <select id="maintenance_mode" name="maintenance_mode" class="form-select">
                            <option value="no" <?php echo $settings['maintenance_mode'] === 'no' ? 'selected' : ''; ?>>No</option>
                            <option value="yes" <?php echo $settings['maintenance_mode'] === 'yes' ? 'selected' : ''; ?>>Yes</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <!-- Payment Settings -->
            <div id="payment" class="tab-content">
                <div class="settings-card">
                    <h3><i class="fas fa-credit-card"></i> Payment Settings</h3>
                    
                    <div class="form-group">
                        <label for="stripe_mode">Stripe Mode</label>
                        <select id="stripe_mode" name="stripe_mode" class="form-select">
                            <option value="test" <?php echo $settings['stripe_mode'] === 'test' ? 'selected' : ''; ?>>Test Mode</option>
                            <option value="live" <?php echo $settings['stripe_mode'] === 'live' ? 'selected' : ''; ?>>Live Mode</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <!-- User Limits Settings -->
            <div id="limits" class="tab-content">
                <div class="settings-card">
                    <h3><i class="fas fa-user-shield"></i> User Limits</h3>
                    
                    <div class="form-group">
                        <label for="max_websites_free">Max Websites (Free Plan)</label>
                        <input type="number" id="max_websites_free" name="max_websites_free" class="form-control" value="<?php echo htmlspecialchars($settings['max_websites_free']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="max_websites_basic">Max Websites (Basic Plan)</label>
                        <input type="number" id="max_websites_basic" name="max_websites_basic" class="form-control" value="<?php echo htmlspecialchars($settings['max_websites_basic']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="max_websites_premium">Max Websites (Premium Plan)</label>
                        <input type="number" id="max_websites_premium" name="max_websites_premium" class="form-control" value="<?php echo htmlspecialchars($settings['max_websites_premium']); ?>">
                    </div>
                </div>
            </div>
            
            <!-- Integrations Settings -->
            <div id="integrations" class="tab-content">
                <div class="settings-card">
                    <h3><i class="fas fa-plug"></i> Integrations</h3>
                    
                    <div class="form-group">
                        <label for="google_analytics_id">Google Analytics ID</label>
                        <input type="text" id="google_analytics_id" name="google_analytics_id" class="form-control" value="<?php echo htmlspecialchars($settings['google_analytics_id']); ?>" placeholder="UA-XXXXXXXXX-X or G-XXXXXXXXXX">
                    </div>
                    
                    <div class="form-group">
                        <label for="recaptcha_site_key">reCAPTCHA Site Key</label>
                        <input type="text" id="recaptcha_site_key" name="recaptcha_site_key" class="form-control" value="<?php echo htmlspecialchars($settings['recaptcha_site_key']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="recaptcha_secret_key">reCAPTCHA Secret Key</label>
                        <input type="text" id="recaptcha_secret_key" name="recaptcha_secret_key" class="form-control" value="<?php echo htmlspecialchars($settings['recaptcha_secret_key']); ?>">
                    </div>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Save Settings</button>
        </form>
    </div>
    
    <script>
        // Tab functionality
        document.addEventListener('DOMContentLoaded', function() {
            const tabButtons = document.querySelectorAll('.tab-btn');
            const tabContents = document.querySelectorAll('.tab-content');
            
            tabButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const tabId = this.getAttribute('data-tab');
                    
                    // Remove active class from all buttons and contents
                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    tabContents.forEach(content => content.classList.remove('active'));
                    
                    // Add active class to current button and content
                    this.classList.add('active');
                    document.getElementById(tabId).classList.add('active');
                });
            });
            
            // Add active class to current nav item
            const currentLocation = window.location.pathname;
            const navLinks = document.querySelectorAll('.nav-link');
            
            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentLocation.split('/').pop()) {
                    link.classList.add('active');
                } else if (currentLocation.includes('settings') && link.getAttribute('href') === 'settings.php') {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>