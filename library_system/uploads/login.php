<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="/library_system/css/style.css">
</head>

<body>
<div class="form-div-container">
<div class="container">

<h2 text align="center">Library Login</h2>

<?php
if(isset($_GET['msg'])){
echo "<div class='message'>".$_GET['msg']."</div>";
}
?>

<form action="authenticate.php" method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<button>Login</button>

</form>

<p style="text-align:center;">
<a href="signup.php">Create Account</a>
</p>

</div>
</div>

</body>
</html>