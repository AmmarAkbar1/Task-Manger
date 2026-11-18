<?php
    session_start();

    $userid = $_SESSION["user_id"];
    $username = $_SESSION["username"];

    function signOut(){
        header("Location: login.php");
        exit;
    }
?>

<!DOCTYPE html>
<HTML>
<head>
    <title>Task Manager</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="toolBanner">
        <p>tools</p>
    </div>
    <a href="logout.php"><button>Sign Out</button></a>
</body>
</HTML>