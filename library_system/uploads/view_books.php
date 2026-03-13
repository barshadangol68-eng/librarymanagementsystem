<?php
session_start();
include "config.php";

if(!isset($_SESSION['username'])){
header("Location: login.php");
}

$limit = 5;

$page = isset($_GET['page']) ? $_GET['page'] : 1;

$start = ($page - 1) * $limit;

$search = $_GET['search'] ?? '';

$result = mysqli_query($conn,
"SELECT * FROM books 
WHERE title LIKE '%$search%' 
OR author LIKE '%$search%'
LIMIT $start,$limit");
?>

<!DOCTYPE html>
<html>
<head>

<title>Books</title>

<link rel="stylesheet" href="/library_system/css/style.css">

</head>

<body>

<div class="main">

<div class="navbar">

<div>Library System</div>

<div>
<a href="dashboard.php">Dashboard</a>
<a href="add_book.php">Add Book</a>
<a href="view_books.php">View Books</a>
<a href="logout.php">Logout</a>
</div>

</div>

<h2 style="text-align:center;margin-top:20px;">Books</h2>

<?php if(isset($_GET['msg'])){ ?>

<p style="text-align:center;color:green;">
<?php echo $_GET['msg']; ?>
</p>

<?php } ?>

<form method="GET" style="text-align:center;margin:20px;">

<input type="text" name="search" placeholder="Search books...">

<button>Search</button>

</form>

<table>

<tr>

<th>Cover</th>
<th>Title</th>
<th>Author</th>
<th>Year</th>
<th>Category</th>
<th>Status</th>
<th>Action</th>

</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td>
<img src="uploads/<?php echo $row['cover']; ?>" class="bravenewworld.jpg">
</td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['author']; ?></td>

<td><?php echo $row['year']; ?></td>

<td><?php echo $row['category']; ?></td>

<td>

<?php
if($row['status']=="Borrowed"){
echo "<span style='color:red;font-weight:bold;'>Borrowed</span>";
}
else{
echo "<span style='color:green;font-weight:bold;'>Available</span>";
}
?>

</td>

<td>

<a href="edit_book.php?id=<?php echo $row['id']; ?>">Edit</a>

<a href="delete_book.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this book?')"
class="delete-btn">

Delete

</a>

</td>

</tr>

<?php } ?>

</table>

<br>

<div style="text-align:center;">

<?php

$result1 = mysqli_query($conn,"SELECT * FROM books");

$total_records = mysqli_num_rows($result1);

$total_pages = ceil($total_records / $limit);

for($i=1;$i<=$total_pages;$i++){

echo "<a href='view_books.php?page=".$i."'>".$i."</a> ";

}

?>

</div>

</div>

<footer>

Library Management System © 2026

</footer>

</body>
</html>