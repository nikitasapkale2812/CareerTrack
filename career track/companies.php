
<?php
session_start();
include "db.php";

// Check login
if (!isset($_SESSION["user_id"])) {
    header(companies.php);
    exit();
}

// Fetch all companies
$sql = "SELECT * FROM companies ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>CareerTrack - Companies</title>
    <link rel="stylesheet" href="companies.css">
</head>

<body>

<div class="container">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>CareerTrack</h2>

        <a href="dashboard.php">Dashboard</a>
        <a href="profile.php">My Profile</a>
        <a href="companies.php" class="active">Companies</a>
        <a href="applications.php">My Applications</a>
        <a href="interviews.php">Interviews</a>
        <a href="logout.php">Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main">

        <div class="topbar">
            <h2>Available Companies</h2>
            <span>Welcome, <?php echo htmlspecialchars($_SESSION["full_name"]); ?></span>
        </div>

        <div class="heading">
            <h1>Explore Job Opportunities</h1>
            <p>Find companies and apply for placement opportunities.</p>
        </div>

        <!-- Search -->
        <input type="text" id="search"
        placeholder="Search company or job position..."
        onkeyup="searchCompany()">

        <!-- Company Cards -->
        <div class="company-container">

        <?php if ($result && $result->num_rows > 0) { ?>

            <?php while ($row = $result->fetch_assoc()) { ?>

                <div class="company-card">

                    <div class="company-logo">
                        <?php echo strtoupper(substr($row["company_name"], 0, 1)); ?>
                    </div>

                    <h2><?php echo htmlspecialchars($row["company_name"]); ?></h2>

                    <p><b>Job Role:</b>
                    <?php echo htmlspecialchars($row["job_role"]); ?></p>

                    <p><b>Location:</b>
                    <?php echo htmlspecialchars($row["location"]); ?></p>

                    <p><b>Package:</b>
                    <?php echo htmlspecialchars($row["package"]); ?></p>

                    <p><b>Eligibility:</b>
                    <?php echo htmlspecialchars($row["eligibility"]); ?></p>

                    <p><b>Last Date:</b>
                    <?php echo htmlspecialchars($row["last_date"]); ?></p>

                    <a href="apply.php?company_id=<?php echo (int)$row["id"]; ?>"
                    class="apply-btn">Apply Now</a>

                </div>

            <?php } ?>

        <?php } else { ?>

            <p class="empty">No companies available currently.</p>

        <?php } ?>

        </div>

    </div>
</div>

<script>
function searchCompany() {
    let input = document.getElementById("search").value.toLowerCase();
    let cards = document.getElementsByClassName("company-card");

    for (let i = 0; i < cards.length; i++) {
        let text = cards[i].innerText.toLowerCase();

        cards[i].style.display =
            text.includes(input) ? "block" : "none";
    }
}
</script>

</body>
</html>
