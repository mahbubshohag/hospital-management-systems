<?php
/*
==========================================
File Name : edit_doctor.php
Project   : Hospital Management System
Developer : Mahbub Shohag
Description : Edit Doctor
==========================================
*/

session_start();

include "../includes/db.php";

// Check Admin Login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Doctor ID
$id = $_GET['id'];

// Doctor Data
$query = "SELECT * FROM doctors WHERE id='$id'";
$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result)==0){
    die("Doctor not found!");
}

$doctor=mysqli_fetch_assoc($result);

// Update Doctor
if(isset($_POST['update_doctor'])){

    $full_name=trim($_POST['full_name']);
    $email=trim($_POST['email']);
    $phone=trim($_POST['phone']);
    $department_id=$_POST['department_id'];
    $qualification=trim($_POST['qualification']);
    $experience=$_POST['experience'];

    $update="UPDATE doctors SET
            full_name='$full_name',
            email='$email',
            phone='$phone',
            department_id='$department_id',
            qualification='$qualification',
            experience='$experience'
            WHERE id='$id'";

    if(mysqli_query($conn,$update)){

        header("Location: doctor_list.php");
        exit();

    }else{

        $message="Update Failed!";

    }

}

include "includes/header.php";
include "includes/sidebar.php";
include "includes/topbar.php";
?>

<div class="main-content">

    <div class="dashboard-title">

        <h2>
            <i class="fa-solid fa-user-pen"></i>
            Edit Doctor
        </h2>

        <p>Update doctor information.</p>

    </div>

    <div class="form-container">

        <h3 class="form-title">Doctor Information</h3>

        <?php
        if(isset($message)){
            echo "<div class='success-message'>$message</div>";
        }
        ?>

        <form method="POST">

            <div class="form-grid">

                <div class="form-group">

                    <label>Full Name</label>

                    <input
                    type="text"
                    name="full_name"
                    value="<?php echo htmlspecialchars($doctor['full_name']); ?>"
                    required>

                </div>

                <div class="form-group">

                    <label>Email</label>

                    <input
                    type="email"
                    name="email"
                    value="<?php echo htmlspecialchars($doctor['email']); ?>"
                    required>

                </div>

                <div class="form-group">

                    <label>Phone</label>

                    <input
                    type="text"
                    name="phone"
                    value="<?php echo htmlspecialchars($doctor['phone']); ?>"
                    required>

                </div>

                <div class="form-group">

                    <label>Department</label>

                    <select
                    name="department_id"
                    required>

                        <?php

                        $departments=mysqli_query($conn,"SELECT * FROM departments");

                        while($row=mysqli_fetch_assoc($departments)){

                        ?>

                        <option
                        value="<?php echo $row['id']; ?>"
                        <?php if($doctor['department_id']==$row['id']) echo "selected"; ?>>

                        <?php echo htmlspecialchars($row['department_name']); ?>

                        </option>

                        <?php } ?>

                    </select>

                </div>

                <div class="form-group">

                    <label>Qualification</label>

                    <input
                    type="text"
                    name="qualification"
                    value="<?php echo htmlspecialchars($doctor['qualification']); ?>"
                    required>

                </div>

                <div class="form-group">

                    <label>Experience (Years)</label>

                    <input
                    type="number"
                    name="experience"
                    value="<?php echo $doctor['experience']; ?>"
                    required>

                </div>

            </div>

            <button
            type="submit"
            name="update_doctor"
            class="submit-btn">

                <i class="fa-solid fa-floppy-disk"></i>
                Update Doctor

            </button>

        </form>

    </div>

</div>

<?php include "includes/footer.php"; ?>