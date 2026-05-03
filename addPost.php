<?php
    session_start();

    $servername = "127.0.0.1";
    $dbUsername = "root";
    $dbPassword = "";
    $dbname = "blogs";

    if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
        header("Location: login.php");
        exit();
    }

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        header("Location: addEntry.php");
        exit();
    }

    $title = $_POST["post-title"];
    $content = $_POST["post-content"];

    $conn = new mysqli($servername, $dbUsername, $dbPassword, $dbname);

    if ($conn->connect_error) {
        header("Location: addEntry.php?error=server");
        exit();
    }

    $safeTitle = $conn->real_escape_string($title);
    $safeContent = $conn->real_escape_string($content);
    $safeTimeDate = date("Y-m-d H:i:s");
    $sql = "INSERT INTO blogs (TIME_CREATED, TITLE, POST) VALUES ('$safeTimeDate', '$safeTitle', '$safeContent')";
    if (!$conn->query($sql)) {
        $conn->close();
        header("Location: addEntry.php?error=server");
        exit();
    }

    header("Location: viewBlog.php");
    exit();