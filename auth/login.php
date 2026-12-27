<?php
//store session 
session_start();

?>

<!DOCTYPE html>
<html lang="en">

<head>
	<title>
		Login | TrueTrade
	</title>
	<link rel="stylesheet" href="../assets/style.css">
</head>


<body>

	<main class="register-container">
	
		<div class="brand">
				<img src="../assets/img/logo.png" class="brand-logo" alt="TrueTrade Logo">
				<h1 class="logo">TrueTrade</h1>
				<p class="slogan">Where Trust Powers Trade.</p>
		</div>
		
		<h2>Welcome Back</h2>
		<p class="subtitle">Log in to your account</p>

<form action="processLogin.php" method="POST">
	<div class="form-group">
			<label for="email"> Email Address </label>
			<input type="email" name="email" 
			placeholder="Enter your email" required>
	</div>
	<div class="form-group">
			<label for="password"> Password </label>
			<input type="password" id="password"
			name="password" placeholder="Password" required>
	</div>
	<button type="submit" class="register-btn"> Log In </button>
			
</form>
		
		
		<p class="login"> 
			Don't have an account?
			<a href="register.php">Register here</a>
		
		</p>
	
</main>

</body>


</html>