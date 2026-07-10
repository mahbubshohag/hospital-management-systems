<?php
/*
==========================================
File Name : complete_appointment.php
Project   : Hospital Management System
Developer : Mahbub Shohag
Description : Doctor Complete Appointment
==========================================
*/

session_start();

include "../includes/db.php";

// Doctor Login Check
if(!isset($_SESSION['doctor_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_GET['id'])){

    $doctor_id = $_SESSION['doctor_id'];
    $id = $_GET['id'];

    // নিজের Appointment কিনা চেক
    $check = mysqli_query($conn,
    "SELECT * FROM appointments
    WHERE id='$id' AND doctor_id='$doctor_id'");

    if(mysqli_num_rows($check)>0){

        mysqli_query($conn,
        "UPDATE appointments
        SET status='Completed'
        WHERE id='$id'");

    }

}

header("Location: appointments.php");
exit();