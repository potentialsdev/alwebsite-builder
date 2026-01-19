<?php
session_start();

// Clear all session variables
session_unset();

// Destroy the session
session_destroy();

// Delete the session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Redirect to index page
header("Location: index.php");
exit;
