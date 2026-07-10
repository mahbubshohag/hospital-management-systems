<?php
// ==========================================
// Database Connection File
// Project: Hospital Management System
// Developer: Mahbub Shohag
// ==========================================

// Database Credentials
$host = "localhost";
$username = "root";
$password = "";
$database = "hospital_db";

// Create Connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check Connection
if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

// Set Character Encoding
mysqli_set_charset($conn, "utf8");
?>