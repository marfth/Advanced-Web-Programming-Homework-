<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
if ($_SESSION['role'] != 'professor') {
    header("Location: unauthorized.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Professor Session</title>
</head>
<body>
    <h1>Welcome Professor!</h1>
    <p>You are allowed to manage sessions.</p>
</body>
</html>
//siamer lina a5