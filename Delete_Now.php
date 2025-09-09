<?php
include("connections.php");
$user_id= $_POST["user_id"];

    $db_name = $row_delete['name'];
    $db_email = $row_delete['email']; 
    $db_student_ID = $row_delete['student_ID'];   
    $db_program = $row_delete['program'];
    $db_year = $row_delete['year'];  
    $db_section = $row_delete['section'];  
    $db_password = $row_delete['password'];

mysqli_query($connections, "DELETE FROM tbl_students WHERE ID='$user_id'");
echo"<script language ='javascript'>alert('record has been Deleted');</script>";
    echo "<script>window.location.href='index.php';</script>";

?>