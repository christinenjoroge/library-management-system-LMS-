<?php

include "db.php";
echo "Welcome to dashboard <br>";

session_start();

if(!isset($_SESSION['id'])){
	header("Location:login.php");
	exit();


}
else{
	echo "You are logged in as :<br> {$_SESSION['role']}";
}

?>



