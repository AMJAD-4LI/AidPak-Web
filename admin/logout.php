<?php
session_start();

// Unset only admin related session variables
unset($_SESSION['admin_logged_in']);
unset($_SESSION['admin_id']);
unset($_SESSION['admin_username']);
unset($_SESSION['admin_name']);

// If no other session variables exist, destroy session
if (empty($_SESSION)) {
    session_destroy();
}

header("Location: login.php");
exit();
?>
