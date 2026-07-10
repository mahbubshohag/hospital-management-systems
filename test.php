<?php

// Include Database Connection
include 'includes/db.php';

// Check Connection
if($conn){

    echo "<h2 style='color:green;'>Database Connected Successfully ✅</h2>";

}
else{

    echo "Connection Failed";

}

?>