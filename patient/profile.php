<?php
/*
==========================================
File Name : profile.php
Project   : Hospital Management System
Developer : Mahbub Shohag
Description : Patient Profile View
==========================================
*/


session_start();


// Check Patient Login

if(!isset($_SESSION['patient_id'])){

    header("Location: login.php");
    exit();

}


// Database Connection

include "../includes/db.php";


// Patient ID

$patient_id = $_SESSION['patient_id'];



// Fetch Patient Information

$query = "

SELECT *

FROM patients

WHERE id='$patient_id'

";


$result = mysqli_query($conn,$query);


$patient = mysqli_fetch_assoc($result);



include "includes/header.php";
include "includes/sidebar.php";
include "includes/topbar.php";


?>


<div class="main-content">


<div class="profile-page">



<!-- Profile Header -->

<div class="profile-header">


<div class="profile-image">

<i class="fa-solid fa-user"></i>

</div>


<div>

<h2>

<?php echo htmlspecialchars($patient['full_name']); ?>

</h2>


<p>

Patient ID : 

<?php echo $patient['id']; ?>

</p>


<span class="active-status">

Active Patient

</span>


</div>


</div>






<!-- Personal Information -->


<div class="profile-card">


<h3>

<i class="fa-solid fa-user"></i>

Personal Information

</h3>



<div class="profile-grid">



<div>

<label>
Full Name
</label>

<p>
<?php echo htmlspecialchars($patient['full_name']); ?>
</p>

</div>




<div>

<label>
Email
</label>

<p>
<?php echo htmlspecialchars($patient['email']); ?>
</p>

</div>




<div>

<label>
Phone
</label>

<p>
<?php echo htmlspecialchars($patient['phone']); ?>
</p>

</div>




<div>

<label>
Age
</label>

<p>
<?php echo htmlspecialchars($patient['age']); ?>
</p>

</div>




<div>

<label>
Gender
</label>

<p>

<?php 

echo isset($patient['gender']) ? 
htmlspecialchars($patient['gender']) : 
"N/A";

?>

</p>

</div>




<div>

<label>
Address
</label>

<p>

<?php echo htmlspecialchars($patient['address']); ?>

</p>

</div>



</div>


</div>









<!-- Medical Information -->


<div class="profile-card">


<h3>

<i class="fa-solid fa-heart-pulse"></i>

Medical Information

</h3>



<div class="profile-grid">



<div>

<label>
Blood Group
</label>

<p>

<?php

echo isset($patient['blood_group']) ?
htmlspecialchars($patient['blood_group'])
:
"N/A";

?>

</p>

</div>




<div>

<label>
Medical History
</label>

<p>

<?php

echo isset($patient['medical_history']) ?
htmlspecialchars($patient['medical_history'])
:
"N/A";

?>

</p>

</div>




<div>

<label>
Allergy
</label>

<p>

<?php

echo isset($patient['allergy']) ?
htmlspecialchars($patient['allergy'])
:
"N/A";

?>

</p>

</div>



</div>


</div>







<div class="profile-action">


<a href="edit_profile.php" class="edit-btn">

<i class="fa-solid fa-pen"></i>

Edit Profile

</a>



<a href="dashboard.php" class="back-btn">

← Back Dashboard

</a>


</div>




</div>


</div>



<?php

include "includes/footer.php";

?>