
<?php
session_start();
include "db.php";

// Check login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

// Fetch interview details
$sql = "SELECT * FROM interviews
        WHERE user_id = ?
        ORDER BY interview_date ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>CareerTrack - Interview Schedule</title>
    <link rel="stylesheet" href="interviews.css">
</head>

<body>

<div class="container">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>CareerTrack</h2>

        <a href="dashboard.php">Dashboard</a>
        <a href="profile.php">My Profile</a>
        <a href="companies.php">Companies</a>
        <a href="jobs.php">Job Opportunities</a>
        <a href="applications.php">My Applications</a>
        <a href="interviews.php" class="active">Interview Schedule</a>
        <a href="results.php">Placement Results</a>
        <a href="logout.php">Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main">

        <div class="topbar">
            <h2>Interview Schedule</h2>
            <span>Welcome, <?php
                echo htmlspecialchars($_SESSION["full_name"]);
            ?></span>
        </div>

        <div class="heading">
            <h1>My Interviews</h1>
            <p>Track your upcoming and completed interviews.</p>
        </div>

        <div class="interview-container">

        <?php if ($result && $result->num_rows > 0) { ?>

            <?php while ($row = $result->fetch_assoc()) { ?>

                <div class="interview-card">

                    <div class="card-header">
                        <h2>
                            <?php echo htmlspecialchars($row["company_name"]); ?>
                        </h2>

                        <span class="status">
                            <?php echo htmlspecialchars($row["status"]); ?>
                        </span>
                    </div>

                    <p>
                        <b>Job Role:</b>
                        <?php echo htmlspecialchars($row["job_role"]); ?>
                    </p>

                    <p>
                        <b>Interview Date:</b>
                        <?php echo date("d-m-Y", strtotime($row["interview_date"])); ?>
                    </p>

                    <p>
                        <b>Interview Time:</b>
                        <?php echo date("h:i A", strtotime($row["interview_time"])); ?>
                    </p>

                    <p>
                        <b>Interview Mode:</b>
                        <?php echo htmlspecialchars($row["interview_mode"]); ?>
                    </p>

                    <p>
                        <b>Location / Link:</b>
                        <?php echo htmlspecialchars($row["location"]); ?>
                    </p>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="empty">
                <h2>No Interviews Scheduled Yet!</h2>
                <p>Your interview details will appear here when scheduled.</p>
            </div>

        <?php } ?>

        </div>

    </div>
</div>

</body>
</html>
