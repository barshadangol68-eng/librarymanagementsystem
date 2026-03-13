<?php

include "config.php";

$id=$_POST['id'];
$title=$_POST['title'];
$author=$_POST['author'];
$year=$_POST['year'];

$sql="UPDATE books SET
title='$title',
author='$author',
year='$year'
WHERE id=$id";

mysqli_query($conn,$sql);

header("Location:view_books.php");

?>