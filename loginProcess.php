<?php
    session_start();

    $servername = "127.0.0.1";
    $dbUsername = "root";
    $dbPassword = "";
    $dbname = "blogs";

    if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
        header("Location: viewBlog.php");
        exit();
    }

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        header("Location: login.php");
        exit();
    }

    $username = "";
    $password = "";

    if (isset($_POST["username"])) {
        $username = $_POST["username"];
    }

    if (isset($_POST["password"])) {
        $password = $_POST["password"];
    }

    if ($username === "" || $password === "") {
        header("Location: login.php?error=empty");
        exit();
    }

    $conn = new mysqli($servername, $dbUsername, $dbPassword, $dbname);

    // Checks connection
    if ($conn->connect_error) {
        header("Location: login.php?error=server");
        exit();
    }

    $authenticated = false;

    $safeUsername = $conn->real_escape_string($username);
    $safePassword = $conn->real_escape_string($password);
    $sql = "SELECT username FROM users WHERE username = '$safeUsername' AND password = '$safePassword' LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows === 1) {
        $authenticated = true;
    }

    $conn->close();

    if ($authenticated) {
        $_SESSION["loggedin"] = true;
        $_SESSION["username"] = $username;
        header("Location: viewBlog.php");
        exit();
    } else {
        header("Location: login.php?error=invalid");
        exit();
    }
