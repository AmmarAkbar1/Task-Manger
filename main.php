<?php
    require_once "functions.php";
    session_start();

     if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit;
    }

    $userid = $_SESSION["user_id"];
    $username = $_SESSION["username"];

    try{
        $connString = "mysql:host=localhost;dbname=task_manager";
        $username = "root";
        $password = "";
        $errorMessage = "";
        // $port = "3306";

        $pdo = new PDO($connString, $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $sql = $pdo->prepare("SELECT * FROM tasks WHERE user_id = ? AND due_date <= CURDATE() AND completed=0 ORDER BY urgent DESC, due_date, due_time");
        $sql->execute([$userid]);
        $todayTasks = $sql->fetchAll(PDO::FETCH_ASSOC);

        $sql = $pdo->prepare("SELECT * FROM tasks WHERE user_id = ? AND completed=0 AND due_date > CURDATE() AND due_date <= CURDATE() + INTERVAL 7 DAY ORDER BY urgent DESC, due_date, due_time");
        $sql->execute([$userid]);
        $weekTasks = $sql->fetchAll(PDO::FETCH_ASSOC);

        $sql = $pdo->prepare("SELECT * FROM tasks WHERE user_id = ? AND completed=0 AND due_date > CURDATE() + INTERVAL 7 DAY ORDER BY urgent DESC, due_date, due_time");
        $sql->execute([$userid]);
        $laterTasks = $sql->fetchAll(PDO::FETCH_ASSOC);

        $sql = $pdo->prepare("SELECT * FROM tasks WHERE user_id = ? AND completed=0 AND (due_date IS NULL OR due_date = '') ORDER BY urgent DESC");
        $sql->execute([$userid]);
        $wheneverTasks = $sql->fetchAll(PDO::FETCH_ASSOC);

        $sql = $pdo->prepare("SELECT * FROM tasks WHERE user_id = ? AND completed=1 ORDER BY due_date DESC, due_time DESC");
        $sql->execute([$userid]);
        $completedTasks = $sql->fetchAll(PDO::FETCH_ASSOC);
    }
    catch(PDOException $e){
        die("". $e->getMessage());
    }



    if ($_SERVER["REQUEST_METHOD"] === "POST"){
        $action = $_POST["action"] ?? "";
        $taskID = $_POST["taskId"] ?? 0;

        switch ($action){
            case "new_task": addTask(); break;
            case "logout": logOut(); break;
            case "complete_task": completeTask($pdo, $taskID); break;
            case "remove_task": removeTask($pdo, $taskID); break;
            case "urgent_task": urgentTask($pdo, $taskID); break;
        }

        header("Location: main.php");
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
        <button onclick="document.getElementById('addTask').showModal()">+</button>
    </div>
    
    <div class="urgent">
        <div class="dayboard">
            <div class="header">
                <h1 class="boardlabel">Today</h1>
                <h1 class="remaining">Tasks: <?php echo count($todayTasks)?></h1>
            </div>
            
            <?php displayTasks($todayTasks) ?>    
        </div>

        <div class="dayboard">
            <div class="header">
                <h1 class="boardlabel">This Week</h1>
                <h1 class="remaining">Tasks: <?php echo count($weekTasks)?></h1>
            </div>

            <?php displayTasks($weekTasks) ?>
        </div>
    </div>
    
    <div class="urgent">
        <div class="dayboard">
            <div class="header">
                <h1 class="boardlabel">Later</h1>
                <h1 class="remaining">Tasks: <?php echo count($laterTasks)?></h1>
            </div>

            <?php displayTasks($laterTasks) ?>
        </div>

        <div class="dayboard">
            <div class="header">
                <h1 class="boardlabel">No Date</h1>
                <h1 class="remaining">Tasks: <?php echo count($wheneverTasks)?></h1>
            </div>

            <?php displayTasks($wheneverTasks) ?>
        </div>

        <div class="dayboard">
            <h1 class="boardlabel">Completed</h1>
            <?php completedTasks($completedTasks) ?>
        </div>
    </div>

    <form method="POST">
        <button type="submit" name="action" value="logout">Sign Out</button>
    </form>

    <dialog id="addTask">
        <h1>New Task</h1>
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
    </dialog>

    <dialog id="editTask">
        <h1>Edit Task</h1>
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
    </dialog>
</body>
</HTML>