<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

    <!-- Student 1: Hassani Samy Ibrahim -->

    <h1>Attendance Management System</h1>
    <h2>Login</h2>

    <form action="check_login.php" method="post">

        <label for="username">Username:</label>
        <input type="text" name="username" id="username" required>

        <br><br>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required>

        <br><br>

        <input type="submit" value="Login">

    </form>

    <?php
    if (isset($_GET["error"]) && $_GET["error"] === "1") {
        echo "<p style='color:red;'>Invalid username or password.</p>";
    }
    ?>

</body>
</html>