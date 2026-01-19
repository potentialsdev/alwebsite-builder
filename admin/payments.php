<?php
session_start();
require_once '../includes/session_security.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once '../db.php';

$message = '';

// Handle payment actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];
    
    switch ($action) {
        case 'approve':
            $stmt = $conn->prepare("UPDATE payments SET status = 'completed' WHERE id = ? AND status = 'pending'");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            if ($stmt->affected_rows > 0) {
                $message = "✅ Payment approved successfully!";
            } else {
                $message = "❌ Failed to approve payment!";
            }
            break;
            
        case 'reject':
            $stmt = $conn->prepare("UPDATE payments SET status = 'rejected' WHERE id = ? AND status = 'pending'");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            if ($stmt->affected_rows > 0) {
                $message = "✅ Payment rejected successfully!";
            } else {
                $message = "❌ Failed to reject payment!";
            }
            break;
            
        case 'delete':
            $stmt = $conn->prepare("DELETE FROM payments WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            if ($stmt->affected_rows > 0) {
                $message = "✅ Payment record deleted successfully!";
            } else {
                $message = "❌ Failed to delete payment record!";
            }
            break;
    }
}

// Get payments with pagination
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Filter by status if provided
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$status_clause = '';
if ($status_filter && in_array($status_filter, ['pending', 'completed', 'rejected'])) {
    $status_clause = "WHERE status = '$status_filter'";
}

// Get total payments count
$count_query = "SELECT COUNT(*) as total FROM payments $status_clause";
$result = $conn->query($count_query);
$total_payments = $result->fetch_assoc()['total'];
$total_pages = ceil($total_payments / $limit);

// Get payments for current page
$query = "SELECT p.*, u.name, u.email FROM payments p 
          LEFT JOIN users u ON p.user_id = u.id 
          $status_clause 
          ORDER BY p.created_at DESC LIMIT $offset, $limit";
$result = $conn->query($query);

// Get payment statistics
$stats = [];
$stats_result = $conn->query("SELECT status, COUNT(*) as count FROM payments GROUP BY status");
while ($row = $stats_result->fetch_assoc()) {
    $stats[$row['status']] = $row['count'];
}

$total_pending = $stats['pending'] ?? 0;
$total_approved = $stats['completed'] ?? 0;
$total_rejected = $stats['rejected'] ?? 0;

// Get total revenue
$revenue_result = $conn->query("SELECT SUM(price) as total FROM payments WHERE status = 'completed'");
$total_revenue = $revenue_result->fetch_assoc()['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Management | AI Website Builder</title>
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
        
        .payments-card {
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .payments-card h3 {
            font-size: 18px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        
        .payments-card h3 i {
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
        
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .status-pending {
            background-color: rgba(255, 166, 0, 0.2);
            color: #ffa600;
        }
        
        .status-completed {
            background-color: rgba(0, 255, 0, 0.2);
            color: #00ff00;
        }
        
        .status-approved {
            background-color: rgba(0, 255, 0, 0.2);
            color: #00ff00;
        }
        
        .status-rejected {
            background-color: rgba(255, 0, 0, 0.2);
            color: #ff0000;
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
        
        .btn-approve {
            background-color: rgba(0, 255, 0, 0.2);
            color: #00ff00;
        }
        
        .btn-reject {
            background-color: rgba(255, 0, 0, 0.2);
            color: #ff0000;
        }
        
        .btn-delete {
            background-color: rgba(255, 0, 0, 0.1);
            color: #ff0000;
        }
        
        .btn-view {
            background-color: rgba(0, 255, 247, 0.2);
            color: #00fff7;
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
        
        .filter-tabs {
            display: flex;
            margin-bottom: 20px;
            background-color: var(--secondary-bg);
            border-radius: 8px;
            overflow: hidden;
        }
        
        .filter-tab {
            padding: 10px 20px;
            text-decoration: none;
            color: var(--text-color);
            font-size: 14px;
            font-weight: 500;
            flex: 1;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .filter-tab:hover {
            background-color: rgba(255, 255, 255, 0.05);
        }
        
        .filter-tab.active {
            background: var(--accent-gradient);
            color: #000;
        }
        
        .payment-details {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        
        .payment-details.active {
            display: flex;
        }
        
        .payment-details-content {
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 30px;
            width: 90%;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
        }
        
        .payment-details-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .payment-details-header h3 {
            font-size: 20px;
            margin: 0;
        }
        
        .close-btn {
            background: none;
            border: none;
            color: var(--text-color);
            font-size: 24px;
            cursor: pointer;
        }
        
        .payment-info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .payment-info-item {
            margin-bottom: 10px;
        }
        
        .payment-info-item label {
            display: block;
            font-size: 12px;
            margin-bottom: 5px;
            color: #00fff7;
        }
        
        .payment-info-item p {
            font-size: 14px;
            margin: 0;
            word-break: break-word;
        }
        
        .payment-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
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
                <a href="payments.php" class="nav-link active">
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
            <h1 class="page-title">Payment Management</h1>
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
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <div class="stat-details">
                    <h3>$<?php echo number_format($total_revenue, 2); ?></h3>
                    <p>Total Revenue</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-details">
                    <h3><?php echo $total_pending; ?></h3>
                    <p>Pending Payments</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-details">
                    <h3><?php echo $total_approved; ?></h3>
                    <p>Approved Payments</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="stat-details">
                    <h3><?php echo $total_rejected; ?></h3>
                    <p>Rejected Payments</p>
                </div>
            </div>
        </div>
        
        <!-- Payments Table -->
        <div class="payments-card">
            <h3><i class="fas fa-credit-card"></i> Payment Transactions</h3>
            
            <!-- Filter Tabs -->
            <div class="filter-tabs">
                <a href="payments.php" class="filter-tab <?php echo !$status_filter ? 'active' : ''; ?>">All</a>
                <a href="payments.php?status=pending" class="filter-tab <?php echo $status_filter === 'pending' ? 'active' : ''; ?>">Pending</a>
                <a href="payments.php?status=completed" class="filter-tab <?php echo $status_filter === 'completed' ? 'active' : ''; ?>">Approved</a>
                <a href="payments.php?status=rejected" class="filter-tab <?php echo $status_filter === 'rejected' ? 'active' : ''; ?>">Rejected</a>
            </div>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Plan</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td>
                                    <?php if ($row['name']): ?>
                                        <?php echo htmlspecialchars($row['name']); ?><br>
                                        <small><?php echo htmlspecialchars($row['email']); ?></small>
                                    <?php else: ?>
                                        <small>User ID: <?php echo $row['user_id']; ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($row['plan']); ?></td>
                                <td>$<?php echo number_format($row['price'], 2); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $row['status']; ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <button class="action-btn btn-view" onclick="showPaymentDetails(<?php echo $row['id']; ?>, '<?php echo addslashes($row['name'] ?? 'User ID: ' . $row['user_id']); ?>', '<?php echo addslashes($row['email'] ?? ''); ?>', '<?php echo addslashes($row['plan']); ?>', '<?php echo $row['price']; ?>', '<?php echo $row['status']; ?>', '<?php echo date('M d, Y H:i', strtotime($row['created_at'])); ?>', '<?php echo addslashes($row['transaction_id'] ?? ''); ?>', '<?php echo addslashes($row['payment_method'] ?? ''); ?>', '<?php echo addslashes($row['address'] ?? ''); ?>', '<?php echo addslashes($row['phone'] ?? ''); ?>')">View</button>
                                    
                                    <?php if ($row['status'] === 'pending'): ?>
                                        <a href="?action=approve&id=<?php echo $row['id']; ?>" class="action-btn btn-approve" onclick="return confirm('Approve this payment?');">Approve</a>
                                        <a href="?action=reject&id=<?php echo $row['id']; ?>" class="action-btn btn-reject" onclick="return confirm('Reject this payment?');">Reject</a>
                                    <?php endif; ?>
                                    
                                    <a href="?action=delete&id=<?php echo $row['id']; ?>" class="action-btn btn-delete" onclick="return confirm('Delete this payment record? This action cannot be undone!');">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center;">No payments found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?><?php echo $status_filter ? '&status=' . $status_filter : ''; ?>">Previous</a>
                    <?php endif; ?>
                    
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <?php if ($i == $page): ?>
                            <span class="active"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="?page=<?php echo $i; ?><?php echo $status_filter ? '&status=' . $status_filter : ''; ?>"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    
                    <?php if ($page < $total_pages): ?>
                        <a href="?page=<?php echo $page + 1; ?><?php echo $status_filter ? '&status=' . $status_filter : ''; ?>">Next</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Payment Details Modal -->
    <div id="paymentDetailsModal" class="payment-details">
        <div class="payment-details-content">
            <div class="payment-details-header">
                <h3>Payment Details</h3>
                <button class="close-btn" onclick="closePaymentDetails()">&times;</button>
            </div>
            
            <div class="payment-info-grid">
                <div class="payment-info-item">
                    <label>Customer</label>
                    <p id="customerName"></p>
                </div>
                
                <div class="payment-info-item">
                    <label>Email</label>
                    <p id="customerEmail"></p>
                </div>
                
                <div class="payment-info-item">
                    <label>Plan</label>
                    <p id="planName"></p>
                </div>
                
                <div class="payment-info-item">
                    <label>Amount</label>
                    <p id="paymentAmount"></p>
                </div>
                
                <div class="payment-info-item">
                    <label>Status</label>
                    <p id="paymentStatus"></p>
                </div>
                
                <div class="payment-info-item">
                    <label>Date</label>
                    <p id="paymentDate"></p>
                </div>
                
                <div class="payment-info-item">
                    <label>Transaction ID</label>
                    <p id="transactionId"></p>
                </div>
                
                <div class="payment-info-item">
                    <label>Payment Method</label>
                    <p id="paymentMethod"></p>
                </div>
            </div>
            
            <div class="payment-info-item">
                <label>Address</label>
                <p id="customerAddress"></p>
            </div>
            
            <div class="payment-info-item">
                <label>Phone</label>
                <p id="customerPhone"></p>
            </div>
            
            <div class="payment-actions" id="modalActions">
                <!-- Actions will be added dynamically -->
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
        
        // Payment details modal functions
        function showPaymentDetails(id, name, email, plan, amount, status, date, transactionId, paymentMethod, address, phone) {
            document.getElementById('customerName').textContent = name;
            document.getElementById('customerEmail').textContent = email || 'N/A';
            document.getElementById('planName').textContent = plan;
            document.getElementById('paymentAmount').textContent = '$' + parseFloat(amount).toFixed(2);
            
            const statusElement = document.getElementById('paymentStatus');
            statusElement.textContent = status.charAt(0).toUpperCase() + status.slice(1);
            statusElement.className = '';
            statusElement.classList.add('status-badge', 'status-' + status);
            
            document.getElementById('paymentDate').textContent = date;
            document.getElementById('transactionId').textContent = transactionId || 'N/A';
            document.getElementById('paymentMethod').textContent = paymentMethod || 'N/A';
            document.getElementById('customerAddress').textContent = address || 'N/A';
            document.getElementById('customerPhone').textContent = phone || 'N/A';
            
            // Add action buttons
            const actionsContainer = document.getElementById('modalActions');
            actionsContainer.innerHTML = '';
            
            if (status === 'pending') {
                const approveBtn = document.createElement('a');
                approveBtn.href = '?action=approve&id=' + id;
                approveBtn.className = 'action-btn btn-approve';
                approveBtn.textContent = 'Approve';
                approveBtn.onclick = function() { return confirm('Approve this payment?'); };
                actionsContainer.appendChild(approveBtn);
                
                const rejectBtn = document.createElement('a');
                rejectBtn.href = '?action=reject&id=' + id;
                rejectBtn.className = 'action-btn btn-reject';
                rejectBtn.textContent = 'Reject';
                rejectBtn.onclick = function() { return confirm('Reject this payment?'); };
                actionsContainer.appendChild(rejectBtn);
            }
            
            const deleteBtn = document.createElement('a');
            deleteBtn.href = '?action=delete&id=' + id;
            deleteBtn.className = 'action-btn btn-delete';
            deleteBtn.textContent = 'Delete';
            deleteBtn.onclick = function() { return confirm('Delete this payment record? This action cannot be undone!'); };
            actionsContainer.appendChild(deleteBtn);
            
            document.getElementById('paymentDetailsModal').classList.add('active');
        }
        
        function closePaymentDetails() {
            document.getElementById('paymentDetailsModal').classList.remove('active');
        }
        
        // Close modal when clicking outside of it
        window.onclick = function(event) {
            const modal = document.getElementById('paymentDetailsModal');
            if (event.target === modal) {
                closePaymentDetails();
            }
        };
    </script>
</body>
</html>
