<?php
session_start();

// Unset all session variables
$_SESSION = array();

// Destroy the session cookie (if using cookies for session management)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Finally, destroy the session
session_destroy();

// Redirect the user back to the menu or home page
header("Location: menu.php"); 
exit();
?>