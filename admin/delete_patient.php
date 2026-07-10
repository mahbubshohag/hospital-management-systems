<?php
/*
==========================================
File Name : delete_patient.php
Project   : Hospital Management System
Developer : Mahbub Shohag
Description : Delete Patient
==========================================
*/

session_start();

include "../includes/db.php";

// Check Admin Login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Check Patient ID
if (!isset($_GET['id'])) {
    header("Location: patient_list.php");
    exit();
}

$id = $_GET['id'];

// Delete Patient
$delete = mysqli_query($conn, "DELETE FROM patients WHERE id='$id'");

if($delete){

    header("Location: patient_list.php");
    exit();

}else{

    echo "Delete Failed.";

}
?>