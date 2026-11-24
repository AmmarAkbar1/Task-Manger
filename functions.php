<?php
    date_default_timezone_set('America/Toronto');
    function addTask() {
        header("Location: addTask.php");
        exit;
    }

    function logOut(){
        session_start();
        session_unset();
        session_destroy();

        header("Location: login.php");
        exit;
    }
?>
<?php function boardTasks($taskList){ ?>
    <div class="taskList">
        <?php foreach ($taskList as $task): 
            $deadline = strtotime($task['due_date'] . ' ' . ($task['due_time'] ?? '23:59:59'));
            $overdue = $deadline < time();
            $hasTime = !empty($task['due_time']);
            $hasDate = !empty($task['due_date']);
            $formatDate = date("j, M, Y", strtotime($task['due_date']));
            $formatTime = $hasTime ? date("H:i", strtotime($task['due_time'])) : "";
        ?>
            <div class="task">
                <form method="post">
                    <h1 class="title<?php echo $overdue ? " overdue": ""; ?>">
                        <?php echo $task["title"];?>
                    <span class="actionGroup">
                        <button type="submit" class="taskAction" name="action" value="complete_task">&check;</button>
                        <button type="submit" class="taskAction" name="action" value="remove_task">X</button></h1>
                    </span>

                    <p class="time<?php echo $overdue ? " overdue": ""; ?>">
                        <?php echo $hasDate ? $formatDate. " ". $formatTime : "";?></p>
                    <p class="description"><?php echo $task["description"]?></p>
                </form>
            </div>  
        <?php endforeach; ?>
    </div>
<?php } ?>