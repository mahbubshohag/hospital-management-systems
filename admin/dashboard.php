<?php
/*
==========================================
File Name : dashboard.php
Project   : Hospital Management System
Developer : Mahbub Shohag
Description : Admin Dashboard
==========================================
*/

session_start();

include "../includes/db.php";

// যদি Admin Login না থাকে তাহলে Login Page-এ পাঠাবে
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

/* ==========================================
   Dashboard Statistics
========================================== */

// Total Doctors
$query = "SELECT COUNT(*) AS total_doctors FROM doctors";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
$total_doctors = $row['total_doctors'];

// Total Patients
$query = "SELECT COUNT(*) AS total_patients FROM patients";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
$total_patients = $row['total_patients'];

// Total Appointments
$query = "SELECT COUNT(*) AS total_appointments FROM appointments";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
$total_appointments = $row['total_appointments'];

// Pending Appointments
$query = "SELECT COUNT(*) AS pending_appointments
          FROM appointments
          WHERE status='Pending'";

$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
$pending_appointments = $row['pending_appointments'];

/* ==========================================
   Recent Appointments
========================================== */

$query = "SELECT
            appointments.appointment_date,
            appointments.appointment_time,
            appointments.status,
            patients.full_name AS patient_name,
            doctors.full_name AS doctor_name
          FROM appointments
          INNER JOIN patients
              ON appointments.patient_id = patients.id
          INNER JOIN doctors
              ON appointments.doctor_id = doctors.id
          ORDER BY appointments.created_at DESC
          LIMIT 5";

$recent_result = mysqli_query($conn, $query);

include "includes/header.php";
include "includes/sidebar.php";
include "includes/topbar.php";
?>

<div class="main-content">

    <div class="dashboard-title">

<h2>
<i class="fa-solid fa-hospital"></i>
Admin Dashboard
</h2>

<p>
Welcome to Hospital Management System
</p>

</div>

<div class="cards">


<div class="card">

<i class="fa-solid fa-user-doctor fa-2x"></i>

<h3>Total Doctors</h3>

<h1>
<?php echo $total_doctors; ?>
</h1>

</div>



<div class="card">

<i class="fa-solid fa-user-group fa-2x"></i>

<h3>Total Patients</h3>

<h1>
<?php echo $total_patients; ?>
</h1>

</div>



<div class="card">

<i class="fa-solid fa-calendar-check fa-2x"></i>

<h3>Total Appointments</h3>

<h1>
<?php echo $total_appointments; ?>
</h1>

</div>



<div class="card">

<i class="fa-solid fa-clock fa-2x"></i>

<h3>Pending Appointments</h3>

<h1>
<?php echo $pending_appointments; ?>
</h1>

</div>


</div>

 <div class="table-container">

    <h2 class="table-title">Recent Appointments</h2>

    <table>

        <thead>

            <tr>

                <th>Patient</th>

                <th>Doctor</th>

                <th>Date</th>

                <th>Time</th>

                <th>Status</th>

            </tr>

        </thead>

        <tbody>

        <?php

        if(mysqli_num_rows($recent_result)>0){

            while($row=mysqli_fetch_assoc($recent_result)){

        ?>

            <tr>

                <td><?php echo htmlspecialchars($row['patient_name']); ?></td>

                <td><?php echo htmlspecialchars($row['doctor_name']); ?></td>

                <td><?php echo $row['appointment_date']; ?></td>

                <td><?php echo date("h:i A", strtotime($row['appointment_time'])); ?></td>

                <td>

                    <span class="status <?php echo strtolower($row['status']); ?>">

                        <?php echo $row['status']; ?>

                    </span>

                </td>

            </tr>

        <?php

            }

        }else{

            echo "<tr><td colspan='5'>No Appointments Found.</td></tr>";

        }

        ?>

        </tbody>

    </table>

</div>

<?php include "includes/footer.php"; ?>