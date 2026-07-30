<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "reviewer") {
    header("Location: ../login.php");
    exit();
}

require_once "../config/database.php";

$reviewer_id = $_SESSION["user_id"];

$stmt = $conn->prepare("
SELECT
reviewer_assignments.id,
applications.id AS application_id,
users.full_name,
jobs.title,
applications.resume,
applications.status
FROM reviewer_assignments
JOIN applications
ON reviewer_assignments.application_id = applications.id
JOIN users
ON applications.applicant_id = users.id
JOIN jobs
ON applications.job_id = jobs.id
WHERE reviewer_assignments.reviewer_id=?
");

$stmt->bind_param("i", $reviewer_id);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>

<head>

<title>Assigned Applications</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="container mt-5">

<h2>Assigned Applications</h2>

<a href="dashboard.php" class="btn btn-secondary mb-3">

Dashboard

</a>

<table class="table table-bordered">

<tr>

<th>Applicant</th>
<th>Job</th>
<th>Resume</th>
<th>Status</th>
<th>Action</th>

</tr>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>

<td><?= $row["full_name"] ?></td>

<td><?= $row["title"] ?></td>

<td><?= $row["resume"] ?></td>

<td><?= $row["status"] ?></td>

<td>

<a
href="review.php?id=<?= $row["application_id"] ?>"
class="btn btn-primary">

Review

</a>

</td>

</tr>

<?php } ?>

</table>

</body>

</html>