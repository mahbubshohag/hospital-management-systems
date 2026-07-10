<?php
/*
==========================================
File Name : patient_list.php
Project   : Hospital Management System
Developer : Mahbub Shohag
Description : Patient List
==========================================
*/

session_start();

include "../includes/db.php";

// Admin Login Check
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch All Patients
$query = "SELECT * FROM patients ORDER BY id DESC";
$result = mysqli_query($conn, $query);

include "includes/header.php";
include "includes/sidebar.php";
include "includes/topbar.php";
?>

<div class="main-content">

    <div class="dashboard-title">

        <h2>
            <i class="fa-solid fa-user-group"></i>
            Patient List
        </h2>

        <p>Manage all registered patients.</p>

    </div>

    <div class="table-container">

        <h3 class="table-title">All Patients</h3>

        <table>

            <thead>

                <tr>

                    <th>SL</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Gender</th>
                    <th>Age</th>
                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

            <?php

            if(mysqli_num_rows($result)>0){

                $sl=1;

                while($row=mysqli_fetch_assoc($result)){

            ?>

                <tr>

                    <td><?php echo $sl++; ?></td>

                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>

                    <td><?php echo htmlspecialchars($row['email']); ?></td>

                    <td><?php echo htmlspecialchars($row['phone']); ?></td>

                    <td><?php echo htmlspecialchars($row['gender']); ?></td>

                    <td><?php echo htmlspecialchars($row['age']); ?></td>

                    <td>

                        <a
                        href="view_patient.php?id=<?php echo $row['id']; ?>"
                        class="btn btn-edit">

                            <i class="fa-solid fa-eye"></i>
                            View

                        </a>

                        <a
                        href="delete_patient.php?id=<?php echo $row['id']; ?>"
                        class="btn btn-delete"
                        onclick="return confirm('Are you sure you want to delete this patient?')">

                            <i class="fa-solid fa-trash"></i>
                            Delete

                        </a>

                    </td>

                </tr>

            <?php

                }

            }else{

            ?>

                <tr>

                    <td colspan="7">No Patient Found.</td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<?php include "includes/footer.php"; ?>