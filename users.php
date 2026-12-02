<?php
include "auth.php";
include "db.php";
$result = $conn->query("SELECT matric, name, role FROM users");
?>
<!DOCTYPE html>
<html>
<head><title>Users</title></head>
<body>
<table border="1">
    <tr><th>Matric</th><th>Name</th><th>Level</th><th colspan="2">Action</th></tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($row['matric']) ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['role']) ?></td>
        <td><a href="update.php?matric=<?= urlencode($row['matric']) ?>">Update</a></td>
        <td><a href="delete.php?matric=<?= urlencode($row['matric']) ?>"
               onclick="return confirm('Delete this user?')">Delete</a></td>
    </tr>
    <?php endwhile; ?>
</table>
<p><a href="logout.php">Logout</a></p>
</body>
</html>
