<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once("../config/database.php");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">

<title>Manage Jobs</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="d-flex justify-content-between">

<h2>Manage Jobs</h2>

<a href="dashboard.php" class="btn btn-secondary">Dashboard</a>

</div>

<hr>

<?php
if(isset($_GET["success"]))
{
?>
<div class="alert alert-success">
Job created successfully!
</div>
<?php
}
?>

<div class="card">

<div class="card-header">

Create New Job

</div>

<div class="card-body">

<form action="save_job.php" method="POST">

<div class="mb-3">

<label>Job Title</label>

<input
type="text"
name="title"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="description"
class="form-control"
rows="5"
required></textarea>

</div>

<div class="mb-3">

<label>Deadline</label>

<input
type="date"
name="deadline"
class="form-control"
required>

</div>

<button
class="btn btn-primary">

Create Job

</button>

</form>

<hr>

<h3>All Jobs</h3>

<table class="table table-bordered table-striped">

<thead>

<tr>

<th>ID</th>
<th>Title</th>
<th>Description</th>
<th>Deadline</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php

$result = $conn->query("SELECT * FROM jobs ORDER BY id DESC");

while($row = $result->fetch_assoc())
{

?>

<tr>

<td><?= $row["id"] ?></td>

<td><?= htmlspecialchars($row["title"]) ?></td>

<td><?= htmlspecialchars($row["description"]) ?></td>

<td><?= $row["deadline"] ?></td>

<td>

<a
href="edit_job.php?id=<?= $row["id"] ?>"
class="btn btn-warning btn-sm">

Edit

</a>

<a
href="delete_job.php?id=<?= $row["id"] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this job?')">

Delete

</a>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</div>

</div>

</body>

</html>