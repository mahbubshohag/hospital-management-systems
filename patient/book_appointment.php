<?php
/*
==========================================
File Name : book_appointment.php
Project   : Hospital Management System
Developer : Mahbub Shohag
Description : Patient Appointment Booking
==========================================
*/


session_start();


// Database Connection
include "../includes/db.php";


// Patient Login Check

if(!isset($_SESSION['patient_id'])){

    header("Location: login.php");
    exit();

}


$patient_id = $_SESSION['patient_id'];

$message = "";



// ===============================
// Appointment Booking
// ===============================


if(isset($_POST['book'])){


    $doctor_id = $_POST['doctor_id'];

    $appointment_date = $_POST['appointment_date'];

    $appointment_time = $_POST['appointment_time'];

    $problem = $_POST['problem'];



    // Prepared Statement

    $stmt = mysqli_prepare($conn,

    "INSERT INTO appointments
    (
        patient_id,
        doctor_id,
        appointment_date,
        appointment_time,
        problem,
        status
    )

    VALUES
    (?,?,?,?,?,'Pending')"

    );


    mysqli_stmt_bind_param(

        $stmt,

        "iisss",

        $patient_id,

        $doctor_id,

        $appointment_date,

        $appointment_time,

        $problem

    );



    if(mysqli_stmt_execute($stmt)){


        $message = "Appointment Booked Successfully!";


    }

    else{


        $message = "Something Went Wrong!";


    }



    mysqli_stmt_close($stmt);



}




// ===============================
// Fetch Doctors
// ===============================


$doctor_query = mysqli_query($conn,

"SELECT id, full_name FROM doctors"

);



// Include Layout

include "includes/header.php";

include "includes/sidebar.php";

include "includes/topbar.php";


?>



<div class="main-content">


<div class="dashboard-title">


<h2>

<i class="fa-solid fa-calendar-plus"></i>

Book Appointment

</h2>


<p>
Schedule your appointment with doctor
</p>


</div>





<div class="table-container">



<?php

if($message!=""){

echo "

<p style='color:green;font-weight:bold;margin-bottom:20px;'>

$message

</p>";

}

?>





<form method="POST">





<label>

Select Doctor

</label>



<select name="doctor_id" required>


<option value="">

Choose Doctor

</option>



<?php while($doctor=mysqli_fetch_assoc($doctor_query)){ ?>


<option value="<?php echo $doctor['id']; ?>">


<?php echo $doctor['full_name']; ?>


</option>


<?php } ?>



</select>





<br><br>



<label>

Appointment Date

</label>



<input

type="date"

name="appointment_date"

required>



<br><br>





<label>

Appointment Time

</label>



<input

type="time"

name="appointment_time"

required>



<br><br>





<label>

Problem Description

</label>



<textarea

name="problem"

rows="5"

placeholder="Describe your problem"

required></textarea>




<br><br>



<button

type="submit"

name="book">


Book Appointment


</button>



</form>



<br>



<a href="dashboard.php">

← Back to Dashboard

</a>



</div>



</div>



<?php

include "includes/footer.php";

?>