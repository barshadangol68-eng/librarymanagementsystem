<?php

include "config.php";

$username=$_POST['username'];
$password=$_POST['password'];

mysqli_query($conn,"INSERT INTO users(username,password)
VALUES('$username','$password')");

header("Location:login.php?msg=Account Created Successfully");

?>