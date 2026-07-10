<?php
/*
==========================================
File Name : appointment_list.php
Project   : Hospital Management System
Developer : Mahbub Shohag
Description : Appointment List
==========================================
*/

session_start();

include "../includes/db.php";

// Check Admin Login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch All Appointments
$query = "SELECT
            appointments.*,
            patients.full_name AS patient_name,
            doctors.full_name AS doctor_name
          FROM appointments
          INNER JOIN patients
          ON appointments.patient_id = patients.id
          INNER JOIN doctors
          ON appointments.doctor_id = doctors.id
          ORDER BY appointments.id DESC";

$result = mysqli_query($conn, $query);

include "includes/header.php";
include "includes/sidebar.php";
include "includes/topbar.php";
?>

<div class="main-content">

    <div class="dashboard-title">

        <h2>
            <i class="fa-solid fa-calendar-check"></i>
            Appointment List
        </h2>

        <p>Manage all appointments.</p>

    </div>

    <div class="table-container">

        <h3 class="table-title">All Appointments</h3>

        <table>

            <thead>

                <tr>

                    <th>SL</th>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Problem</th>
                    <th>Status</th>
                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

            <?php

            if(mysqli_num_rows($result)>0){

                $sl = 1;

                while($row=mysqli_fetch_assoc($result)){

            ?>

            <tr>

                <td><?php echo $sl++; ?></td>

                <td><?php echo htmlspecialchars($row['patient_name']); ?></td>

                <td><?php echo htmlspecialchars($row['doctor_name']); ?></td>

                <td><?php echo $row['appointment_date']; ?></td>

                <td><?php echo date("h:i A",strtotime($row['appointment_time'])); ?></td>

                <td><?php echo htmlspecialchars($row['problem']); ?></td>

                <td>

                    <span class="status <?php echo strtolower($row['status']); ?>">
                        <?php echo $row['status']; ?>
                    </span>

                </td>

                <td>

                    <a
                    href="approve_appointment.php?id=<?php echo $row['id']; ?>"
                    class="btn btn-success">

                        <i class="fa-solid fa-check"></i>
                        Approve

                    </a>

                    <a
                    href="reject_appointment.php?id=<?php echo $row['id']; ?>"
                    class="btn btn-delete">

                        <i class="fa-solid fa-xmark"></i>
                        Reject

                    </a>

                    <a
                    href="complete_appointment.php?id=<?php echo $row['id']; ?>"
                    class="btn btn-edit">

                        <i class="fa-solid fa-circle-check"></i>
                        Complete

                    </a>

                </td>

            </tr>

            <?php

                }

            }else{

            ?>

            <tr>

                <td colspan="8">

                    No Appointment Found.

                </td>

            </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<?php include "includes/footer.php"; ?>