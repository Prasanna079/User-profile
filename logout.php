<?php
session_start();

// Clear remember token from cookie
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, '/');
}

// Clear session
$_SESSION = [];
session_destroy();

// Set flash message for login page
session_start();
$_SESSION['flash_success'] = 'You have been logged out successfully.';

// Redirect to login
header('Location: login.php');
exit;
