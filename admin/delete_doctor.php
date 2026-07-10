<?php
/*
==========================================
File Name : delete_doctor.php
Project   : Hospital Management System
Developer : Mahbub Shohag
Description : Delete Doctor
==========================================
*/

session_start();

include "../includes/db.php";

// Admin Login Check
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Check ID
if(!isset($_GET['id'])){
    header("Location: doctor_list.php");
    exit();
}

$id = $_GET['id'];

// Delete Doctor
$delete = mysqli_query($conn, "DELETE FROM doctors WHERE id='$id'");

if($delete){

    header("Location: doctor_list.php");
    exit();

}else{

    echo "Delete Failed.";

}
?>