<?php
session_start();

session_unset();

session_destroy();

header("Location: ../EARS/login.php");
exit();
?>