<?php

// Student 2: Fouathia Marouane



mysqli_report(MYSQLI_REPORT_OFF);

$dbLocalhost = mysqli_connect("localhost", "root", "")
    or die("Could not connect to the database.");

mysqli_select_db($dbLocalhost, "attendance")
    or die("Could not find database.");

mysqli_set_charset($dbLocalhost, "utf8mb4")
    or die("Could not set database charset.");




$username = $_POST["username"] ?? "";
$password = $_POST["password"] ?? "";

$isValid = false;
$user = null;

if (is_string($username) && is_string($password)
    && $username != "" && $password != "") {

    $safeUsername = mysqli_real_escape_string(
        $dbLocalhost, $username
    );

   

    $dbRecords = mysqli_query($dbLocalhost,
        "SELECT * FROM user_account
         WHERE username = '$safeUsername'")
        or die("Problem reading table.");

   

    if (mysqli_num_rows($dbRecords) == 1) {

        $user = mysqli_fetch_assoc($dbRecords);

        $isValid = password_verify(
            $password, $user["password"]
        );
    }
}

mysqli_close($dbLocalhost);

// Student 3: Otmani Lamisse

if ($isValid) {

    session_start();

    session_regenerate_id(true);

    $_SESSION["id"] = $user["id"];
    $_SESSION["username"] = $user["username"];
    $_SESSION["role"] = $user["role"];

    if ($_SESSION["role"] == "student") {

        header("Location: student.php");
        exit;

    } elseif ($_SESSION["role"] == "professor") {

        header("Location: professor.php");
        exit;

    } elseif ($_SESSION["role"] == "admin") {

        header("Location: admin.php");
        exit;

    } else {

        session_destroy();
        header("Location: login.php?error=1");
        exit;
    }

} else {

    header("Location: login.php?error=1");
    exit;
}