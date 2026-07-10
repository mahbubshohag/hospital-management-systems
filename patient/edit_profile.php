<?php
/*
==========================================
File Name : edit_profile.php
Project   : Hospital Management System
Developer : Mahbub Shohag
Description : Patient Profile Update
==========================================
*/


session_start();


if(!isset($_SESSION['patient_id'])){

    header("Location: login.php");
    exit();

}


include "../includes/db.php";


$patient_id = $_SESSION['patient_id'];

$message = "";



// Update Profile

if(isset($_POST['update'])){


    $full_name = $_POST['full_name'];

    $phone = $_POST['phone'];

    $age = $_POST['age'];

    $address = $_POST['address'];



    $stmt = $conn->prepare("

    UPDATE patients

    SET

    full_name=?,

    phone=?,

    age=?,

    address=?

    WHERE id=?

    ");



    $stmt->bind_param(

    "ssisi",

    $full_name,

    $phone,

    $age,

    $address,

    $patient_id

    );




    if($stmt->execute()){

        $message="Profile Updated Successfully!";

    }
    else{

        $message="Profile Update Failed!";

    }


}



// Fetch Patient Data

$result = mysqli_query($conn,

"SELECT * FROM patients WHERE id='$patient_id'"

);


$patient=mysqli_fetch_assoc($result);



include "includes/header.php";
include "includes/sidebar.php";
include "includes/topbar.php";

?>


<div class="main-content">


<div class="edit-profile-container">


<h2>
<i class="fa-solid fa-user-pen"></i>
Edit Profile
</h2>



<?php

if($message!=""){

?>

<div class="success-message">

<?php echo $message; ?>

</div>

<?php

}

?>




<form method="POST">


<div class="edit-grid">



<div class="form-group">

<label>
Full Name
</label>

<input 
type="text"
name="full_name"
value="<?php echo htmlspecialchars($patient['full_name']); ?>"
required>

</div>





<div class="form-group">

<label>
Email
</label>

<input 
type="email"
value="<?php echo htmlspecialchars($patient['email']); ?>"
readonly>

</div>






<div class="form-group">

<label>
Phone
</label>

<input 
type="text"
name="phone"
value="<?php echo htmlspecialchars($patient['phone']); ?>"
required>

</div>






<div class="form-group">

<label>
Age
</label>

<input 
type="number"
name="age"
value="<?php echo htmlspecialchars($patient['age']); ?>"
required>

</div>



</div>






<div class="form-group">

<label>
Address
</label>


<textarea name="address" required><?php echo htmlspecialchars($patient['address']); ?></textarea>


</div>







<button 
type="submit"
name="update"
class="update-btn">

Update Profile

</button>


<a href="profile.php" class="cancel-btn">

Cancel

</a>



</form>



</div>


</div>



<?php

include "includes/footer.php";

?>