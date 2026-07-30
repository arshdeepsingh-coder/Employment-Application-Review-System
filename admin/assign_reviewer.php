<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "chairperson") {
    header("Location: ../login.php");
    exit();
}

require_once "../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $application_id = $_POST["application_id"];
    $reviewer_id = $_POST["reviewer_id"];

    $check = $conn->prepare("
    SELECT id
    FROM reviewer_assignments
    WHERE application_id=?
    ");

    $check->bind_param("i", $application_id);
    $check->execute();

    if($check->get_result()->num_rows==0){

        $stmt = $conn->prepare("
        INSERT INTO reviewer_assignments
        (application_id, reviewer_id)
        VALUES (?,?)
        ");

        $stmt->bind_param("ii",$application_id,$reviewer_id);
        $stmt->execute();

        $update = $conn->prepare("
        UPDATE applications
        SET status='Under Review'
        WHERE id=?
        ");

        $update->bind_param("i",$application_id);
        $update->execute();

        $message="<div class='alert alert-success'>
        Reviewer Assigned Successfully.
        </div>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Assign Reviewer</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="container mt-5">

<h2>Assign Reviewer</h2>

<?= $message ?>

<a href="dashboard.php" class="btn btn-secondary mb-3">

Dashboard

</a>

<form method="POST">

<div class="mb-3">

<label>Application</label>

<select
name="application_id"
class="form-control"
required>

<?php

$applications = $conn->query("
SELECT
applications.id,
users.full_name,
jobs.title
FROM applications
JOIN users
ON applications.applicant_id=users.id
JOIN jobs
ON applications.job_id=jobs.id
WHERE applications.status='Submitted'
");

while($a=$applications->fetch_assoc()){

echo "<option value='{$a["id"]}'>
{$a["full_name"]} - {$a["title"]}
</option>";

}

?>

</select>

</div>

<div class="mb-3">

<label>Reviewer</label>

<select
name="reviewer_id"
class="form-control"
required>

<?php

$reviewers = $conn->query("
SELECT id,full_name
FROM users
WHERE role='reviewer'
");

while($r=$reviewers->fetch_assoc()){

echo "<option value='{$r["id"]}'>
{$r["full_name"]}
</option>";

}

?>

</select>

</div>

<button class="btn btn-primary">

Assign Reviewer

</button>

</form>

</body>

</html>