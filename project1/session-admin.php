<?php
// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in and is an admin
if (!isset($_SESSION["loggedIn"]) && $_SESSION["loggedIn"] !== true && !isset($_SESSION["role"]) && $_SESSION["role"] !== 'Admin') {
    header("Location: login.php");
    exit();
}
?>
