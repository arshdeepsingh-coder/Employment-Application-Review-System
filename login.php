<?php
session_start();
require_once "config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT id, full_name, email, password, role FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["name"] = $user["full_name"];
            $_SESSION["role"] = $user["role"];

            switch ($user["role"]) {

                case "chairperson":
                    header("Location: admin/dashboard.php");
                    break;

                case "reviewer":
                    header("Location: reviewer/dashboard.php");
                    break;

                case "applicant":
                    header("Location: applicant/dashboard.php");
                    break;
                
                default:
                    die("Invalid user role.");
            }

            exit();

        } else {

            $message = "<div class='alert alert-danger'>Incorrect password.</div>";

        }

    } else {

        $message = "<div class='alert alert-danger'>Email not found.</div>";

    }

}
?>

<!DOCTYPE html>
<html>

<head>

<title>EARS Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card mt-5 shadow">

<div class="card-header bg-primary text-white text-center">

<h3>EARS Login</h3>

</div>

<div class="card-body">

<?= $message ?>

<form method="POST">

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<button
class="btn btn-primary w-100">

Login

</button>

</form>

<hr>

<a href="register.php" class="btn btn-success w-100">

Create Account

</a>

</div>

</div>

</div>

</div>

</div>

</body>

</html>