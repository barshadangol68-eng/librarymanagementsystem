<?php

include "config.php";

$title=$_POST['title'];
$author=$_POST['author'];
$year=$_POST['year'];
$category=$_POST['category'];
$status=$_POST['status'];

$cover=$_FILES['cover']['name'];
$tmp=$_FILES['cover']['tmp_name'];

move_uploaded_file($tmp,"uploads/".$cover);

mysqli_query($conn,"INSERT INTO books(title,author,year,category,cover,status)
VALUES('$title','$author','$year','$category','$cover','$status')");

header("Location:view_books.php?msg=Book Added Successfully");

?>