<?php 
session_start();

$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($email) || empty($password)) {
        $errorMessage = "Please fill in all fields.";
    } else {
        try {
            $connString = "mysql:host=localhost;dbname=task_manager";
            $pdo = new PDO($connString, "root", "");
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $sql->execute([$username, $email, $password]);

            // Log the user in and redirect
            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['username'] = $username;

            header("Location: main.php");
            exit;
        } 
        catch (PDOException $e) {
            $errorMessage = "Registration failed: " . $e->getMessage();
        }
    }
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
    <form method="post">
        <label for="username">Username</label>
        <input type="text" id="username" name="username">
        <br>
        <label for="email">Email</label>
        <input type="text" id="email" name="email">
        <br>
        <label for="password">Password</label>
        <input type="password" id="password" name="password">

        <button type="submit">Register</button>
    </form>

    <?php
        
    ?>
</body>
</HTML>