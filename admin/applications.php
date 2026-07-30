<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "chairperson") {
    header("Location: ../login.php");
    exit();
}

require_once "../config/database.php";

$result = $conn->query("
SELECT
applications.id,
users.full_name,
jobs.title,
applications.resume,
applications.status,
applications.applied_at

FROM applications

JOIN users
ON applications.applicant_id = users.id

JOIN jobs
ON applications.job_id = jobs.id

ORDER BY applications.applied_at DESC
");
?>

<!DOCTYPE html>
<html>

<head>

<title>Applications</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="container mt-5">

<h2>Applications</h2>

<a href="dashboard.php" class="btn btn-secondary mb-3">

Dashboard

</a>

<table class="table table-bordered table-striped">

<thead>

<tr>

<th>ID</th>
<th>Applicant</th>
<th>Job</th>
<th>Resume</th>
<th>Status</th>
<th>Applied On</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>

<td><?= $row["id"] ?></td>

<td><?= htmlspecialchars($row["full_name"]) ?></td>

<td><?= htmlspecialchars($row["title"]) ?></td>

<td><?= htmlspecialchars($row["resume"]) ?></td>

<td>

<?php

$status = $row["status"];

if($status=="Submitted")
    echo "<span class='badge bg-secondary'>$status</span>";

elseif($status=="Under Review")
    echo "<span class='badge bg-warning text-dark'>$status</span>";

elseif($status=="Accepted")
    echo "<span class='badge bg-success'>$status</span>";

else
    echo "<span class='badge bg-danger'>$status</span>";

?>

</td>

<td><?= $row["applied_at"] ?></td>

<td>

<?php if($row["status"]=="Under Review"){ ?>

<a
href="update_status.php?id=<?= $row["id"] ?>&status=Accepted"
class="btn btn-success btn-sm">

Accept

</a>

<a
href="update_status.php?id=<?= $row["id"] ?>&status=Rejected"
class="btn btn-danger btn-sm">

Reject

</a>

<?php } else { ?>

-

<?php } ?>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</body>

</html>