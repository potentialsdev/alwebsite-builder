<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><title>Admin Dashboard</title></head>
<body>
<h2>Welcome Admin</h2>
<p><a href="payments.php">🧾 Manage Payments</a> | <a href="logout.php">Logout</a></p>
</body>
</html>
