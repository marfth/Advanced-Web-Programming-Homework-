<?php

// Student 3: Otmani Lamisse

session_start();

if (!isset($_SESSION["id"], $_SESSION["username"], $_SESSION["role"])
    || $_SESSION["role"] !== "admin") {

    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Administrator Page</title>
</head>
<body>

    <!-- Student 1: Hassani Samy Ibrahim -->

    <h1>Welcome Administrator</h1>
    <p>This is the administrator page.</p>

    <p>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>.</p>

</body>
</html>