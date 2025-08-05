<?php
// PDO connection should be created before you use it.

try{
	// Establish the database connection.

	$PDO=new PDO("pgsql: host=localhost;  dbname=library",  "postgres", "Password");

	



	// set the pdo error mode to exception 

	$PDO->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

		

 // echo "connected to the database successfully!";

} catch(PDOException $e){
	 // echo "connection failed".$e->getMessage();
}

?>

  