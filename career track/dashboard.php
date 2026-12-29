
<?php
session_start();

include "db.php";

// Check whether user is logged in
if (!isset($_SESSION["user_id"])) {
    header("dashboard.php");
    exit();
}

$studentName = $_SESSION["full_name"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>CareerTrack Dashboard</title>

    <link rel="stylesheet" href="dash.css">
</head>

<body>

<div class="sidebar">

    <h2>CareerTrack</h2>

    <p class="menu-title">MAIN MENU</p>

    <a href="dashboard.php" class="active">Dashboard</a>
    <a href="profile.php">My Profile</a>
    <a href="companies.php">Companies</a>
    <a href="jobs.php">Job Opportunities</a>
    <a href="applications.php">My Applications</a>
    <a href="interviews.php">Interview Schedule</a>
    <a href="results.php">Placement Results</a>

    <div class="logout">
        <a href="logout.php">Logout</a>
    </div>

</div>


<div class="main-content">

    <div class="topbar">
        <div>
            <h2>Student Dashboard</h2>
            <p>Welcome to CareerTrack!</p>
        </div>

        <div class="user">
            <div class="profile-icon">👤</div>

            <div>
                <h4>
                    <?php echo htmlspecialchars($studentName); ?>
                </h4>
                <p>Student</p>
            </div>
        </div>
    </div>


    <div class="welcome-box">
        <h1>Hello, <?php echo htmlspecialchars($studentName); ?>!</h1>

        <p>
            Welcome to your CareerTrack dashboard.
            Manage your placement activities and track
            your career opportunities in one place.
        </p>
    </div>


    <h2 class="section-title">Overview</h2>

    <div class="cards">

        <div class="card">
            <div class="card-icon">🏢</div>
            <h3>Companies</h3>
            <h1>--</h1>
            <p>Available Companies</p>
            <a href="companies.php">View Companies →</a>
        </div>

        <div class="card">
            <div class="card-icon">💼</div>
            <h3>Job Opportunities</h3>
            <h1>--</h1>
            <p>Available Jobs</p>
            <a href="jobs.php">Explore Jobs →</a>
        </div>

        <div class="card">
            <div class="card-icon">📝</div>
            <h3>Applications</h3>
            <h1>--</h1>
            <p>Your Applications</p>
            <a href="applications.php">View Applications →</a>
        </div>

        <div class="card">
            <div class="card-icon">📅</div>
            <h3>Interviews</h3>
            <h1>--</h1>
            <p>Scheduled Interviews</p>
            <a href="interviews.php">View Schedule →</a>
        </div>

    </div>


    <div class="bottom-section">

        <div class="info-box">
            <h2>Placement Activities</h2>

            <p>
                Keep your profile updated and explore
                the latest job opportunities.
            </p>

            <ul>
                <li>Complete your student profile</li>
                <li>Explore available companies</li>
                <li>Apply for suitable job opportunities</li>
                <li>Check your interview schedule</li>
            </ul>
        </div>

        <div class="info-box">
            <h2>Quick Links</h2>

            <a href="profile.php">Update My Profile</a>
            <a href="companies.php">Explore Companies</a>
            <a href="jobs.php">Find Jobs</a>
            <a href="applications.php">Track Applications</a>
        </div>

    </div>

    <footer>
        © 2026 CareerTrack | Student Placement
        and Interview Management System
    </footer>

</div>

</body>
</html>
