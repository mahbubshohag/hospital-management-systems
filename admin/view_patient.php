<?php
/*
==========================================
File Name : view_patient.php
Project   : Hospital Management System
Developer : Mahbub Shohag
Description : View Patient Details
==========================================
*/

session_start();

include "../includes/db.php";

// Admin Login Check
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

// Get Patient Information
$query = "SELECT * FROM patients WHERE id='$id'";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result)==0){
    die("Patient not found.");
}

$patient = mysqli_fetch_assoc($result);

include "includes/header.php";
include "includes/sidebar.php";
include "includes/topbar.php";
?>

<div class="main-content">

    <div class="dashboard-title">

        <h2>
            <i class="fa-solid fa-user"></i>
            Patient Details
        </h2>

        <p>View complete information about the patient.</p>

    </div>

    <div class="profile-card">

        <div class="profile-header">

            <i class="fa-solid fa-user-circle fa-5x"></i>

            <h2><?php echo htmlspecialchars($patient['full_name']); ?></h2>

            <p>Registered Patient</p>

        </div>

        <div class="profile-info">

            <div class="info-row">
                <span>Email</span>
                <strong><?php echo htmlspecialchars($patient['email']); ?></strong>
            </div>

            <div class="info-row">
                <span>Phone</span>
                <strong><?php echo htmlspecialchars($patient['phone']); ?></strong>
            </div>

            <div class="info-row">
                <span>Gender</span>
                <strong><?php echo htmlspecialchars($patient['gender']); ?></strong>
            </div>

            <div class="info-row">
                <span>Age</span>
                <strong><?php echo htmlspecialchars($patient['age']); ?></strong>
            </div>

            <div class="info-row">
                <span>Address</span>
                <strong><?php echo htmlspecialchars($patient['address']); ?></strong>
            </div>

            <div class="info-row">
                <span>Registered At</span>
                <strong><?php echo $patient['created_at']; ?></strong>
            </div>

        </div>

        <a href="patient_list.php" class="btn btn-add">
            <i class="fa-solid fa-arrow-left"></i>
            Back to Patient List
        </a>

    </div>

</div>

<?php include "includes/footer.php"; ?>