<?php
/*
==========================================
File Name : doctor_list.php
Project   : Hospital Management System
Developer : Mahbub Shohag
Description : Doctor List
==========================================
*/

session_start();

include "../includes/db.php";

// Check Admin Login
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

// Fetch Doctors with Department Name
$query = "SELECT doctors.*, departments.department_name
          FROM doctors
          INNER JOIN departments
          ON doctors.department_id = departments.id
          ORDER BY doctors.id DESC";

$result = mysqli_query($conn, $query);

include "includes/header.php";
include "includes/sidebar.php";
include "includes/topbar.php";
?>

<div class="main-content">

    <div class="dashboard-title">

        <h2>
            <i class="fa-solid fa-user-doctor"></i>
            Doctor List
        </h2>

        <p>Manage all registered doctors.</p>

    </div>

    <div class="table-container">

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">

            <h3 class="table-title">All Doctors</h3>

            <a href="add_doctor.php" class="btn btn-add">
                <i class="fa-solid fa-plus"></i>
                Add Doctor
            </a>

        </div>

        <table>

            <thead>

                <tr>

                    <th>SL</th>

                    <th>Name</th>

                    <th>Department</th>

                    <th>Email</th>

                    <th>Phone</th>

                    <th>Qualification</th>

                    <th>Experience</th>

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

                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>

                    <td><?php echo htmlspecialchars($row['department_name']); ?></td>

                    <td><?php echo htmlspecialchars($row['email']); ?></td>

                    <td><?php echo htmlspecialchars($row['phone']); ?></td>

                    <td><?php echo htmlspecialchars($row['qualification']); ?></td>

                    <td><?php echo $row['experience']; ?> Years</td>

                    <td>

                        <a
                        href="edit_doctor.php?id=<?php echo $row['id']; ?>"
                        class="btn btn-edit">

                        <i class="fa-solid fa-pen-to-square"></i>
                        Edit

                        </a>

                        <a
                        href="delete_doctor.php?id=<?php echo $row['id']; ?>"
                        class="btn btn-delete"
                        onclick="return confirm('Are you sure you want to delete this doctor?')">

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

                    <td colspan="8">No Doctor Found.</td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<?php include "includes/footer.php"; ?>