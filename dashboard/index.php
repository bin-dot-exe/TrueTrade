<?php
//session protection
session_start();

// Protect dashboard from unwanted access
if (!isset($_SESSION["userID"])) {
    header("Location: ../auth/login.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard | TrueTrade</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

    <main class="register-container">
        <div class="brand">
            <img src="../assets/img/logo.png"
                 class="brand-logo"
                 alt="TrueTrade Logo">

            <h1 class="logo">TrueTrade</h1>
            <p class="slogan">Where Trust Powers Trade.</p>
        </div>

        <h2>Welcome, <?php echo htmlspecialchars($_SESSION["firstName"]); ?>!</h2>

        <p class="subtitle">
            Welcome to your account dashboard.
        </p>

        <p>You are successfully logged in.</p>

        <p class="login">
            <a href="../auth/logout.php">Log Out</a>
        </p>

    </main>

</body>
</html>

