<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "applicant") {
    header("Location: ../login.php");
    exit();
}

require_once("../config/database.php");
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Applicant Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f8f9fa;
}

.sidebar{
    width:240px;
    height:100vh;
    position:fixed;
    background:#198754;
    color:white;
    padding-top:25px;
}

.sidebar a{
    color:white;
    display:block;
    padding:14px 20px;
    text-decoration:none;
}

.sidebar a:hover{
    background:#157347;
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

<h3 class="text-center mb-4">Applicant</h3>

<a href="dashboard.php">Dashboard</a>

<a href="jobs.php" class="list-group-item list-group-item-action">Available Jobs</a>

<a href="my_applications.php" class="list-group-item list-group-item-action">My Applications</a>

<a href="../logout.php">Logout</a>

</div>

<div class="content">

<h2>Welcome <?= $_SESSION["name"] ?></h2>

<p class="text-muted">

Employment Application Portal

</p>

<div class="card mt-4">

<div class="card-body">

<h4>Applicant Dashboard</h4>

<p>

You can browse jobs and apply for positions from the menu.

</p>

</div>

</div>

</div>

</body>

</html>