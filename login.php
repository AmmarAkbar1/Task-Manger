<?php 
session_start();
try{
    $connString = "mysql:host=localhost;dbname=task_manager";
    $username = "root";
    $password = "";
    $errorMessage = "";
    // $port = "3306";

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
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $errorMessage = "Please fill in both fields.";
    }

    else{
        while ($user = $results->fetch()){
            if ($email == $user["email"] && password_verify($password, $user["password"])) {
                echo "User match";

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];

                header("Location: main.php");
                exit;
            }
        }
        echo "Email or password is incorrect";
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
        <h1 class="greeting">Welcome Back</h1>
        <form method="post">
            <label for="email">Email</label>
            <input type="email" id="email" name="email">
            <br>
            <label for="password">Password</label>
            <input type="password" id="password" name="password">
            <br>
            <label for="submit"></label>
            <button type="submit" id="submit">Log In</button>
        </form>
        <p>Don't have an Accout? <a href="register.php">Register here</a></p>
        <?php if(!empty($errorMessage)) :?>
            <p><?php echo $errorMessage?></p>
        <?php endif; ?>
    </div>
    </div>
</body>
</HTML>