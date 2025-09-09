<?php

 include 'connections.php'; //include connections.php file to connect to the database

$name = $email = $student_ID = $program = $year =$section = $password = $cpassword ="";
$nameErr = $emailErr = $student_IDErr = $programErr = $yearErr = $sectionErr = $passwordErr = $cpasswordErr = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    if(empty($_POST["name"])){
        $nameErr = "Name is required";
    } else{
        $name = $_POST["name"];
    }
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

    if(empty($_POST["email"])){
        $emailErr = "Email is required";
    } else{
        $email = $_POST["email"];
    }
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

    if(empty($_POST["student_ID"])){
        $student_IDErr = "Student ID is required";
    } else{
        $student_ID = $_POST["student_ID"];
    }
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

    if(empty($_POST["program"])){
        $programErr = "Program is required";
    } else{
        $program = $_POST["program"];
    }
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

    if(empty($_POST["year"])){
        $yearErr = "Year is required";
    } else{
        $year = $_POST["year"];
    }
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

    if(empty($_POST["section"])){
        $sectionErr = "Section is required";
    } else{
        $section = $_POST["section"];
    }
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

    if(empty($_POST["password"])){
        $passwordErr = "Section is required";
    } else{
        $password = $_POST["password"];
    }
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

    if(empty($_POST["cpassword"])){
        $cpasswordErr = "Section is required";
    } else{
        $cpassword = $_POST["cpassword"];
    }
}


   if($name && $email && $student_ID && $program && $year && $section && $password && $cpassword  ){

    $check_ID = mysqli_query ($connections, "SELECT * FROM tbl_students WHERE student_ID = '$student_ID'");
    $check_ID_row = mysqli_num_rows($check_ID);


    if($check_ID_row > 0){
        $student_IDErr = "Student ID already exist!";
    }else{
      $query = mysqli_query($connections, "INSERT INTO tbl_studentS (name,email,student_ID,program,year,section,password,account_type) VALUES('$name', '$email', '$student_ID', '$program', '$year', '$section', '$cpassword','2' )");
    
        echo"<script language ='javascript'>alert('New Record has been inserted');</script>";
        echo "<script>window.location.href='index.php';</script>";

    }
   }

?>


<style>
    .error{
        color: red;
        font-size: 12px;
    }

</style>


<br>
<?php include ("nav.php"); ?>
<br>
<br>


<form method="post" action="<?php htmlspecialchars("PHP_SELF");?>">
     name: <input type="text" name="name" value="<?php echo $name; ?>"> <br>
     <span class = "error"> <?php echo $nameErr ?></span><br>

     email: <input type="text" name="email" value="<?php echo $email; ?>"> <br>
    <span class = "error"> <?php echo $emailErr ?></span><br>

     student ID: <input type="text" name="student_ID" value="<?php echo $student_ID; ?>"> <br>
    <span class = "error"> <?php echo $student_IDErr ?></span><br>


     program: <input type="text" name="program" value="<?php echo $program; ?>"> <br>
    <span class = "error"> <?php echo $programErr ?></span><br>

     year: <input type="text" name="year" value="<?php echo $year; ?>"> <br>
    <span class = "error"> <?php echo $yearErr ?></span><br>

     section: <input type="text" name="section" value="<?php echo $section; ?>"> <br>
    <span class = "error"> <?php echo $sectionErr ?></span><br>

     password: <input type="password" name="password" value="<?php echo $password; ?>"> <br>
     <span class = "error"> <?php echo $passwordErr ?></span><br>

    confirm password: <input type="password" name="cpassword" value="<?php echo $cpassword; ?>"> <br>
    <span class = "error"> <?php echo $cpasswordErr ?></span><br>

     <input type="submit" value="Submit">

</form>

<hr>

<?php

$view_query = mysqli_query($connections, "SELECT * FROM tbl_students");

echo"<table border = '1' width = '100%'>"; 
echo "<tr>
      <td>Name</td>
      <td>Email</td>
      <td>Student ID</td>
      <td>Program </td>
      <td>Year</td>
      <td>Section</td>

      <td>Options</td>
   </tr>";

while($row = mysqli_fetch_assoc($view_query)){

    $user_id = $row['ID'];
    $db_name = $row['name'];
    $db_email = $row['email']; 
    $db_student_ID = $row['student_ID'];   
    $db_program = $row['program'];
    $db_year = $row['year'];  
    $db_section = $row['section'];  

    echo "<tr>
          <td>$db_name</td>
          <td>$db_email</td>
          <td>$db_student_ID</td>
          <td>$db_program</td>
          <td>$db_year</td>
          <td>$db_section</td>

               <td>
          <a href = 'Edit.php?ID=$user_id'>Update</a>
          &nbsp;
          <a href = 'Confirm_Delete.php?ID=$user_id'>Delete</a>
          </td>

       </tr>";

}
?>