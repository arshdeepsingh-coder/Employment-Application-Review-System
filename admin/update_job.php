<?php

session_start();

require_once("../config/database.php");

$id = $_POST["id"];
$title = trim($_POST["title"]);
$description = trim($_POST["description"]);
$deadline = $_POST["deadline"];

$stmt = $conn->prepare("UPDATE jobs SET title=?, description=?, deadline=? WHERE id=?");

$stmt->bind_param("sssi", $title, $description, $deadline, $id);

$stmt->execute();

header("Location: jobs.php");

exit();

?>