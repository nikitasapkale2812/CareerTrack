
<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$search = trim($_GET["search"] ?? "");

if ($search != "") {
    $sql = "SELECT * FROM job_opportunities
            WHERE company_name LIKE ?
            OR job_title LIKE ?
            OR location LIKE ?
            ORDER BY id DESC";

    $stmt = $conn->prepare($sql);
    $keyword = "%".$search."%";
    $stmt->bind_param("sss", $keyword, $keyword, $keyword);
} else {
    $sql = "SELECT * FROM job_opportunities ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>CareerTrack - Job Opportunities</title>
    <link rel="stylesheet" href="jobs.css">
</head>

<body>

<div class="container">

    <div class="sidebar">
        <h2>CareerTrack</h2>

        <a href="dashboard.php">Dashboard</a>
        <a href="profile.php">My Profile</a>
        <a href="companies.php">Companies</a>
        <a href="jobs.php" class="active">Job Opportunities</a>
        <a href="applications.php">My Applications</a>
        <a href="interviews.php">Interviews</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="main">

        <div class="topbar">
            <h2>Job Opportunities</h2>
            <span>
                Welcome,
                <?php echo htmlspecialchars($_SESSION["full_name"]); ?>
            </span>
        </div>

        <div class="heading">
            <h1>Find Your Dream Job</h1>
            <p>Explore the latest job opportunities.</p>
        </div>

        <form method="GET" class="search-box">
            <input type="text"
                   name="search"
                   placeholder="Search company, job or location"
                   value="<?php echo htmlspecialchars($search); ?>">

            <button type="submit">Search</button>
            <a href="jobs.php">Reset</a>
        </form>

        <h3>Available Jobs</h3>

        <div class="job-list">

        <?php if ($result->num_rows > 0) { ?>

            <?php while ($job = $result->fetch_assoc()) { ?>

                <div class="job-card">

                    <h2>
                        <?php echo htmlspecialchars($job["job_title"]); ?>
                    </h2>

                    <h4>
                        <?php echo htmlspecialchars($job["company_name"]); ?>
                    </h4>

                    <p><b>Location:</b>
                        <?php echo htmlspecialchars($job["location"] ?? "Not specified"); ?>
                    </p>

                    <p><b>Qualification:</b>
                        <?php echo htmlspecialchars($job["qualification"] ?? "Not specified"); ?>
                    </p>

                    <p><b>Skills:</b>
                        <?php echo htmlspecialchars($job["skills"] ?? "Not specified"); ?>
                    </p>

                    <p><b>Job Type:</b>
                        <?php echo htmlspecialchars($job["job_type"] ?? "Not specified"); ?>
                    </p>

                    <p><b>Salary:</b>
                        <?php echo htmlspecialchars($job["salary"] ?? "Not specified"); ?>
                    </p>

                    <p><b>Deadline:</b>
                        <?php echo htmlspecialchars($job["deadline"] ?? "Not specified"); ?>
                    </p>

                    <p>
                        <?php echo htmlspecialchars($job["description"] ?? ""); ?>
                    </p>

                   <form method="POST" action="apply_job.php">
    <input type="hidden" name="job_id"
           value="<?php echo (int)$job['id']; ?>">

    <button type="submit" class="apply-btn">
        Apply Now
    </button>
</form>
                </div>

            <?php } ?>

        <?php } else { ?>

            <p>No job opportunities found.</p>

        <?php } ?>

        </div>

    </div>
</div>

</body>
</html>

<?php
$stmt->close();
?>
