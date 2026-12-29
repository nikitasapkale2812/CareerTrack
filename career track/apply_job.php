
<?php
session_start();
include "db.php";

// Check login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["job_id"])) {

    $user_id = $_SESSION["user_id"];
    $job_id = intval($_POST["job_id"]);

    // Get job details
    $stmt = $conn->prepare(
        "SELECT company_name, job_title
         FROM job_opportunities
         WHERE id = ?"
    );

    $stmt->bind_param("i", $job_id);
    $stmt->execute();

    $job = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$job) {
        die("Job not found!");
    }

    // Check duplicate application
    $check = $conn->prepare(
        "SELECT id FROM applications
         WHERE user_id = ? AND job_id = ?"
    );

    $check->bind_param("ii", $user_id, $job_id);
    $check->execute();

    if ($check->get_result()->num_rows > 0) {
        $check->close();
        header("Location: applications.php?message=already");
        exit();
    }

    $check->close();

    // Insert application
    $insert = $conn->prepare(
        "INSERT INTO applications
        (user_id, job_id, company_name, job_title, status)
        VALUES (?, ?, ?, ?, 'Applied')"
    );

    $insert->bind_param(
        "iiss",
        $user_id,
        $job_id,
        $job["company_name"],
        $job["job_title"]
    );

    if ($insert->execute()) {
        $insert->close();
        header("Location: applications.php?message=success");
        exit();
    } else {
        echo "Application failed!";
    }

    $insert->close();

} else {
    header("Location: jobs.php");
    exit();
}
?>
