<?php 
session_start();
try{
    $connString = "mysql:host=localhost;dbname=task_manager";
    $username = "root";
    $password = "";
    $Message = "";

    $pdo = new PDO($connString, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "SELECT * FROM users";
    $results = $pdo->query($sql);

    $pdo = null;
}
catch(PDOException $e){
    die("". $e->getMessage());
}
if ($_SERVER["REQUEST_METHOD"] === "POST"){
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    while ($user = $results->fetch()){
        if ($email == $user["email"] && password_verify($password, $user["password"])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            header("Location: main.php");
            exit;
        }
    }
    $Message = "Email or password is incorrect";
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
        <h1 class="greeting">Welcome Back</h1>
        <form method="post">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
            <br>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            <br>
            <label for="submit"></label>
            <button type="submit" id="submit">Log In</button>
        </form>
        <?php if(!empty($Message)) :?>
            <p><?php echo $Message?></p>
        <?php endif; ?>

        <p>Don't have an Account? <a href="register.php">Register here</a></p>
        
    </div>
    </div>
</body>
</HTML>