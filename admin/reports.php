<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "chairperson") {
    header("Location: ../login.php");
    exit();
}

require_once "../config/database.php";

$result = $conn->query("
SELECT
users.full_name AS applicant,
jobs.title,
reviewer.full_name AS reviewer,
reviews.rating,
reviews.comments,
applications.status

FROM applications

JOIN users
ON applications.applicant_id = users.id

JOIN jobs
ON applications.job_id = jobs.id

LEFT JOIN reviewer_assignments
ON applications.id = reviewer_assignments.application_id

LEFT JOIN users reviewer
ON reviewer_assignments.reviewer_id = reviewer.id

LEFT JOIN reviews
ON applications.id = reviews.application_id

ORDER BY applications.id DESC
");
?>

<!DOCTYPE html>
<html>

<head>

<title>Reports</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="container mt-5">

<h2>Application Reports</h2>

<a href="dashboard.php" class="btn btn-secondary mb-3">

Dashboard

</a>

<table class="table table-bordered table-striped">

<tr>

<th>Applicant</th>
<th>Job</th>
<th>Reviewer</th>
<th>Rating</th>
<th>Comments</th>
<th>Status</th>

</tr>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>

<td><?= $row["applicant"] ?></td>

<td><?= $row["title"] ?></td>

<td><?= $row["reviewer"] ?? "-" ?></td>

<td><?= $row["rating"] ?? "-" ?></td>

<td><?= $row["comments"] ?? "-" ?></td>

<td><?= $row["status"] ?></td>

</tr>

<?php } ?>

</table>

</body>

</html>