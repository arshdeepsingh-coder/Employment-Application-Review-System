<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "chairperson") {
    header("Location: ../login.php");
    exit();
}

require_once "../config/database.php";

$id = $_GET["id"];
$status = $_GET["status"];

if($status=="Accepted" || $status=="Rejected"){

$stmt = $conn->prepare("
UPDATE applications
SET status=?
WHERE id=?
");

$stmt->bind_param("si",$status,$id);
$stmt->execute();

}

header("Location: applications.php");
exit();
?>