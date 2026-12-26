<?php

 session_start();
 
 if (empty($_SESSION["csrfToken"])) {
    $_SESSION["csrfToken"] = bin2hex(random_bytes(32));
}


?>


<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="../assets/style.css">
    <title>Join TrueTrade</title>
</head>
<body>
    
<div class="register-container">

	<div class="brand">
		<img src="../assets/img/logo.png" alt="Logo" class="brand-logo">
		<div class="logo">TrueTrade</div>
		<div class="slogan">Where Trust Powers Trade.</div>
	</div>
	
	
    <h2>Create account</h2>
    <p class="subtitle">
        Join the community. Buy and sell with confidence.
    </p>


	<?php if (isset($_GET["status"]) 
		&& $_GET["status"] === "success"): ?>
	
		<p class="successMessage"> 
			Your account has been created successfully!
		</p>
	<?php endif; ?>
	<br>
    <form action="processRegister.php" method="POST">
	
	<input type="hidden" name="csrfToken" 
	value="<?php echo htmlspecialchars($_SESSION['csrfToken']); ?>">
	
	<div class="form-group">
	<label for="firstName">First name</label>
	<input type="text" id="firstName" name="firstName"  required>
	</div>
	
	<div class="form-group">
	<label for="lastName">Last name</label>
	<input type="text" id="lastName" name="lastName"  required>
	</div>
	
	<div class="form-group">
	<label for="email">Email address</label>
	<input type="email" id="email" name="email" required>
	</div>
	
	<div class="form-group">
	<lafbel for="phone">Phone number</label>
	<input type="tel" id="phone" name="phone" required>
	</div>
	
	 <div class="form-group">
     <label for="password">Password</label>
     <div class="password-wrapper">
     <input type="password" id="password" name="password" minlength="8" required>
	 <button type="button" class="toggle-password" onclick="togglePassword('password', this)">
	 Show
     </button>
	 </div>
	 </div>
	 
	 <div class="form-group">
     <label for="confirmPassword">Confirm password</label>
     <div class="password-wrapper">
     <input type="password" id="confirmPassword" name="confirmPassword" minlength="8" required>
     <button type="button" class="toggle-password" onclick="togglePassword('confirm_password', this)">
     Show
     </button>
	 </div>
	 </div>
	 
	  <div class="terms">
            <input type="checkbox" name="termsAccepted" required>
            <label for="terms">
                I agree to the <a href="#">Terms and Conditions</a>
                and <a href="#">Privacy Policy</a>.
            </label>
        </div>
	
	<button type="submit" class="register-btn">
	 Create Account
    </button>
	 
	</form>
	
	<p class="login">
        Already have an account?
        <a href="login.php">Sign in</a>
    </p>
	
	</div>
	
<script>
function togglePassword(id, button) 
{const field = document.getElementById(id);
if (field.type === "password") {
	field.type = "text";
	button.textContent = "Hide";
	}
	else {
		field.type = "password";
		button.textContent = "Show";
		}
    }
	
	
	
</script>
</body>
</html>



