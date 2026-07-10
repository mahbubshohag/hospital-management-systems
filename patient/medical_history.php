<?php
/*
==========================================
File Name : medical_history.php
Project   : Hospital Management System
Developer : Mahbub Shohag
Description : Patient Medical History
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

// Fetch Medical History (Completed Appointments)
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
AND appointments.status='Completed'
ORDER BY appointments.appointment_date DESC
";

$result = mysqli_query($conn,$query);

include "includes/header.php";
include "includes/sidebar.php";
include "includes/topbar.php";
?>

<div class="main-content">

<div class="table-container">

<h2 class="table-title">
<i class="fa-solid fa-file-medical"></i>
Medical History
</h2>

<table class="appointment-table">

<thead>
<tr>
<th>Doctor</th>
<th>Department</th>
<th>Problem</th>
<th>Visit Date</th>
<th>Time</th>
<th>Status</th>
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
<span class="status completed">
<?php
echo $row['status'];
?>
</span>
</td>

</tr>

<?php
}

}

else{
?>

<tr>
<td colspan="6" style="text-align:center; padding: 30px;">
<i class="fa-solid fa-inbox" style="font-size: 40px; color: #ccc; margin-bottom: 15px;"></i>
<p style="color: #999; font-size: 16px;">No Medical History Found</p>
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
