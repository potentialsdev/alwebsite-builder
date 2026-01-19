<?php
session_start();
require 'db.php';
header('Content-Type: application/json');

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($name) || empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => '❌ All fields are required']);
    exit;
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => '❌ Email already registered!']);
    exit;
}

$query = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$query->bind_param("sss", $name, $email, $passwordHash);

if ($query->execute()) {
    echo json_encode(['success' => true, 'message' => '✅ Signup successful. Please login to continue.']);
} else {
    echo json_encode(['success' => false, 'message' => '❌ Signup failed!']);
}
