
<?php
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if ($full_name == "" || $email == "" || $password == "") {
        $message = "Please fill all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } elseif (strlen($password) < 8) {
        $message = "Password must contain at least 8 characters.";
    } else {

        $check = mysqli_prepare(
            $conn,
            "SELECT id FROM users WHERE email = ?"
        );

        mysqli_stmt_bind_param($check, "s", $email);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            $message = "Email is already registered.";
        } else {

            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO users (full_name, email, password_hash)
                 VALUES (?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "sss",
                $full_name,
                $email,
                $hashed_password
            );

            if (mysqli_stmt_execute($stmt)) {
                header("Location: login.php?registered=1");
                exit();
            } else {
                $message = "Registration failed. Please try again.";
            }

            mysqli_stmt_close($stmt);
        }

        mysqli_stmt_close($check);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CareerTrack - Register</title>
    <link rel="stylesheet" href="reg.css">
</head>

<body>

<div class="register-container">

    <div class="logo">CareerTrack</div>

    <h2>Create Your Account</h2>
    <p class="subtitle">Start your career journey with us</p>

    <?php if ($message != "") { ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <form method="POST" action="">

        <label>Full Name</label>
        <input type="text"
               name="full_name"
               placeholder="Enter your full name"
               maxlength="100"
               required>

        <label>Email Address</label>
        <input type="email"
               name="email"
               placeholder="Enter your email"
               maxlength="100"
               required>

        <label>Password</label>
        <input type="password"
               name="password"
               placeholder="Create password (minimum 8 characters)"
               minlength="8"
               required>

        <button type="submit">Register</button>

    </form>

    <p class="bottom-text">
        Already have an account?
        <a href="login.php">Login</a>
    </p>

</div>

</body>
</html>
