<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "reviewer") {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Reviewer Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-warning">

<h3>Reviewer Dashboard</h3>

</div>

<div class="card-body">

<h4>

Welcome <?= $_SESSION["name"] ?>

</h4>

<hr>

<a href="applications.php" class="btn btn-primary">

Assigned Applications

</a>

<a href="../logout.php" class="btn btn-danger">

Logout

</a>

</div>

</div>

</div>

</body>

</html>