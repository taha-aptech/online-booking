<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Redirect customer to index.php if they try to access admin pages
if ($_SESSION['role'] == 'customer') {
    header("Location: index.php");
    exit;
}
?>
