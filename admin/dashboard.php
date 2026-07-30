<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "chairperson") {
    header("Location: ../login.php");
    exit();
}

$totalJobs = $conn->query("SELECT COUNT(*) AS total FROM jobs")->fetch_assoc()['total'];

$totalApplications = $conn->query("SELECT COUNT(*) AS total FROM applications")->fetch_assoc()['total'];

$totalReviewers = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='reviewer'")->fetch_assoc()['total'];

$totalAccepted = $conn->query("SELECT COUNT(*) AS total FROM applications WHERE status='Accepted'")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">
<title>EARS - Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f8f9fa;
}

.sidebar{

    width:240px;
    height:100vh;
    position:fixed;
    background:#0d6efd;
    color:white;
    padding-top:25px;

}

.sidebar a{

    color:white;
    display:block;
    text-decoration:none;
    padding:14px 20px;

}

.sidebar a:hover{

    background:#0b5ed7;

}

.content{

    margin-left:250px;
    padding:30px;

}

.card{

    border:none;
    box-shadow:0 0 15px rgba(0,0,0,.08);

}

</style>

</head>

<body>

<div class="sidebar">

<h3 class="text-center mb-4">EARS</h3>

<a href="dashboard.php">Dashboard</a>

<a href="jobs.php">Manage Jobs</a>

<a href="applications.php">Applications</a>

<a href="assign_reviewer.php" class="list-group-item list-group-item-action">Assign Reviewer</a>

<a href="reports.php" class="list-group-item list-group-item-action">Reports</a>

<a href="../logout.php">Logout</a>

</div>

<div class="content">

<h2>Welcome <?= $_SESSION["name"] ?></h2>

<p class="text-muted">

Employment Application Review System

</p>

<div class="row mt-4">

<div class="col-md-3">

<div class="card">

<div class="card-body text-center">

<h1><?= $totalJobs ?></h1>

<p>Total Jobs</p>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body text-center">

<h1><?= $totalApplications ?></h1>

<p>Applications</p>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body text-center">

<h1><?= $totalReviewers ?></h1>

<p>Reviewers</p>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body text-center">

<h1><?= $totalAccepted ?></h1>

<p>Accepted</p>

</div>

</div>

</div>

</div>

</div>

</body>

</html>