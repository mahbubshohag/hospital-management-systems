<?php
/*
==========================================
File Name : register.php
Project   : Hospital Management System
Developer : Mahbub Shohag
Description : Patient Registration Page
==========================================
*/


// Database Connection
include "../includes/db.php";


// Message Variable
$message = "";


// Check Form Submit
if(isset($_POST['register'])){

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $address = trim($_POST['address']);
    $password = $_POST['password'];


    // Check Email Already Exists

    $check_email = "SELECT * FROM patients WHERE email='$email'";
    $result = mysqli_query($conn,$check_email);


    if(mysqli_num_rows($result)>0){

        $message = "Email already registered!";

    }

    else{

        // Password Hashing

        $hashed_password = password_hash($password,PASSWORD_DEFAULT);


        // Insert Query

        $query = "

        INSERT INTO patients
        (
        full_name,
        email,
        phone,
        gender,
        age,
        address,
        password
        )

        VALUES
        (
        '$full_name',
        '$email',
        '$phone',
        '$gender',
        '$age',
        '$address',
        '$hashed_password'
        )

        ";


        $insert = mysqli_query($conn,$query);


        if($insert){

            $message = "Registration Successful!";

        }

        else{

            $message = "Registration Failed!";

        }

    }

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Patient Registration</title>

<link rel="stylesheet" href="../css/patient.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>


<div class="register-page">


<div class="register-card">


<div class="register-header">

<i class="fa-solid fa-hospital-user register-icon"></i>

<h2>Patient Registration</h2>

<p>Create your patient account</p>

</div>


<?php

if($message!=""){

?>

<div class="register-message">

<?php echo $message; ?>

</div>

<?php

}

?>


<form method="POST">


<div class="input-group">

<label>

<i class="fa-solid fa-user"></i>

Full Name

</label>

<input
type="text"
name="full_name"
placeholder="Enter Full Name"
required>

</div>




<div class="input-group">

<label>

<i class="fa-solid fa-envelope"></i>

Email Address

</label>

<input
type="email"
name="email"
placeholder="Enter Email"
required>

</div>




<div class="input-group">

<label>

<i class="fa-solid fa-phone"></i>

Phone Number

</label>

<input
type="text"
name="phone"
placeholder="Enter Phone Number"
required>

</div>





<div class="row">


<div class="input-group">

<label>

<i class="fa-solid fa-venus-mars"></i>

Gender

</label>

<select name="gender" required>

<option value="">Select Gender</option>

<option value="Male">Male</option>

<option value="Female">Female</option>

<option value="Other">Other</option>

</select>

</div>




<div class="input-group">

<label>

<i class="fa-solid fa-cake-candles"></i>

Age

</label>

<input
type="number"
name="age"
placeholder="Age"
required>

</div>


</div>





<div class="input-group">

<label>

<i class="fa-solid fa-location-dot"></i>

Address

</label>

<textarea
name="address"
placeholder="Enter Address"
required></textarea>

</div>





<div class="input-group">

<label>

<i class="fa-solid fa-lock"></i>

Password

</label>

<input
type="password"
name="password"
placeholder="Enter Password"
required>

</div>





<button
type="submit"
name="register"
class="register-btn">

<i class="fa-solid fa-user-plus"></i>

Register

</button>



<div class="login-link">

Already have an account?

<a href="login.php">

Login Here

</a>

</div>


</form>


</div>


</div>


</body>

</html>