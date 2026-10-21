<?php
// Check if session is already started before starting it
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if(!isset($_SESSION['admin_id']) || strlen($_SESSION['admin_id']) == 0) {
    header('location:../login.php');
    exit();
}
?>
