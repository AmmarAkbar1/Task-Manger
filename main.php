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
        <form method="POST">
            <button type="submit" name="action" value="new_task">+</button>
        </form>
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
    
    <div class="notUrgent">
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
                <h1 class="remaining">Tasks: <?php echo count($laterTasks)?></h1>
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
</body>
</HTML>


<!-- change the overdue from color of the title, to a glow around the task? -->