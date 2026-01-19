<?php
// Set secure session parameters
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 1);

session_start();
require '../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $query = $conn->prepare("SELECT id, password FROM users WHERE email = ? AND role = 'admin'");
    $query->bind_param("s", $email);
    $query->execute();
    $query->store_result();

    if ($query->num_rows > 0) {
        $query->bind_result($admin_id, $hashedPassword);
        $query->fetch();
        if (password_verify($password, $hashedPassword)) {
            $_SESSION['admin_id'] = $admin_id;
            $_SESSION['last_activity'] = time();
            $_SESSION['created'] = time();
            // Regenerate session ID to prevent session fixation
            session_regenerate_id(true);
            header("Location: adimindex.php");  // ✅ Your correct redirect
            exit();
        }
    }

    $error = "❌ Invalid credentials";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #0f001e;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-box {
            background-color: #1a1a2b;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 255, 247, 0.1);
            width: 100%;
            max-width: 400px;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        input[type="email"],
        input[type="password"] {
            width: 94%;
            padding: 12px;
            margin-bottom: 20px;
            background: #292944;
            color: white;
            border: none;
            border-radius: 6px;
        }

        input::placeholder {
            color: #ccc;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #00bcd4;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: linear-gradient(90deg, #00fff7, #ff00ff);
            color: black;
        }

        .error-msg {
            color: #ff4d4d;
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>🔐 Admin Login</h2>

    <?php if (isset($error)) echo "<div class='error-msg'>$error</div>"; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
