
<?php
// admin_logout.php

session_start();  // Start the session

// Unset all session variables (clear the session data)
session_unset();

// Destroy the session
session_destroy();

// Redirect to the admin login page
header("Location:..\admin_login.php");  // Use forward slashes for paths
exit();
?>
