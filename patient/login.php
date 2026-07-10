<?php
/*
==========================================
File Name : login.php
Project   : Hospital Management System
Developer : Mahbub Shohag
Description : Patient Login
==========================================
*/

session_start();

include "../includes/db.php";

$message = "";

if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = mysqli_prepare($conn, "SELECT id, full_name, email, password FROM patients WHERE email=?");

    mysqli_stmt_bind_param($stmt,"s",$email);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result)==1){

        $patient = mysqli_fetch_assoc($result);

        if(password_verify($password,$patient['password'])){

            $_SESSION['patient_id'] = $patient['id'];
            $_SESSION['patient_name'] = $patient['full_name'];

            header("Location: dashboard.php");
            exit();

        }else{

            $message="Invalid Password!";

        }

    }else{

        $message="Email Not Found!";

    }

    mysqli_stmt_close($stmt);

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Patient Login</title>

<link rel="stylesheet" href="../css/patient.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body class="login-page">

<div class="login-container">

<div class="login-box">

<div class="login-logo">👨‍⚕️</div>

<h1>Hospital Management System</h1>

<p>Patient Login</p>

<?php

if($message!=""){

echo "<p class='error'>$message</p>";

}

?>

<form method="POST">

<label>Email</label>

<input
type="email"
name="email"
required>

<label>Password</label>

<div class="password-box">

<input
type="password"
name="password"
id="password"
required>

<i
class="fa-solid fa-eye"
onclick="togglePassword()"></i>

</div>

<button
type="submit"
name="login">

Login

</button>

</form>
<br>
<div class="register-link">

Don't have an account?

<a href="register.php"> <br>

Register Here

</a>

</div>

</div>

</div>

<script>

function togglePassword(){

let password=document.getElementById("password");

if(password.type==="password"){

password.type="text";

}else{

password.type="password";

}

}

</script>

</body>

</html>