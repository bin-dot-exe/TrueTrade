<?php

session_start();
require_once '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

//GET POST database
$email = trim($_POST["email"] ?? "");
$password = trim($_POST["password"] ?? "");


//FIELD VALIDATION
if (empty($email) || empty($password)){
	die ("Please enter your email and password");
}


//search db for existing user_error

$sql = "SELECT userID, firstName, lastName,email,password,accountStatus
FROM users WHERE email = :email LIMIT 1";

$stmt = $pdo->prepare($sql);

$stmt->execute(["email" =>$email]);

$user = $stmt->fetch();


//check user details

if(!$user || !password_verify($password, $user["password"])){
	die("Invalid email or password.");
}

//check account status
if ($user["accountStatus"] !== "active") {
    die("Your account is not active. Please contact support.");
}

session_regenerate_id(true);


//store user details in session

$_SESSION["userID"] = $user["userID"];
$_SESSION["firstName"] = $user["firstName"];
$_SESSION["lastName"] = $user["lastName"];
$_SESSION["email"] = $user["email"];

//REDIRECT TO Dashboard
header("Location: ../dashboard/index.php");
exit;


?>