<?php
include("connections.php");
$user_id= $_POST["user_id"];

$new_name = $_POST["new_name"]; 
$new_email = $_POST["new_email"];
$new_student_ID = $_POST["new_student_ID"];  
$new_program = $_POST["new_program"];  
$new_year = $_POST["new_year"];  
$new_section = $_POST["new_section"];
$new_password = $_POST["new_password"];

mysqli_query($connections, "UPDATE tbl_students SET name='$new_name', email='$new_email', student_ID='$new_student_ID',  program ='$new_program', year='$new_year', section='$new_section', password='$new_password' WHERE ID='$user_id'");
echo"<script language ='javascript'>alert('record has been updated');</script>";
    echo "<script>window.location.href='index.php';</script>";

?>