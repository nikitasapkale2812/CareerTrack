
<?php
session_start();

$_SESSION = array();
session_destroy();
?>

<!DOCTYPE html>
<html>
<head>
    <title>CareerTrack - Logout</title>
    <link rel="stylesheet" href="logoutpage.css">
</head>
<body>

<div class="logout-container">
    <div class="logout-card">

        <h1>CareerTrack</h1>

        <div class="success-icon">✓</div>

        <h2>Successfully Logged Out!</h2>

        <p>Thank you for using CareerTrack.</p>
        <p>You have safely logged out of your account.</p>

        <a href="login.php" class="login-btn">
            Login Again
        </a>

        <footer>© 2026 CareerTrack</footer>

    </div>
</div>

</body>
</html>
