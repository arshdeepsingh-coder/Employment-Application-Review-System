<?php
require_once "config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm = $_POST["confirm_password"];
    $role = $_POST["role"];

    // Basic Validation
    if ($password != $confirm) {

        $message = "<div class='alert alert-danger'>
                        Passwords do not match.
                    </div>";

    } else {

        // Check duplicate email

        $check = $conn->prepare("SELECT id FROM users WHERE email=?");
        $check->bind_param("s",$email);
        $check->execute();
        $check->store_result();

        if($check->num_rows>0){

            $message="<div class='alert alert-danger'>
                        Email already exists.
                      </div>";

        }else{

            $hashedPassword=password_hash($password,PASSWORD_DEFAULT);

            $insert=$conn->prepare("INSERT INTO users(full_name,email,password,role)
            VALUES(?,?,?,?)");

            $insert->bind_param(
                "ssss",
                $full_name,
                $email,
                $hashedPassword,
                $role
            );

            if($insert->execute()){

                header("Location: login.php");
                exit();

            }else{

                $message="<div class='alert alert-danger'>
                            Registration Failed
                          </div>";
            }

        }

    }

}
?>

<!DOCTYPE html>
<html>

<head>

<title>EARS Registration</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card mt-5 shadow">

<div class="card-header text-center bg-primary text-white">

<h3>Employment Application Review System</h3>

<h5>User Registration</h5>

</div>

<div class="card-body">

<?= $message ?>

<form method="POST">

<div class="mb-3">

<label>Full Name</label>

<input
type="text"
class="form-control"
name="full_name"
required>

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
class="form-control"
name="email"
required>

</div>

<div class="mb-3">

<label>Password</label>

<input
type="password"
class="form-control"
name="password"
required>

</div>

<div class="mb-3">

<label>Confirm Password</label>

<input
type="password"
class="form-control"
name="confirm_password"
required>

</div>

<div class="mb-3">

<label>Role</label>

<select
class="form-select"
name="role">

<option value="applicant">Applicant</option>

<option value="reviewer">Reviewer</option>

<option value="chairperson">Chairperson</option>

</select>

</div>

<button
class="btn btn-primary w-100">

Register

</button>

</form>

<hr>

<a href="login.php"
class="btn btn-success w-100">

Already have an account?

</a>

</div>

</div>

</div>

</div>

</div>

</body>

</html>