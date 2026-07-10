<?php
/*
==========================================
File Name : complete_appointment.php
Project   : Hospital Management System
Developer : Mahbub Shohag
Description : Complete Appointment
==========================================
*/

session_start();

include "../includes/db.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: appointment_list.php");
    exit();
}

$id = $_GET['id'];

$query = "UPDATE appointments
          SET status='Completed'
          WHERE id='$id'";

if(mysqli_query($conn, $query)){

    header("Location: appointment_list.php");
    exit();

}else{

    echo "Something went wrong.";

}
?>