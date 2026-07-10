<?php
/*
==========================================
File Name : dashboard.php
Project   : Hospital Management System
Developer : Mahbub Shohag
Description : Doctor Dashboard
==========================================
*/

session_start();

include "../includes/db.php";

// Check Doctor Login
if(!isset($_SESSION['doctor_id'])){
    header("Location: login.php");
    exit();
}

$doctor_id   = $_SESSION['doctor_id'];
$doctor_name = $_SESSION['doctor_name'];

// Total Appointments
$total = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total FROM appointments WHERE doctor_id='$doctor_id'"));

// Pending
$pending = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total FROM appointments WHERE doctor_id='$doctor_id' AND status='Pending'"));

// Approved
$approved = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total FROM appointments WHERE doctor_id='$doctor_id' AND status='Approved'"));

// Completed
$completed = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total FROM appointments WHERE doctor_id='$doctor_id' AND status='Completed'"));

include "includes/header.php";
include "includes/sidebar.php";
include "includes/topbar.php";
?>

<div class="main-content">

    <div class="dashboard-title">

        <h2>
            <i class="fa-solid fa-user-doctor"></i>
            Doctor Dashboard
        </h2>

        <p>
            Welcome Dr. <?php echo htmlspecialchars($doctor_name); ?>
        </p>

    </div>

    <div class="cards">

        <div class="card">

            <i class="fa-solid fa-calendar-check fa-2x"></i>

            <h3>Total Appointments</h3>

            <h1><?php echo $total['total']; ?></h1>

        </div>

        <div class="card">

            <i class="fa-solid fa-clock fa-2x"></i>

            <h3>Pending</h3>

            <h1><?php echo $pending['total']; ?></h1>

        </div>

        <div class="card">

            <i class="fa-solid fa-circle-check fa-2x"></i>

            <h3>Approved</h3>

            <h1><?php echo $approved['total']; ?></h1>

        </div>

        <div class="card">

            <i class="fa-solid fa-square-check fa-2x"></i>

            <h3>Completed</h3>

            <h1><?php echo $completed['total']; ?></h1>

        </div>

    </div>

</div>

<?php include "includes/footer.php"; ?>