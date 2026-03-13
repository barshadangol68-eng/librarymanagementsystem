<?php
include "config.php";

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM books WHERE id=$id");

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Book</title>
<link rel="stylesheet" href="/library_system/css/style.css">

</head>

<body>

<div class="container">

<h2>Edit Book</h2>

<form action="update_book.php" method="POST">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<input type="text" name="title" value="<?php echo $row['title']; ?>" required>

<input type="text" name="author" value="<?php echo $row['author']; ?>" required>

<input type="number" name="year" value="<?php echo $row['year']; ?>" required>

<button type="submit">Update Book</button>

</form>

</div>

</body>

</html>