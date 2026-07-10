<?php
/*
==========================================
File Name : dashboard.php
Project   : Hospital Management System
Developer : Mahbub Shohag
Description : Patient Dashboard
==========================================
*/

session_start();

include "../includes/db.php";

// Patient Login Check
if(!isset($_SESSION['patient_id'])){
    header("Location: login.php");
    exit();
}

$patient_id = $_SESSION['patient_id'];

// Total Appointment
$total = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM appointments
WHERE patient_id='$patient_id'
"));

// Pending
$pending = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM appointments
WHERE patient_id='$patient_id'
AND status='Pending'
"));

// Approved
$approved = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM appointments
WHERE patient_id='$patient_id'
AND status='Approved'
"));

// Completed
$completed = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM appointments
WHERE patient_id='$patient_id'
AND status='Completed'
"));

// Recent Appointments
$recent = mysqli_query($conn,"
SELECT
appointments.*,
doctors.full_name AS doctor_name
FROM appointments
INNER JOIN doctors
ON appointments.doctor_id=doctors.id
WHERE appointments.patient_id='$patient_id'
ORDER BY appointments.id DESC
LIMIT 5
");

include "includes/header.php";
include "includes/sidebar.php";
include "includes/topbar.php";
?>

<div class="main-content">

<div class="dashboard-title">

<h2>
<i class="fa-solid fa-hospital-user"></i>
Patient Dashboard
</h2>

<p>
Welcome,
<?php echo $_SESSION['patient_name']; ?>
</p>

</div>

<div class="cards">

<div class="card">
<i class="fa-solid fa-calendar-check"></i>
<h3>Total Appointments</h3>
<h1><?php echo $total['total']; ?></h1>
</div>

<div class="card">
<i class="fa-solid fa-hourglass-half"></i>
<h3>Pending</h3>
<h1><?php echo $pending['total']; ?></h1>
</div>

<div class="card">
<i class="fa-solid fa-circle-check"></i>
<h3>Approved</h3>
<h1><?php echo $approved['total']; ?></h1>
</div>

<div class="card">
<i class="fa-solid fa-square-check"></i>
<h3>Completed</h3>
<h1><?php echo $completed['total']; ?></h1>
</div>

</div>

<div class="table-container">

<h2 class="table-title">
Recent Appointments
</h2>

<table class="appointment-table">

<thead>

<tr>

<th>Doctor</th>
<th>Date</th>
<th>Time</th>
<th>Status</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($recent)>0){

while($row=mysqli_fetch_assoc($recent)){

?>

<tr>

<td><?php echo htmlspecialchars($row['doctor_name']); ?></td>

<td><?php echo $row['appointment_date']; ?></td>

<td><?php echo date("h:i A",strtotime($row['appointment_time'])); ?></td>

<td>

<span class="status <?php echo strtolower($row['status']); ?>">

<?php echo $row['status']; ?>

</span>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="4">

No Appointment Found

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<?php include "includes/footer.php"; ?>