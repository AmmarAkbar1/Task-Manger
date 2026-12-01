<?php
    require_once "functions.php";
    session_start();

     if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit;
    }

    $userid = $_SESSION["user_id"];
    $loggedInUser = $_SESSION["username"];
    $taskToEdit = null;

    try{
        $connString = "mysql:host=localhost;dbname=task_manager";
        $dbUsername = "root";
        $password = "";
        $errorMessage = "";
        // $port = "3306";

        $pdo = new PDO($connString, $dbUsername, $password);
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
            case "new_task": addTask($pdo, $taskID, $_POST, $userid); break;
            case "logout": logOut(); break;
            case "complete_task": completeTask($pdo, $taskID, $userid); break;
            case "remove_task": removeTask($pdo, $taskID, $userid); break;
            case "urgent_task": urgentTask($pdo, $taskID, $userid); break;
            case "edit_task": $sql = $pdo->prepare("SELECT * FROM tasks WHERE id = ? AND user_id = ?");
                              $sql->execute([$taskID, $userid]);
                              $taskToEdit = $sql->fetch(PDO::FETCH_ASSOC);
                              break;
            case "submit_edit": addTask($pdo, $taskID, $_POST, $userid); break;
        }
        if ($action !== "edit_task") {
            $redirect = !empty($_POST["fromCompleted"]) ? "main.php?completed=1" : "main.php";
            header("Location: " . $redirect);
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
    <div class="toolBanner">
        <p class="welcomeUser">Hello, <?php echo htmlspecialchars($loggedInUser); ?></p>
        <button class="addBtn" onclick="document.getElementById('addTask').showModal()">+ New Task</button>
    </div>

    <div class="categoryBar">
        <span class="legendTitle">Filter Categories:</span>
        <label class="filterPill errands">
            <input type="checkbox" value="errands" onchange="filterTasks()"> Errands
        </label>
        <label class="filterPill health">
            <input type="checkbox" value="health" onchange="filterTasks()"> Health
        </label>
        <label class="filterPill school">
            <input type="checkbox" value="school" onchange="filterTasks()"> School
        </label>
        <label class="filterPill social">
            <input type="checkbox" value="social" onchange="filterTasks()"> Social
        </label>
        <label class="filterPill work">
            <input type="checkbox" value="work" onchange="filterTasks()"> Work
        </label>
        <label class="filterPill other">
            <input type="checkbox" value="other" onchange="filterTasks()"> Other
        </label>
        <button type="button" class="clearFilterBtn" onclick="clearFilters()">Show All</button>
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
    </div>

    <form method="POST">
        <button type="submit" name="action" value="logout">Sign Out</button>
    </form>

    <dialog id="addTask">
        <h1>New Task</h1>
        <form method="post">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" required> 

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
            <button type="submit" name="action" value="new_task" id="submit">Submit</button>
        </form>
        <button onclick="document.getElementById('addTask').close()">back</button>
    </dialog>

     <dialog id="editTask">
        <h1>Edit Task</h1>
        <form method="post">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" value="<?php echo $taskToEdit['title'] ?? '';?>"> 

            <label for="category">Category</label>
            <select name="category" id="category" required>
                <option value="" selected disabled hidden></option>
                <option value="errands" <?php echo ($taskToEdit['category'] ?? '') === 'errands' ? 'selected' : ''; ?>>Errands</option>
                <option value="health" <?php echo ($taskToEdit['category'] ?? '') === 'health' ? 'selected' : ''; ?>>Health</option>
                <option value="school" <?php echo ($taskToEdit['category'] ?? '') === 'school' ? 'selected' : ''; ?>>School</option>
                <option value="social" <?php echo ($taskToEdit['category'] ?? '') === 'social' ? 'selected' : ''; ?>>Social</option>
                <option value="work" <?php echo ($taskToEdit['category'] ?? '') === 'work' ? 'selected' : ''; ?>>Work</option>
                <option value="other" <?php echo ($taskToEdit['category'] ?? '') === 'other' ? 'selected' : ''; ?>>Other</option> 
            </select>

            <label for="date">Deadline</label>
            <input type="date" name="date" id="date" value="<?php echo $taskToEdit['due_date'] ?? ''; ?>">
            <input type="time" name="time" id="time" value="<?php echo $taskToEdit['due_time'] ?? ''; ?>">

            <label for="description">Description</label>
            <textarea name="description" id="description" placeholder="Description"><?php echo $taskToEdit['description'] ?? ''; ?></textarea>

            <label for="submit">Submit</label>
            <button type="submit" name="action" value="submit_edit" id="submit">Submit</button>
            <input type="hidden" name="taskId" value="<?php echo $taskToEdit['id'] ?? '';?>"> 
        </form>
        <button onclick="document.getElementById('editTask').close()">Cancel</button>
    </dialog>

    <dialog id="completed">
        <div class="header">
                <h1 class="boardlabel">Completed</h1>
                <h1 class="remaining">Tasks: <?php echo count($completedTasks)?></h1>
            </div>
        <?php completedTasks($completedTasks) ?>
        <button onclick="document.getElementById('completed').close()">back</button>
    </dialog>

    <?php if (isset($taskToEdit)): ?>
        <script>
        document.getElementById("editTask").showModal();
        </script>
    <?php endif; ?>

    <button onclick="document.getElementById('completed').showModal()">Completed Tasks</button>

    <?php if (isset($_GET["completed"])): ?>
        <script>
        const completedDialog = document.getElementById("completed");
        completedDialog.showModal();
        completedDialog.addEventListener("close", () => {
            history.replaceState(null, "", "main.php");
        });
        </script>
    <?php endif; ?>

    <script>
    window.addEventListener("beforeunload", () => {
        sessionStorage.setItem("scrollY", window.scrollY);
    });
    window.addEventListener("load", () => {
        const savedScroll = sessionStorage.getItem("scrollY");
        if (savedScroll !== null) {
            window.scrollTo(0, parseInt(savedScroll, 10));
        }
    });
    </script>
</body>
</HTML>