<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "reviewer") {
    header("Location: ../login.php");
    exit();
}

require_once "../config/database.php";

$application_id = $_GET["id"];
$reviewer_id = $_SESSION["user_id"];

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $rating = $_POST["rating"];
    $comments = trim($_POST["comments"]);

    $check = $conn->prepare("
    SELECT id
    FROM reviews
    WHERE application_id=? AND reviewer_id=?
    ");

    $check->bind_param("ii", $application_id, $reviewer_id);
    $check->execute();

    if($check->get_result()->num_rows==0){

        $stmt = $conn->prepare("
        INSERT INTO reviews
        (application_id, reviewer_id, rating, comments)
        VALUES (?,?,?,?)
        ");

        $stmt->bind_param("iiis",
        $application_id,
        $reviewer_id,
        $rating,
        $comments);

        $stmt->execute();

        $message = "<div class='alert alert-success'>
        Review Submitted Successfully.
        </div>";

    } else {

        $message = "<div class='alert alert-warning'>
        You already reviewed this application.
        </div>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Review Application</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="container mt-5">

<h2>Review Application</h2>

<?= $message ?>

<form method="POST">

<div class="mb-3">

<label>Rating</label>

<select
name="rating"
class="form-control"
required>

<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>

</select>

</div>

<div class="mb-3">

<label>Comments</label>

<textarea
name="comments"
class="form-control"
rows="5"
required></textarea>

</div>

<button class="btn btn-success">

Submit Review

</button>

<a href="applications.php" class="btn btn-secondary">

Back

</a>

</form>

</body>

</html>