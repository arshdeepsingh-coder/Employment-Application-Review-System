<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "applicant") {
    header("Location: ../login.php");
    exit();
}

require_once "../config/database.php";

$user_id = $_SESSION["user_id"];
$job_id = $_GET["id"];

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $resume = trim($_POST["resume"]);

    $check = $conn->prepare("
        SELECT id
        FROM applications
        WHERE applicant_id=? AND job_id=?
    ");

    $check->bind_param("ii", $user_id, $job_id);
    $check->execute();

    if ($check->get_result()->num_rows > 0) {

        $message = "<div class='alert alert-warning'>
        You already applied for this job.
        </div>";

    } else {

        $stmt = $conn->prepare("
        INSERT INTO applications
        (applicant_id, job_id, resume)
        VALUES (?, ?, ?)
        ");

        $stmt->bind_param("iis", $user_id, $job_id, $resume);
        $stmt->execute();

        $message = "<div class='alert alert-success'>
        Application submitted successfully.
        </div>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Apply Job</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="container mt-5">

<h2>Apply for Job</h2>

<?= $message ?>

<form method="POST">

<div class="mb-3">

<label>Resume Link / File Name</label>

<input
type="text"
name="resume"
class="form-control"
required>

</div>

<button class="btn btn-primary">

Submit Application

</button>

<a href="jobs.php" class="btn btn-secondary">

Back

</a>

</form>

</body>

</html>