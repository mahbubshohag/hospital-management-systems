<?php
/*
==========================================
File Name : doctors.php
Project   : Hospital Management System
Developer : Mahbub Shohag
Description : Doctors Page
==========================================
*/

session_start();

include "includes/db.php";

$search = "";

if(isset($_GET['search'])){

    $search = trim($_GET['search']);

    $query = "

    SELECT
    doctors.*,
    departments.department_name

    FROM doctors

    INNER JOIN departments
    ON doctors.department_id = departments.id

    WHERE
    doctors.full_name LIKE '%$search%'
    OR departments.department_name LIKE '%$search%'

    ORDER BY doctors.full_name ASC

    ";

}else{

    $query = "

    SELECT
    doctors.*,
    departments.department_name

    FROM doctors

    INNER JOIN departments
    ON doctors.department_id = departments.id

    ORDER BY doctors.full_name ASC

    ";

}

$result = mysqli_query($conn,$query);

?>
<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Our Doctors</title>

<link rel="stylesheet"
href="css/doctors.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<!-- ===========================
        Navbar
============================ -->

<nav class="navbar">

<div class="logo">

🏥 MediCare

</div>

<ul class="nav-links">

<li><a href="index.php#top">Home</a></li>

<li><a href="index.php#about">About</a></li>

<li><a href="index.php#departments">Departments</a></li>

<li><a href="index.php#doctors" class="active">Doctors</a></li>

<li><a href="index.php#services">Services</a></li>

<li><a href="index.php#contact">Contact</a></li>

</ul>

<div class="login-btn">
    <a href="login_selection.php">Login</a>
</div>

</nav>

<!-- ===========================
        Hero
============================ -->

<section class="hero">

<h1>

Meet Our Experienced Doctors

</h1>

<p>

Our highly qualified doctors are always ready to provide
the best healthcare services for you and your family.

</p>

</section>

<!-- ===========================
        Search
============================ -->

<section class="search-section">

<form method="GET">

<input
type="text"
name="search"
placeholder="Search Doctor or Department..."
value="<?php echo htmlspecialchars($search); ?>">

<button type="submit">

<i class="fa-solid fa-magnifying-glass"></i>

Search

</button>

</form>

</section>

<!-- ===========================
        Doctors
============================ -->

<section class="doctor-section">

<div class="doctor-container">

<?php

if(mysqli_num_rows($result)>0){

while($doctor=mysqli_fetch_assoc($result)){

?>

<div class="doctor-card">

<div class="doctor-icon">

<i class="fa-solid fa-user-doctor"></i>

</div>

<h2>

<?php echo htmlspecialchars($doctor['full_name']); ?>

</h2>

<div class="doctor-info">

<p>

<strong>
Department :
</strong>

<?php echo htmlspecialchars($doctor['department_name']); ?>

</p>

<p>

<strong>
Qualification :
</strong>

<?php echo htmlspecialchars($doctor['qualification']); ?>

</p>

<p>

<strong>
Experience :
</strong>

<?php echo htmlspecialchars($doctor['experience']); ?>

 Years

</p>

<p>

<strong>
Email :
</strong>

<?php echo htmlspecialchars($doctor['email']); ?>

</p>

<p>

<strong>
Phone :
</strong>

<?php echo htmlspecialchars($doctor['phone']); ?>

</p>

</div>

<?php

if(isset($_SESSION['patient_id'])){

?>

<a
href="patient/book_appointment.php?doctor_id=<?php echo $doctor['id']; ?>"
class="book-btn">

<i class="fa-solid fa-calendar-check"></i>

Book Appointment

</a>

<?php

}else{

?>

<a
href="patient/login.php"
class="book-btn">

<i class="fa-solid fa-right-to-bracket"></i>

Book Appointment

</a>

<?php

}

?>

</div>

<?php

}

}else{

?>

<div class="no-doctor">

<i class="fa-solid fa-circle-info"></i>

<h2>

No Doctor Found

</h2>

<p>

Sorry! No doctors match your search.

</p>

</div>

<?php

}

?>

</div>

</section>

<!-- ===========================
        Footer
=========================== -->

<footer>

<p>

© <?php echo date("Y"); ?>

Hospital Management System.

All Rights Reserved.

</p>

</footer>

</body>

</html>