<?php
session_start();
unset($_SESSION["ID"]); 
session_unset();
session_destroy();
echo"logging out . . . Please wait . . . ";
header("Refresh: 3; url=../index.php");

?>