<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in AND has the 'admin' role
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    // If not an admin, kick them back to the homepage
    header("Location: ../index.php");
    exit();
}
?>