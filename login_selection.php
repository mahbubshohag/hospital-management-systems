<?php
/*
==========================================
File Name : login_selection.php
Project   : Hospital Management System
Developer : Mahbub Shohag
Description : Login Selection Page
==========================================
*/
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Select Login | Hospital Management System</title>

<link rel="stylesheet" href="css/login_selection.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="selection-container">

    <div class="selection-box">

        <div class="selection-header">

            <i class="fa-solid fa-hospital selection-icon"></i>

            <h1>Hospital Management System</h1>

            <p>Select Your Login Portal</p>

        </div>


        <div class="login-cards">


            <!-- Patient -->

            <a href="patient/login.php" class="login-card patient">

                <i class="fa-solid fa-user-injured"></i>

                <h2>Patient Login</h2>

                <p>Book appointments and manage your health records.</p>

            </a>



            <!-- Doctor -->

            <a href="doctor/login.php" class="login-card doctor">

                <i class="fa-solid fa-user-doctor"></i>

                <h2>Doctor Login</h2>

                <p>View appointments and manage patient information.</p>

            </a>



            <!-- Admin -->

            <a href="admin/login.php" class="login-card admin">

                <i class="fa-solid fa-user-shield"></i>

                <h2>Admin Login</h2>

                <p>Manage doctors, patients, departments and reports.</p>

            </a>


        </div>



        <div class="back-home">

            <a href="index.php">

                <i class="fa-solid fa-arrow-left"></i>

                Back to Home

            </a>

        </div>


    </div>

</div>

</body>

</html>