<?php
/*
==========================================
File Name : profile.php
Project   : Hospital Management System
Developer : Mahbub Shohag
Description : Doctor Profile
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

// Fetch Doctor Information
$query = "SELECT doctors.*, departments.department_name
          FROM doctors
          INNER JOIN departments
          ON doctors.department_id = departments.id
          WHERE doctors.id='$doctor_id'";

$result = mysqli_query($conn, $query);

$doctor = mysqli_fetch_assoc($result);

include "includes/header.php";
include "includes/sidebar.php";
include "includes/topbar.php";
?>

<div class="main-content">

    <div class="dashboard-title">

        <h2>

            <i class="fa-solid fa-user-doctor"></i>

            My Profile

        </h2>

        <p>

            Doctor Information

        </p>

    </div>

    <div class="table-container">

        <h3 class="table-title">

            Profile Details

        </h3>

        <table class="appointment-table">

            <tr>

                <th width="30%">Full Name</th>

                <td><?php echo htmlspecialchars($doctor['full_name']); ?></td>

            </tr>

            <tr>

                <th>Email</th>

                <td><?php echo htmlspecialchars($doctor['email']); ?></td>

            </tr>

            <tr>

                <th>Phone</th>

                <td><?php echo htmlspecialchars($doctor['phone']); ?></td>

            </tr>

            <tr>

                <th>Department</th>

                <td><?php echo htmlspecialchars($doctor['department_name']); ?></td>

            </tr>

            <tr>

                <th>Qualification</th>

                <td><?php echo htmlspecialchars($doctor['qualification']); ?></td>

            </tr>

            <tr>

                <th>Experience</th>

                <td><?php echo $doctor['experience']; ?> Years</td>

            </tr>

            <tr>

                <th>Joined Date</th>

                <td><?php echo $doctor['created_at']; ?></td>

            </tr>

        </table>

        <br>

        <a href="dashboard.php" class="btn btn-primary">

            <i class="fa-solid fa-arrow-left"></i>

            Back to Dashboard

        </a>

    </div>

</div>

<?php include "includes/footer.php"; ?>