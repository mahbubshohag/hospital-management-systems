<?php
/*
==========================================
File Name : approve_appointment.php
Project   : Hospital Management System
Developer : Mahbub Shohag
Description : Approve Appointment
==========================================
*/

session_start();

include "../includes/db.php";

// Check Admin Login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Check Appointment ID
if (!isset($_GET['id'])) {
    header("Location: appointment_list.php");
    exit();
}

$id = $_GET['id'];

// Update Status
$query = "UPDATE appointments 
          SET status='Approved' 
          WHERE id='$id'";

if(mysqli_query($conn, $query)){

    header("Location: appointment_list.php");
    exit();

}else{

    echo "Something went wrong.";

}
?>