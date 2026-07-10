<?php
/*
==========================================
File Name : add_doctor.php
Project   : Hospital Management System
Developer : Mahbub Shohag
Description : Add Doctor
==========================================
*/

session_start();

include "../includes/db.php";

// Admin Login Check
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

// Add Doctor
if(isset($_POST['add_doctor'])){

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $department_id = $_POST['department_id'];
    $qualification = trim($_POST['qualification']);
    $experience = $_POST['experience'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if($password != $confirm_password){

        $message = "Password does not match!";

    }else{

        $check = mysqli_query($conn,"SELECT * FROM doctors WHERE email='$email'");

        if(mysqli_num_rows($check)>0){

            $message = "Email already exists!";

        }else{

            $hashed_password = password_hash($password,PASSWORD_DEFAULT);

            $insert = mysqli_query($conn,"INSERT INTO doctors
            (department_id,full_name,email,phone,qualification,experience,password)
            VALUES
            ('$department_id','$full_name','$email','$phone','$qualification','$experience','$hashed_password')");

            if($insert){

                $message = "Doctor Added Successfully.";

            }else{

                $message = "Something went wrong.";

            }

        }

    }

}

include "includes/header.php";
include "includes/sidebar.php";
include "includes/topbar.php";
?>

<div class="main-content">

    <div class="dashboard-title">

        <h2>
            <i class="fa-solid fa-user-doctor"></i>
            Add Doctor
        </h2>

        <p>Add a new doctor to the Hospital Management System.</p>

    </div>

    <div class="form-container">

        <h3 class="form-title">Doctor Information</h3>

        <?php

        if($message!=""){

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
                    required>

                </div>

                <div class="form-group">

                    <label>Email</label>

                    <input
                    type="email"
                    name="email"
                    required>

                </div>

                <div class="form-group">

                    <label>Phone</label>

                    <input
                    type="text"
                    name="phone"
                    required>

                </div>

                <div class="form-group">

                    <label>Department</label>

                    <select
                    name="department_id"
                    required>

                        <option value="">Select Department</option>

                        <?php

                        $department = mysqli_query($conn,"SELECT * FROM departments");

                        while($row=mysqli_fetch_assoc($department)){

                        ?>

                        <option value="<?php echo $row['id']; ?>">

                            <?php echo $row['department_name']; ?>

                        </option>

                        <?php } ?>

                    </select>

                </div>

                <div class="form-group">

                    <label>Qualification</label>

                    <input
                    type="text"
                    name="qualification"
                    required>

                </div>

                <div class="form-group">

                    <label>Experience (Years)</label>

                    <input
                    type="number"
                    name="experience"
                    required>

                </div>

                <div class="form-group">

                    <label>Password</label>

                    <input
                    type="password"
                    name="password"
                    required>

                </div>

                <div class="form-group">

                    <label>Confirm Password</label>

                    <input
                    type="password"
                    name="confirm_password"
                    required>

                </div>

            </div>

            <button
            type="submit"
            name="add_doctor"
            class="submit-btn">

                <i class="fa-solid fa-plus"></i>
                Add Doctor

            </button>

        </form>

    </div>

</div>

<?php include "includes/footer.php"; ?>