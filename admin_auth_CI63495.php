<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Protect all admin pages from unauthenticated visitors
if (empty($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login_CI63495.php');
    exit();
}
?>