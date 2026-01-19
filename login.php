<?php
// Set secure session parameters before session start
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 1);

session_start();
require 'db.php';
header('Content-Type: application/json');

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => '❌ All fields are required']);
    exit;
}

$query = $conn->prepare("SELECT id, password, role FROM users WHERE email = ?");
$query->bind_param("s", $email);
$query->execute();
$query->store_result();

if ($query->num_rows > 0) {
    $query->bind_result($userId, $hashedPassword, $role);
    $query->fetch();

    if (password_verify($password, $hashedPassword)) {
        $_SESSION['user_id'] = $userId;
        $_SESSION['role'] = $role;
        $_SESSION['last_activity'] = time();
        $_SESSION['created'] = time();
        // Regenerate session ID to prevent session fixation
        session_regenerate_id(true);
        echo json_encode(['success' => true, 'role' => $role]);
    } else {
        echo json_encode(['success' => false, 'message' => '❌ Invalid password']);
    }
} else {
    echo json_encode(['success' => false, 'message' => '❌ Email not found. Please signup']);
}
