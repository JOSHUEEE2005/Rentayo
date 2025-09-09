<?php

$user_id =$_REQUEST["ID"];
include ("connections.php");
$Remove_record = mysqli_query($connections,"SELECT * FROM tbl_students WHERE ID='$user_id'");

while($row_delete = mysqli_fetch_assoc($Remove_record)){
    $db_name = $row_delete['name'];
    $db_email = $row_delete['email']; 
    $db_student_ID = $row_delete['student_ID'];   
    $db_program = $row_delete['program'];
    $db_year = $row_delete['year'];  
    $db_section = $row_delete['section'];  
    $db_password = $row_delete['password'];

//echo $db_name . "<br>";
}
echo"<h1>Are you sure you want to delete this record?</h1>";
?>

<form method="POST" action="Delete_Now.php">
<input type="hidden" name = "user_id" value="<?php echo $user_id; ?>">
<Br>
<Br>

<input type="submit" value="Yes, Delete"> &nbsp;
<a href="index.php">No, Cancel</a>

</form>