<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="/workshop8/public/style.css">
</head>
<body>

<h2>Edit Student</h2>

<form method="POST" action="index.php?action=update">
    <input type="hidden" name="id" value="<?= $student['id'] ?>">
    <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required>
    <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required>
    <input type="text" name="course" value="<?= htmlspecialchars($student['course']) ?>" required>
    <button type="submit">Update</button>
</form>

<a href="index.php">Back to List</a>

</body>
</html>
