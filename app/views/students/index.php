<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
    <link rel="stylesheet" href="/workshop8/public/style.css">
</head>
<body>

<h2>Student List</h2>
<a href="index.php?action=create" class="add-new">Add Student</a>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
    <th>Actions</th>
</tr>

<?php foreach ($students as $s): ?>
<tr>
    <td><?= $s['id'] ?></td>
    <td><?= htmlspecialchars($s['name']) ?></td>
    <td><?= htmlspecialchars($s['email']) ?></td>
    <td><?= htmlspecialchars($s['course']) ?></td>
    <td>
        <a href="index.php?action=edit&id=<?= $s['id'] ?>">Edit</a> |
        <a href="index.php?action=delete&id=<?= $s['id'] ?>"
           onclick="return confirm('Are you sure?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>
