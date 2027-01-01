<?php

session_start();
require_once '../config/database.php';

//only take POST methods
if ($_SERVER["REQUEST_METHOD"] !== "POST"){
	header("Location: register.php");
	exit;
}

//implement Cross Site Request Forgery
if (
    !isset($_POST["csrfToken"], $_SESSION["csrfToken"]) ||
    !hash_equals($_SESSION["csrfToken"], $_POST["csrfToken"])
) {
    exit("Invalid security token. Please refresh the page.");
}

///READ DATA FROM FORM
$firstName = trim($_POST["firstName"] ?? "");
$lastName = trim($_POST["lastName"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$password = $_POST["password"] ?? "";
$confirmPassword = $_POST["confirmPassword"] ?? "";
$termsAccepted = isset($_POST["termsAccepted"]);

//FORM VALIDATION TO PREVENT EMPTY FIELDS
if (
    $firstName === "" ||
    $lastName === "" ||
    $email === "" ||
    $phone === "" ||
    $password === ""
) {
    exit("Please complete all required fields.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Invalid email address.");
}

if (strlen($password) < 8) {
    exit("Password must contain at least 8 characters.");
}

if ($password !== $confirmPassword) {
    exit("Passwords do not match.");
}

if (!$termsAccepted) {
    exit("Please accept the terms and conditions.");
} 
//HASh password
$passwordHash = password_hash(
    $password,
    PASSWORD_DEFAULT
);

//STORE IN DB using exception handling

try {
	
	//assign all registered user as a customer
	$pdo->beginTransaction();
	
	$checkUser = $pdo->prepare("SELECT userID FROM users WHERE email =? OR phone =?");
	
	$checkUser->execute([$email,$phone]);
	
	if ($checkUser->fetchall()){
		exit("Email or phone number is already registered.");
	}
	
	//insert to sql using pdo
	$insertUser = $pdo->prepare("INSERT INTO users(firstName, lastName, email, phone, password) 
	VALUES (?,?,?,?,?)");
	
	//provide values securely
	$insertUser->execute([$firstName,$lastName,$email,$phone,$passwordHash]);
	
	//Retrieve new userID
	$userID = $pdo->lastInsertId();
	
	//retrieve customer role ID
	$getRole = $pdo->prepare(
	"SELECT roleID FROM roles WHERE roleName = ?"
	);
	
	
	$getRole->execute(["customer"]);
	$role = $getRole->fetch();
	
	if (!$role){
		throw new Exception("Customer role does not exist.");
	}
	
	//assign customer role
	$assignRole = $pdo->prepare("INSERT INTO userroles(userID,roleID) VALUES (?,?)");
	
	$assignRole->execute([$userID,$role["roleID"]]);
	
	//commit sql
	$pdo->commit();
	
	
	
	//clear csrf token
	unset($_SESSION["csrfToken"]);
	
	//redirect after success storage
	header("Location: register.php?status=success");
	exit;
	
} 
catch (Throwable $e) {
	
	if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
	error_log($e->getMessage());
	exit("Registration failed. Please try again");
}



?>