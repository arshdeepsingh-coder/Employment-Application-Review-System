<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "applicant") {
    header("Location: ../login.php");
    exit();
}

require_once "../config/database.php";

$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare("
SELECT
jobs.title,
applications.resume,
applications.status,
applications.applied_at
FROM applications
JOIN jobs
ON applications.job_id = jobs.id
WHERE applications.applicant_id=?
ORDER BY applications.applied_at DESC
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>

<head>

<title>My Applications</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="container mt-5">

<h2>My Applications</h2>

<a href="dashboard.php" class="btn btn-secondary mb-3">

Dashboard

</a>

<table class="table table-bordered">

<tr>

<th>Job</th>

<th>Resume</th>

<th>Status</th>

<th>Applied On</th>

</tr>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>

<td><?= $row["title"] ?></td>

<td><?= $row["resume"] ?></td>

<td>

<?php

$status = $row["status"];

if($status=="Submitted")
    echo "<span class='badge bg-secondary'>$status</span>";

elseif($status=="Under Review")
    echo "<span class='badge bg-warning'>$status</span>";

elseif($status=="Accepted")
    echo "<span class='badge bg-success'>$status</span>";

else
    echo "<span class='badge bg-danger'>$status</span>";

?>

</td>

<td><?= $row["applied_at"] ?></td>

</tr>

<?php } ?>

</table>

</body>

</html>