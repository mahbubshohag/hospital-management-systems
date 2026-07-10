<?php
/*
==========================================
File Name : appointments.php
Project   : Hospital Management System
Developer : Mahbub Shohag
Description : Doctor Appointment List
==========================================
*/

session_start();

include "../includes/db.php";

// Check Doctor Login
if (!isset($_SESSION['doctor_id'])) {
    header("Location: login.php");
    exit();
}

$doctor_id = $_SESSION['doctor_id'];

// Fetch Doctor Appointments
$query = "SELECT
            appointments.*,
            patients.full_name AS patient_name
          FROM appointments
          INNER JOIN patients
          ON appointments.patient_id = patients.id
          WHERE appointments.doctor_id='$doctor_id'
          ORDER BY appointment_date DESC";

$result = mysqli_query($conn,$query);

include "includes/header.php";
include "includes/sidebar.php";
include "includes/topbar.php";
?>

<div class="main-content">

    <div class="dashboard-title">

        <h2>

            <i class="fa-solid fa-calendar-check"></i>

            My Appointments

        </h2>

        <p>

            View all your appointments.

        </p>

    </div>

    <div class="table-container">

        <h3 class="table-title">

            Appointment List

        </h3>

        <table class="appointment-table">

            <thead>

                <tr>

                    <th>SL</th>
                    <th>Patient</th>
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

                <td><?php echo $row['appointment_date']; ?></td>

                <td><?php echo date("h:i A",strtotime($row['appointment_time'])); ?></td>

                <td><?php echo htmlspecialchars($row['problem']); ?></td>

                <td>

                    <span class="status <?php echo strtolower($row['status']); ?>">

                        <?php echo $row['status']; ?>

                    </span>

                </td>

                <td>

                    <?php if($row['status']=="Pending"){ ?>

                        <a
                        href="approve_appointments.php?id=<?php echo $row['id']; ?>"
                        class="btn btn-success">

                            <i class="fa-solid fa-check"></i>

                            Approve

                        </a>

                    <?php } ?>

                    <?php if($row['status']=="Approved"){ ?>

                        <a
                        href="complete_appointments.php?id=<?php echo $row['id']; ?>"
                        class="btn btn-primary">

                            <i class="fa-solid fa-circle-check"></i>

                            Complete

                        </a>

                    <?php } ?>

                </td>

            </tr>

            <?php

                }

            }else{

            ?>

            <tr>

                <td colspan="7">

                    No Appointment Found.

                </td>

            </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<?php include "includes/footer.php"; ?>