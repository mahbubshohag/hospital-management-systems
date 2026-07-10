<?php
/*
==========================================
File Name : my_appointment.php
Project   : Hospital Management System
Developer : Mahbub Shohag
Description : Patient My Appointment
==========================================
*/


session_start();


// Patient Login Check

if(!isset($_SESSION['patient_id'])){

    header("Location: login.php");
    exit();

}


// Database Connection

include "../includes/db.php";


$patient_id = $_SESSION['patient_id'];



// Fetch Patient Appointment


$query = "

SELECT

appointments.*,

doctors.full_name AS doctor_name,

departments.department_name


FROM appointments



INNER JOIN doctors

ON appointments.doctor_id = doctors.id



INNER JOIN departments

ON doctors.department_id = departments.id



WHERE appointments.patient_id='$patient_id'



ORDER BY appointments.id DESC


";



$result = mysqli_query($conn,$query);



include "includes/header.php";
include "includes/sidebar.php";
include "includes/topbar.php";


?>



<div class="main-content">



<div class="table-container">



<h2 class="table-title">

<i class="fa-solid fa-calendar-check"></i>

My Appointment

</h2>





<table class="appointment-table">



<thead>

<tr>

<th>
Doctor
</th>


<th>
Department
</th>


<th>
Problem
</th>


<th>
Date
</th>


<th>
Time
</th>


<th>
Status
</th>


<th>
Action
</th>


</tr>


</thead>





<tbody>


<?php


if(mysqli_num_rows($result)>0){


while($row=mysqli_fetch_assoc($result)){


?>

<tr>


<td>

<?php

echo htmlspecialchars($row['doctor_name']);

?>

</td>





<td>

<?php

echo htmlspecialchars($row['department_name']);

?>

</td>





<td>

<?php

echo htmlspecialchars($row['problem']);

?>

</td>





<td>

<?php

echo $row['appointment_date'];

?>

</td>





<td>

<?php

echo date("h:i A",strtotime($row['appointment_time']));

?>

</td>





<td>


<span class="status <?php echo strtolower($row['status']); ?>">


<?php

echo $row['status'];

?>


</span>



</td>







<td>


<?php


if($row['status']=="Pending"){


?>


<a href="cancel_appointment.php?id=<?php echo $row['id']; ?>"


class="cancel-btn"


onclick="return confirm('Are you sure you want to cancel this appointment?')">


Cancel


</a>



<?php


}

else{


echo "-";


}

?>

</td>

</tr>

<?php

}


}

else{


?>

<tr>

<td colspan="7">

No Appointment Found

</td>

</tr>


<?php


}


?>



</tbody>


</table>




</div>


</div>



<?php

include "includes/footer.php";

?>