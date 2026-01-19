<?php
// Session security checks
function check_session_security() {
    // If no session is started, set parameters and start it
    if (session_status() == PHP_SESSION_NONE) {
        // Set session security parameters before starting the session
        ini_set('session.cookie_httponly', 1);
        ini_set('session.use_only_cookies', 1);
        ini_set('session.cookie_secure', 1);
        
        session_start();
    }

    // Set created timestamp if not set and user is logged in
    if (!isset($_SESSION['created']) && (isset($_SESSION['user_id']) || isset($_SESSION['admin_id']))) {
        $_SESSION['created'] = time();
    }

    // Check if user is logged in
    if (isset($_SESSION['user_id']) || isset($_SESSION['admin_id'])) {
        // Check session timeout (30 minutes)
        $timeout = 1800; // 30 minutes in seconds
        
        if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
            // Session has expired
            session_unset();
            session_destroy();
            return false;
        }

        // Check if session is too old (24 hours)
        $session_life = 86400; // 24 hours in seconds
        if (isset($_SESSION['created']) && (time() - $_SESSION['created'] > $session_life)) {
            // Session has lived too long
            session_unset();
            session_destroy();
            return false;
        }

        // Update last activity time stamp
        $_SESSION['last_activity'] = time();

        return true;
    }

    return false;
}