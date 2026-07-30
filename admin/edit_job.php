<?php
session_start();

require_once("../config/database.php");

$id = $_GET["id"];

$stmt = $conn->prepare("SELECT * FROM jobs WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$job = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Edit Job</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<h2>Edit Job</h2>

<form action="update_job.php" method="POST">

<input
type="hidden"
name="id"
value="<?= $job["id"] ?>">

<div class="mb-3">

<label>Job Title</label>

<input
type="text"
name="title"
class="form-control"
value="<?= htmlspecialchars($job["title"]) ?>"
required>

</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="description"
class="form-control"
rows="5"
required><?= htmlspecialchars($job["description"]) ?></textarea>

</div>

<div class="mb-3">

<label>Deadline</label>

<input
type="date"
name="deadline"
class="form-control"
value="<?= $job["deadline"] ?>"
required>

</div>

<button
class="btn btn-success">

Update Job

</button>

<a href="jobs.php" class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</body>

</html>