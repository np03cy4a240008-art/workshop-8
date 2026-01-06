<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="/workshop8/public/style.css">
</head>
<body>

<h2>Add Student</h2>

<form method="POST" action="index.php?action=store">
    <input type="text" name="name" placeholder="Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="course" placeholder="Course" required>
    <button type="submit">Save</button>
</form>

<a href="index.php">Back to List</a>

</body>
</html>
