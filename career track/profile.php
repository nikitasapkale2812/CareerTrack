
<?php
session_start();
include "db.php";

// Check login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION["user_id"];

// Fetch student details
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Update profile
if (isset($_POST["update"])) {

    $full_name = $_POST["full_name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $course = $_POST["course"];
    $college = $_POST["college"];

    $update = "UPDATE users SET
               full_name = ?,
               email = ?,
               phone = ?,
               course = ?,
               college = ?
               WHERE id = ?";

    $stmt = $conn->prepare($update);
    $stmt->bind_param(
        "sssssi",
        $full_name,
        $email,
        $phone,
        $course,
        $college,
        $user_id
    );

    if ($stmt->execute()) {
        $_SESSION["full_name"] = $full_name;
        header("Location: profile.php?success=1");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CareerTrack - My Profile</title>
    <link rel="stylesheet" href="profile.css">
</head>

<body>

<div class="container">

    <div class="sidebar">
        <h2>CareerTrack</h2>

        <a href="dashboard.php">Dashboard</a>
        <a href="profile.php" class="active">My Profile</a>
        <a href="companies.php">Companies</a>
        <a href="applications.php">My Applications</a>
        <a href="interviews.php">Interviews</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="main">

        <div class="topbar">
            <h2>My Profile</h2>
            <span>Student Account</span>
        </div>

        <div class="profile-card">

            <div class="profile-header">
                <div class="avatar">
                    <?php echo strtoupper(substr($user["full_name"], 0, 1)); ?>
                </div>

                <h2>
                    <?php echo htmlspecialchars($user["full_name"]); ?>
                </h2>

                <p>Student | CareerTrack Member</p>
            </div>

            <?php if(isset($_GET["success"])) { ?>
                <p class="success">Profile Updated Successfully!</p>
            <?php } ?>

            <form method="POST">

                <h3>Personal Information</h3>

                <label>Full Name</label>
                <input type="text" name="full_name"
                value="<?php echo htmlspecialchars($user["full_name"]); ?>"
                required>

                <label>Email Address</label>
                <input type="email" name="email"
                value="<?php echo htmlspecialchars($user["email"]); ?>"
                required>

                <label>Phone Number</label>
                <input type="text" name="phone"
                value="<?php echo htmlspecialchars($user["phone"] ?? ''); ?>">

                <label>Course</label>
                <input type="text" name="course"
                value="<?php echo htmlspecialchars($user["course"] ?? ''); ?>">

                <label>College Name</label>
                <input type="text" name="college"
                value="<?php echo htmlspecialchars($user["college"] ?? ''); ?>">

                <button type="submit" name="update">
                    Update Profile
                </button>

            </form>

        </div>
    </div>

</div>

</body>
</html>
