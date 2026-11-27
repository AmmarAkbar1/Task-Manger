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

    function completeTask($pdo, $taskID) {
        $sql = $pdo->prepare("UPDATE tasks SET completed = NOT completed WHERE ID=?");
        $sql->execute([$taskID]);
    }

    function removeTask($pdo, $taskID) {
        $sql = $pdo->prepare("DELETE FROM tasks WHERE ID=?");
        $sql->execute([$taskID]);
    }

    function urgentTask($pdo, $taskID) {
        $sql = $pdo->prepare("UPDATE tasks SET urgent = NOT urgent where ID=?");
        $sql->execute([$taskID]);
    }
?>

<?php function displayTasks($taskList) {
    if (empty($taskList)) { ?>
        <div class="task centered">
            <h1 class="title">No remaining tasks</h1>
            <p class="description">Congratulations!</p>
        </div>
    <?php 
        } 
        else{
            boardTasks($taskList);
        } 
    ?>


<?php } ?>

<?php function boardTasks($taskList){ ?>
    <div class="taskList">
        <?php foreach ($taskList as $task): 
            $deadline = strtotime($task['due_date'] . ' ' . ($task['due_time'] ?? '23:59:59'));
            $overdue = $deadline < time();
            $hasTime = !empty($task['due_time']);
            $hasDate = !empty($task['due_date']);
            $formatDate = date("j, M, Y", strtotime($task['due_date']));
            $formatTime = $hasTime ? date("H:i", strtotime($task['due_time'])) : "";
            $taskColour = $task["category"];
            $urgent = $task["urgent"];

        ?>
            <div class="task <?php echo $taskColour; echo $overdue ? " overdue": ""; echo $urgent ? " isUrgent": "";?>">
                <form method="post">
                    <div class="taskTopBar">
                        <span class="actionGroup left">
                            <button type="submit" class="taskAction" name="action" value="edit_task">&#9998;</button>
                            <button type="submit" class="taskAction" name="action" value="urgent_task">!</button>
                        </span>
                        <span class="actionGroup right">
                            <button type="submit" class="taskAction" name="action" value="complete_task">&check;</button>
                            <button type="submit" class="taskAction" name="action" value="remove_task">X</button>
                            <input type="hidden" name="taskId" value=<?php echo $task["id"]?>>
                        </span>
                    </div>

                    <h1 class="title<?php echo $overdue ? " overdue": ""; ?>">
                        <?php echo $task["title"];?> </h1>

                    <p class="time<?php echo $overdue ? " overdue": ""; ?>">
                        <?php echo $hasDate ? $formatDate. " ". $formatTime : "";?></p>
                    <p class="description"><?php echo $task["description"]?></p>
                </form>
            </div>  
        <?php endforeach; ?>
    </div>
<?php } ?>

<?php function completedTasks($taskList){ ?>
    <div class="taskList">
        <?php foreach ($taskList as $task): 
            $hasTime = !empty($task['due_time']);
            $hasDate = !empty($task['due_date']);
            $formatDate = date("j, M, Y", strtotime($task['due_date']));
            $formatTime = $hasTime ? date("H:i", strtotime($task['due_time'])) : "";
            $taskColour = $task["category"];
        ?>
            <div class="task <?php echo $taskColour;?>">
                <form method="post">
                    <h1 class="title">
                        <?php echo $task["title"];?>
                    <span class="actionGroup">
                        <button type="submit" class="taskAction" name="action" value="complete_task">&#8617;</button>
                        <button type="submit" class="taskAction" name="action" value="remove_task">X</button></h1>
                        <input type="hidden" name="taskId" value=<?php echo $task["id"]?>>
                    </span>

                    <p class="time">
                        <?php echo $hasDate ? $formatDate. " ". $formatTime : "";?></p>
                    <p class="description"><?php echo $task["description"]?></p>
                </form>
            </div>  
        <?php endforeach; ?>
    </div>
<?php } ?>