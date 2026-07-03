<?php
/**
 * Admin Authentication Check
 * Ensures only logged-in administrators can access protected pages
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // Check if we are in a subdirectory
    $path_prefix = (basename(dirname($_SERVER['PHP_SELF'])) == 'admin') ? '' : '../';
    header("Location: " . $path_prefix . "login.php");
    exit();
}
?>
