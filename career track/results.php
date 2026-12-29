
<?php
session_start();
include "db.php";

// Check login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

// Fetch placement results
$sql = "SELECT * FROM results
        WHERE user_id = ?
        ORDER BY result_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>CareerTrack - Placement Results</title>
    <link rel="stylesheet" href="results.css">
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
        <a href="interviews.php">Interview Schedule</a>
        <a href="results.php" class="active">Placement Results</a>
        <a href="logout.php">Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main">

        <div class="topbar">
            <h2>Placement Results</h2>

            <span>
                Welcome,
                <?php echo htmlspecialchars($_SESSION["full_name"]); ?>
            </span>
        </div>

        <div class="heading">
            <h1>My Placement Results</h1>
            <p>Check your company selection and placement status.</p>
        </div>

        <!-- Results -->
        <div class="result-container">

        <?php if ($result && $result->num_rows > 0) { ?>

            <?php while ($row = $result->fetch_assoc()) { ?>

                <div class="result-card">

                    <h2>
                        <?php echo htmlspecialchars($row["company_name"]); ?>
                    </h2>

                    <p>
                        <b>Job Role:</b>
                        <?php echo htmlspecialchars($row["job_role"]); ?>
                    </p>

                    <p>
                        <b>Package:</b>
                        <?php echo htmlspecialchars($row["package"]); ?>
                    </p>

                    <p>
                        <b>Result Date:</b>
                        <?php echo date("d-m-Y", strtotime($row["result_date"])); ?>
                    </p>

                    <p>
                        <b>Placement Status:</b>

                        <?php
                        $status = $row["status"];
                        $class = strtolower(str_replace(" ", "-", $status));
                        ?>

                        <span class="status <?php echo htmlspecialchars($class); ?>">
                            <?php echo htmlspecialchars($status); ?>
                        </span>
                    </p>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="empty">
                <h2>No Placement Results Available!</h2>
                <p>Your placement results will appear here once announced.</p>
            </div>

        <?php } ?>

        </div>

    </div>
</div>

</body>
</html>
