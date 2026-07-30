<?php
session_start();

require_once("../config/database.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $deadline = $_POST["deadline"];
    $created_by = $_SESSION["user_id"];

    $stmt = $conn->prepare("INSERT INTO jobs (title, description, deadline, created_by) VALUES (?, ?, ?, ?)");

    $stmt->bind_param("sssi", $title, $description, $deadline, $created_by);

    if ($stmt->execute()) {

        header("Location: jobs.php?success=1");
        exit();

    } else {

        echo "Error: " . $conn->error;

    }

}
?>