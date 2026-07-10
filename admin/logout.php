<?php
/*
==========================================
File Name : logout.php
Project   : Hospital Management System
Developer : Mahbub Shohag
Description : Admin Logout
==========================================
*/

session_start();

// Unset all session variables for admin
if(isset($_SESSION['admin_id'])){
    unset($_SESSION['admin_id']);
}

if(isset($_SESSION['admin_name'])){
    unset($_SESSION['admin_name']);
}

// Destroy session
session_unset();
session_destroy();

// Redirect to admin login page
header("Location: login.php");
exit();

?>
