<?php
/*
==========================================
File Name : login.php
Project   : Hospital Management System
Developer : Mahbub Shohag
Description : Admin Login
==========================================
*/

session_start();

include "../includes/db.php";

$message = "";

// Check Login Form Submission
if(isset($_POST['login'])){

    // Get Form Data
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Prepared Statement
    $stmt = mysqli_prepare($conn, "SELECT id, full_name, email, password FROM admin WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result) == 1){

        $admin = mysqli_fetch_assoc($result);

        // Verify Password
        if(password_verify($password, $admin['password'])){

            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['full_name'];

            header("Location: dashboard.php");
            exit();

        }else{

            $message = "Invalid Password!";

        }

    }else{

        $message = "Email Not Found!";

    }

    mysqli_stmt_close($stmt);

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login</title>

    <!-- <link rel="stylesheet" href="../css/style.css"> -->

    <link rel="stylesheet" href="../css/login.css">

    <link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body class="admin-login">

<div class="login-container">

    <div class="login-box">

        <div class="login-logo">🏥</div>

        <h1>Hospital Management System</h1>

        <p>Admin Login</p>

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