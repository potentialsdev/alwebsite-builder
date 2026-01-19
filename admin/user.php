<?php
session_start();
require_once '../includes/session_security.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once '../db.php';

$message = '';

// Handle user actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];
    
    switch ($action) {
        case 'delete':
            // Check if user exists and is not an admin
            $stmt = $conn->prepare("SELECT role FROM users WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
                if ($user['role'] !== 'admin') {
                    // Delete user
                    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
                    $stmt->bind_param("i", $id);
                    $stmt->execute();
                    $message = "✅ User deleted successfully!";
                } else {
                    $message = "❌ Cannot delete admin users!";
                }
            } else {
                $message = "❌ User not found!";
            }
            break;
            
        case 'promote':
            // Promote user to admin
            $stmt = $conn->prepare("UPDATE users SET role = 'admin' WHERE id = ? AND role = 'user'");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            if ($stmt->affected_rows > 0) {
                $message = "✅ User promoted to admin successfully!";
            } else {
                $message = "❌ Failed to promote user!";
            }
            break;
            
        case 'demote':
            // Demote admin to regular user
            $stmt = $conn->prepare("UPDATE users SET role = 'user' WHERE id = ? AND role = 'admin'");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            if ($stmt->affected_rows > 0) {
                $message = "✅ Admin demoted to user successfully!";
            } else {
                $message = "❌ Failed to demote admin!";
            }
            break;
    }
}

// Get users with pagination
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Get total users count
$result = $conn->query("SELECT COUNT(*) as total FROM users");
$total_users = $result->fetch_assoc()['total'];
$total_pages = ceil($total_users / $limit);

// Get users for current page
$result = $conn->query("SELECT id, name, email, role, created_at FROM users ORDER BY id DESC LIMIT $offset, $limit");

// Get user statistics
$stats = [];
$stats_result = $conn->query("SELECT role, COUNT(*) as count FROM users GROUP BY role");
while ($row = $stats_result->fetch_assoc()) {
    $stats[$row['role']] = $row['count'];
}
$total_admins = $stats['admin'] ?? 0;
$total_regular_users = $stats['user'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management | AI Website Builder</title>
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
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            background: var(--accent-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 20px;
            color: #000;
        }
        
        .stat-details h3 {
            font-size: 24px;
            margin-bottom: 5px;
        }
        
        .stat-details p {
            font-size: 14px;
            opacity: 0.7;
        }
        
        .users-card {
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .users-card h3 {
            font-size: 18px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        
        .users-card h3 i {
            margin-right: 10px;
            background: var(--accent-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .data-table th, .data-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .data-table th {
            font-weight: 500;
            color: #00fff7;
        }
        
        .data-table tr:hover {
            background-color: rgba(255, 255, 255, 0.05);
        }
        
        .role-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .role-admin {
            background-color: rgba(255, 0, 255, 0.2);
            color: #ff00ff;
        }
        
        .role-user {
            background-color: rgba(0, 255, 247, 0.2);
            color: #00fff7;
        }
        
        .action-btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            margin-right: 5px;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-delete {
            background-color: rgba(255, 0, 0, 0.2);
            color: #ff0000;
        }
        
        .btn-promote {
            background-color: rgba(0, 255, 0, 0.2);
            color: #00ff00;
        }
        
        .btn-demote {
            background-color: rgba(255, 166, 0, 0.2);
            color: #ffa600;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }
        
        .pagination a, .pagination span {
            padding: 8px 12px;
            margin: 0 5px;
            border-radius: 4px;
            text-decoration: none;
            color: var(--text-color);
            background-color: var(--secondary-bg);
        }
        
        .pagination a:hover {
            background: var(--accent-gradient);
            color: #000;
        }
        
        .pagination .active {
            background: var(--accent-gradient);
            color: #000;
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
        
        .search-form {
            display: flex;
            margin-bottom: 20px;
        }
        
        .search-input {
            flex: 1;
            padding: 10px 15px;
            background-color: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px 0 0 8px;
            color: var(--text-color);
            font-size: 14px;
        }
        
        .search-input:focus {
            outline: none;
            border-color: #00fff7;
        }
        
        .search-btn {
            padding: 10px 20px;
            background: var(--accent-gradient);
            border: none;
            border-radius: 0 8px 8px 0;
            color: #000;
            font-weight: 500;
            cursor: pointer;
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
                <a href="user.php" class="nav-link active">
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
            <h1 class="page-title">User Management</h1>
        </div>
        
        <?php if ($message): ?>
            <div class="alert <?php echo strpos($message, '✅') !== false ? 'alert-success' : 'alert-danger'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-details">
                    <h3><?php echo $total_users; ?></h3>
                    <p>Total Users</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="stat-details">
                    <h3><?php echo $total_admins; ?></h3>
                    <p>Administrators</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-user"></i>
                </div>
                <div class="stat-details">
                    <h3><?php echo $total_regular_users; ?></h3>
                    <p>Regular Users</p>
                </div>
            </div>
        </div>
        
        <!-- Users Table -->
        <div class="users-card">
            <h3><i class="fas fa-users"></i> User Management</h3>
            
            <form class="search-form" method="GET" action="">
                <input type="text" name="search" class="search-input" placeholder="Search by name or email..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                <button type="submit" class="search-btn">Search</button>
            </form>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td>
                                    <span class="role-badge <?php echo $row['role'] === 'admin' ? 'role-admin' : 'role-user'; ?>">
                                        <?php echo ucfirst($row['role']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <?php if ($row['role'] === 'user'): ?>
                                        <a href="?action=promote&id=<?php echo $row['id']; ?>" class="action-btn btn-promote" onclick="return confirm('Promote this user to admin?');">Promote</a>
                                    <?php else: ?>
                                        <a href="?action=demote&id=<?php echo $row['id']; ?>" class="action-btn btn-demote" onclick="return confirm('Demote this admin to regular user?');">Demote</a>
                                    <?php endif; ?>
                                    
                                    <?php if ($row['role'] !== 'admin'): ?>
                                        <a href="?action=delete&id=<?php echo $row['id']; ?>" class="action-btn btn-delete" onclick="return confirm('Delete this user? This action cannot be undone!');">Delete</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">No users found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?><?php echo isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : ''; ?>">Previous</a>
                    <?php endif; ?>
                    
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <?php if ($i == $page): ?>
                            <span class="active"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="?page=<?php echo $i; ?><?php echo isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : ''; ?>"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    
                    <?php if ($page < $total_pages): ?>
                        <a href="?page=<?php echo $page + 1; ?><?php echo isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : ''; ?>">Next</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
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
