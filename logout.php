<?php

session_start();

$_SESSION['id']=$row['id'];

$_SESSION['role']=$row['role'];


header("Location:login.php");

exit();

Session_destroy();
?>


 