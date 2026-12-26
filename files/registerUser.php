<?php

session_start();



$message = "";
$name = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($name === "" || $email === "" || $password === "") {
        $message = "Fill in your name, email, and password.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Enter a valid email.";
    } else {
        $users = load_users();
        if (find_user_by_email($users, $email) !== null) {
            $message = "That email is already registered.";
        } else {
            $users[] = [
                "name" => $name,
                "email" => $email,
                "password" => password_hash($password, PASSWORD_DEFAULT),
            ];
            if (save_users($users)) {
                $message = "Account created. You can log in.";
                $name = "";
                $email = "";
            } else {
                $message = "Could not save the account.";
            }
        }
    }
}

?>
<!DOCTYPE html>



<html>
<head>
    <title>Register</title>
   
   <link rel="stylesheet" href="style.css">
</head>

<body>
 <aside class="nav-panel">
        
        
		<nav>
		
            <a  href = "homepage.php" > Home</a> 
			
			
			
            
        </nav>
		
    </aside>

    <main>
        <section class="auth">
		
            <h1>Create profile</h1>
			
            <?php if ($message !== ""): ?>
                <p class="form-message"><?= htmlspecialchars($message) ?></p>
            <?php endif; ?>
			
			
            <form method="post" action="register.php">
                <label>
                    Name
                    <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" required>
                </label>
				<br><br>
                <label>
                    Email
                    <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
                </label>
				<br>
                <label>
                    Password
                    <input type="password" name="password" required>
                </label>
				<br><br>
                <button type="submit">Register</button>
            </form>
			<br>
            <a class="text-btn" href="login.php">Login</a>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 TrueTrade Marketplace</p>
    </footer>

</body>
</html>
