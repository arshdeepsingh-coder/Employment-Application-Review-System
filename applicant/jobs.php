<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "applicant") {
    header("Location: ../login.php");
    exit();
}

require_once "../config/database.php";

$result = $conn->query("
SELECT *
FROM jobs
ORDER BY created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Available Jobs</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="container mt-5">

<h2>Available Jobs</h2>

<a href="dashboard.php" class="btn btn-secondary mb-3">
Dashboard
</a>

<table class="table table-bordered">

<tr>

<th>Title</th>
<th>Description</th>
<th>Deadline</th>
<th></th>

</tr>

<?php while($job = $result->fetch_assoc()) { ?>

<tr>

<td><?= $job["title"] ?></td>

<td><?= $job["description"] ?></td>

<td><?= $job["deadline"] ?></td>

<td>

<a
href="apply.php?id=<?= $job["id"] ?>"
class="btn btn-success">

Apply

</a>

</td>

</tr>

<?php } ?>

</table>

</body>
</html>