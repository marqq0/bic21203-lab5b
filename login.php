<?php
session_start();
include "db.php";
$error = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("SELECT password FROM users WHERE matric = ?");
    $stmt->bind_param("s", $_POST['matric']);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if ($row && password_verify($_POST['password'], $row['password'])) {
        session_regenerate_id(true);
        $_SESSION['matric'] = $_POST['matric'];
        header("Location: users.php");
        exit;
    }
    $error = true;
}
?>
<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<body>
<?php if ($error): ?>
    Invalid username or password, try <a href="login.php">login</a> again.
<?php else: ?>
<form method="post">
    Matric: <input type="text" name="matric" required><br>
    Password: <input type="password" name="password" required><br>
    <input type="submit" value="Login">
</form>
<br><br>
<a href="register.php">Register</a> here if you have not.
<?php endif; ?>
</body>
</html>
