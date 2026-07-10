<div class="topbar">


<div class="topbar-title">

<i class="fa-solid fa-hospital"></i>

Hospital Management System

</div>



<div class="topbar-user">

<i class="fa-solid fa-user-circle"></i>


<?php

if(isset($_SESSION['admin_name'])){

echo $_SESSION['admin_name'];

}

?>


<a href="logout.php">

<i class="fa-solid fa-right-from-bracket"></i>

Logout

</a>


</div>


</div>