<?php

$student_ID = $password = "";

$student_IDErr = $passwordErr = "";



if ($_SERVER["REQUEST_METHOD"] == "POST"){

    if(empty($_POST["student_ID"])){

      $student_IDErr = "Student ID is required!";
      
    }else{

        $student_ID = $_POST["student_ID"];

    }


   if(empty($_POST["password"])){

   $passwordErr = "password is required";

    } else{

        $password = $_POST["password"];

    }




    if($student_ID && $password) {
      include ("connections.php");

      $check_ID = mysqli_query($connections, "SELECT * FROM tbl_students WHERE student_ID='$student_ID'");

      $check_ID_row = mysqli_num_rows($check_ID);

      if($check_ID_row >0){

        while($row = mysqli_fetch_assoc($check_ID)) {

        $user_id = $row["ID"];


          $db_password = $row["password"];
          $db_account_type = $row["account_Type"];

            if($password == $db_password){
                session_start();
                $_SESSION["ID"] = $user_id;

                if($db_account_type == "1"){
                    echo "<script>window.location.href='admin';</script>";
                }else{
                    echo "<script>window.location.href='user';</script>";
                }
            }
        }

      }else{
            $student_IDErr = "Student ID is not registered!";
      }
     
}

}

?>

<style>
    .error{
        color:red;
    }
</style>

<form method = "POST" action = "<?php htmlspecialchars($_SERVER["PHP_SELF"]); ?>">


<input type= "text" name= "student_ID" value= "<?php echo $student_ID; ?>"> <br>
<span class= "error"><?php echo $student_IDErr; ?></span> <br>

<input type= "password" name= "password" value= "<?php echo $password; ?>"> <br>
<span class= "error"><?php echo $passwordErr; ?></span> <br>

<input type = "submit" value = "Login">

</form>