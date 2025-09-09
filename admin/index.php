<?php

session_start();

if(isset($_SESSION["ID"])) {
   $user_id = $_SESSION["ID"];
   include("../connections.php");

    $get_record = mysqli_query ($connections, "SELECT * FROM tbl_students WHERE ID ='$user_id'");
    while($row_edit = mysqli_fetch_assoc($get_record)) {
        $db_name = $row_edit["name"];
        $db_email = $row_edit["email"];
        $db_student_ID = $row_edit["student_ID"];
    }

    echo "Welcome $db_name !<a href='logout.php'>Logout</a>";

}else{
  echo"You must login first! <a href='../login.php'>Login now!</a>";
  
}


?>
