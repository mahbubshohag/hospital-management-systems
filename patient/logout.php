<?php
/*
==========================================
File Name : logout.php
Project   : Hospital Management System
Developer : Mahbub Shohag
Description : Patient Logout
==========================================
*/

session_start();

session_destroy();

header("Location: login.php");

exit();