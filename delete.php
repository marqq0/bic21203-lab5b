<?php
include "auth.php";
include "db.php";
$stmt = $conn->prepare("DELETE FROM users WHERE matric = ?");
$stmt->bind_param("s", $_GET['matric']);
$stmt->execute();
header("Location: users.php");
exit;
