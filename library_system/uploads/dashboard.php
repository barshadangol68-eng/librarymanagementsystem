<?php
session_start();
include "config.php";

if(!isset($_SESSION['username'])){
header("Location:login.php");
}
?>

<link rel="stylesheet" href="/library_system/css/style.css">

<div class="navbar">

<div class="logo">
📚 Library System
</div>

<div class="menu">

<a href="dashboard.php">Dashboard</a>
<a href="add_book.php">Add Book</a>
<a href="view_books.php">View Books</a>
<a href="logout.php" class="logout">Logout</a>

</div>

</div>

<div class="content">

<h2 text align="center">Welcome <?php echo $_SESSION['username']; ?></h2>

<div class="dashboard" align="center">

<div class="card" >

<h3>Total Books</h3>

<p>

<?php
$q=mysqli_query($conn,"SELECT COUNT(*) as total FROM books");
$d=mysqli_fetch_assoc($q);
echo $d['total'];
?>

</p>

</div>

<div class="card">

<h3>Total Users</h3>

<p>

<?php
$q=mysqli_query($conn,"SELECT COUNT(*) as total FROM users");
$d=mysqli_fetch_assoc($q);
echo $d['total'];
?>

</p>


</div>

</div>

</div>
</div>
<footer text align="center">

Library Management System © 2026

</footer>