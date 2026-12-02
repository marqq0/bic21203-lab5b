<?php
// include at top of every page except register.php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit;
}
