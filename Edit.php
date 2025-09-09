<?php

$user_id =$_REQUEST["ID"];
include ("connections.php");
$get_record = mysqli_query($connections,"SELECT * FROM tbl_students WHERE ID='$user_id'");

while($row_edit = mysqli_fetch_assoc($get_record)){
    $db_name = $row_edit['name'];
    $db_email = $row_edit['email']; 
    $db_student_ID = $row_edit['student_ID'];   
    $db_program = $row_edit['program'];
    $db_year = $row_edit['year'];  
    $db_section = $row_edit['section'];  
    $db_password = $row_edit['password'];

//echo $db_name . "<br>";
}

?>


<form method="POST" action="Update_Record.php">
<input type="hidden" name = "user_id" value="<?php echo $user_id; ?>">

<input type="text" name="new_name" value="<?php echo $db_name; ?>"> <br> 

<input type="text" name="new_email" value="<?php echo $db_email; ?>"> <br> 

<input type="text" name="new_student_ID" value="<?php echo $db_student_ID; ?>"> <br> 

<input type="text" name="new_program" value="<?php echo $db_program; ?>"> <br> 

<input type="text" name="new_year" value="<?php echo $db_year; ?>"> <br> 

<input type="text" name="new_section" value="<?php echo $db_section; ?>"> <br> 

<input type="text" name="new_password" value="<?php echo $db_password; ?>"> <br> 

<input type="submit" value="Update">

</form>