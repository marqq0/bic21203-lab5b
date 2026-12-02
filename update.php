<?php
include "auth.php";
include "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("UPDATE users SET name = ?, role = ? WHERE matric = ?");
    $stmt->bind_param("sss", $_POST['name'], $_POST['role'], $_POST['matric']);
    $stmt->execute();
    header("Location: users.php");
    exit;
}

$stmt = $conn->prepare("SELECT matric, name, role FROM users WHERE matric = ?");
$stmt->bind_param("s", $_GET['matric']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
if (!$user) { header("Location: users.php"); exit; }
?>
<!DOCTYPE html>
<html>
<head><title>Update User</title></head>
<body>
<h1>Update User</h1>
<form method="post">
    Matric <input type="text" name="matric" value="<?= htmlspecialchars($user['matric']) ?>" readonly><br>
    Name <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required><br>
    Access Level <input type="text" name="role" value="<?= htmlspecialchars($user['role']) ?>" required><br>
    <input type="submit" value="Update"> <a href="users.php">Cancel</a>
</form>
</body>
</html>
