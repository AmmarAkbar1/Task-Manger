<?php 
session_start();

$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    if (empty($username) || empty($email) || empty($password)){
        $errorMessage = "Please fill in all fields.";
    }
    else{
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        try {
            $connString = "mysql:host=localhost;dbname=task_manager";
            $pdo = new PDO($connString, "root", "");
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $sql->execute([$username, $email, $hashed]);

            // // Log the user in and redirect
            // $_SESSION['user_id'] = $pdo->lastInsertId();
            // $_SESSION['username'] = $username;

            header("Location: login.php");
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
    <div class="login">
    <div class="board">
        <h1 class="greeting">Sign Up</h1>
        <form method="post">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
            <br>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
            <br>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            <br>
            <label for="submit"></label>
            <button type="submit" id="submit">Register</button>
        </form>
        <?php if(!empty($errorMessage)) :?>
            <p><?php echo $errorMessage?></p>
        <?php endif; ?>

        <p>Already have an account? <a href="login.php">Log In</a></p>
    </div>
    </div>
</body>
</HTML>