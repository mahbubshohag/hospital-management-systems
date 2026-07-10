<?php
/*
==========================================
File Name : logout.php
Project   : Hospital Management System
Developer : Mahbub Shohag
Description : Doctor Logout
==========================================
*/

session_start();

session_destroy();

header("Location: login.php");

exit();

?>