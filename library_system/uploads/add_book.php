<link rel="stylesheet" href="/library_system/css/style.css">

<div class="container">
    <div class="card">

<h2>Add Book</h2>

<form action="insert_book.php" method="POST" enctype="multipart/form-data">

<input type="text" name="title" placeholder="Book Title" required>

<input type="text" name="author" placeholder="Author" required>

<input type="number" name="year" placeholder="Year" required>

<select name="category">

<option>Science</option>
<option>Math</option>
<option>Technology</option>
<option>Literature</option>

</select>

<select name="status">

<option value="Available">Available</option>
<option value="Borrowed">Borrowed</option>

</select>

<input type="file" name="cover">

<button>Add Book</button>

</form>

</div>
</div>