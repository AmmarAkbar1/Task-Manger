<?php
    session_start();

     if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit;
    }

    $userid = $_SESSION["user_id"];
    // $username = $_SESSION["username"];

    try{
        $connString = "mysql:host=localhost;dbname=task_manager";
        $username = "root";
        $password = "";
        $errorMessage = "";
        // $port = "3306";

        $pdo = new PDO($connString, $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
    catch(PDOException $e){
        die("". $e->getMessage());
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST"){
        $title = trim($_POST['title']);
        $category = $_POST['category'];
        $date = !empty($_POST['date']) ? $_POST['date'] : null;
        $time = !empty($_POST['time']) ? $_POST['time'] : null;
        $description = trim($_POST['description']);

        if (empty($title) || empty($category)) {
            $errorMessage = "Please provide a title and a category";
        }

        else{ 
            $sql = $pdo->prepare("INSERT INTO tasks (user_id, title, description, completed, 
            due_date, due_time, category)VALUES (?, ?, ?, 0, ?, ?, ?)");
            $sql->execute([$userid, $title, $description, $date, $time, $category]);
            
            header("Location: main.php");
            exit;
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
    <form method="post">
        <label for="title">Title</label>
        <input type="text" name="title" id="title"> 

        <label for="category">Category</label>
        <select name="category" id="category" required>
            <option value="" selected disabled hidden></option>
            <option value="errands">Errands</option>
            <option value="health">Health</option>
            <option value="school">School</option>
            <option value="social">Social</option>
            <option value="work">Work</option>
            <option value="other">Other</option> 
        </select>

        <label for="date">Deadline</label>
        <input type="date" name="date" id="date">
        <input type="time" name="time" id="time"> 

        <label for="description">Description</label>
        <textarea name="description" id="description" placeholder="Description"></textarea>

        <label for="submit">Submit</label>
        <input type="submit" name="submit" id="submit">
    </form>
    <a href="main.php"><button>back</button></a>
</body>
</HTML>