
<?php

session_start();

// Remove all session variables
$_SESSION = [];

// Destroy the active session
session_destroy();

// Redirect user to login
header("Location: login.php");
exit;

?>
