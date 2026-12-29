
<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare(
    "SELECT * FROM applications
     WHERE user_id = ?
     ORDER BY application_date DESC"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Applications - CareerTrack</title>
    <link rel="stylesheet" href="jobs.css">
</head>
<body>

<div class="container">

    <div class="sidebar">
        <h2>CareerTrack</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="profile.php">My Profile</a>
        <a href="companies.php">Companies</a>
        <a href="jobs.php">Job Opportunities</a>
        <a href="applications.php" class="active">My Applications</a>
        <a href="interviews.php">Interviews</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="main">

        <div class="topbar">
            <h2>My Applications</h2>
            <span>
                Welcome,
                <?php echo htmlspecialchars($_SESSION["full_name"]); ?>
            </span>
        </div>

        <h1>My Job Applications</h1>

        <?php if (($_GET["message"] ?? "") == "success") { ?>
            <p>Application submitted successfully!</p>
        <?php } ?>

        <?php if (($_GET["message"] ?? "") == "already") { ?>
            <p>You have already applied for this job.</p>
        <?php } ?>

        <?php if ($result->num_rows > 0) { ?>

            <?php while ($app = $result->fetch_assoc()) { ?>

                <div class="job-card">

                    <h2>
                        <?php echo htmlspecialchars($app["job_title"]); ?>
                    </h2>

                    <h4>
                        <?php echo htmlspecialchars($app["company_name"]); ?>
                    </h4>

                    <p>
                        <b>Application Date:</b>
                        <?php echo htmlspecialchars($app["application_date"]); ?>
                    </p>

                    <p>
                        <b>Status:</b>
                        <?php echo htmlspecialchars($app["status"]); ?>
                    </p>

                </div>

            <?php } ?>

        <?php } else { ?>

            <p>You have not applied for any jobs yet.</p>

        <?php } ?>

        <a href="jobs.php">Browse More Jobs</a>

    </div>
</div>

</body>
</html>

<?php
$stmt->close();
?>
