<?php
include "db.php";
$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matric = trim($_POST['matric']);
    $name   = trim($_POST['name']);
    $pass   = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role   = $_POST['role'];

    $stmt = $conn->prepare("INSERT INTO users (matric, name, password, role) VALUES (?,?,?,?)");
    $stmt->bind_param("ssss", $matric, $name, $pass, $role);
    if ($stmt->execute()) {
        $msg = "Registered successfully. <a href='login.php'>Login</a>";
    } else {
        $msg = "Error: " . htmlspecialchars($stmt->error);
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Register</title></head>
<body>
<form method="post">
    Matric: <input type="text" name="matric" maxlength="10" required><br>
    Name: <input type="text" name="name" maxlength="100" required><br>
    Password: <input type="password" name="password" required><br>
    Role:
    <select name="role" required>
        <option value="">Please select</option>
        <option value="student">student</option>
        <option value="lecturer">lecturer</option>
    </select><br>
    <input type="submit" value="Submit">
</form>
<p><?= $msg ?></p>
</body>
</html>
