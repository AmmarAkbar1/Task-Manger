<?php
    date_default_timezone_set('America/Toronto');
    function addTask($pdo, $taskId, $data, $userid) {
        $title = trim($data['title'] ?? '');
        $category = $data['category'] ?? '';
        $date = !empty($data['date']) ? $data['date'] : null;
        $time = !empty($data['time']) ? $data['time'] : null;
        $description = trim($data['description'] ?? '');

        if (!empty($title) && !empty($category)) {

            if (!empty($taskId)) {
                // Update existing task
                $sql = $pdo->prepare("UPDATE tasks SET title=?, description=?, due_date=?, due_time=?, category=? WHERE id=? AND user_id=?");
                $sql->execute([$title, $description, $date, $time, $category, $taskId, $userid]);
            } 
            else {
                // Insert new task
                $sql = $pdo->prepare("INSERT INTO tasks (user_id, title, description, completed, due_date, due_time, category) VALUES (?, ?, ?, 0, ?, ?, ?)");
                $sql->execute([$userid, $title, $description, $date, $time, $category]);
            }
        }
        
    }

    function logOut(){
        session_unset();
        session_destroy();

        header("Location: login.php");
        exit;
    }

    function completeTask($pdo, $taskID, $userid) {
        $sql = $pdo->prepare("UPDATE tasks SET completed = NOT completed WHERE ID=? AND user_id=?");
        $sql->execute([$taskID, $userid]);
    }

    function removeTask($pdo, $taskID, $userid) {
        $sql = $pdo->prepare("DELETE FROM tasks WHERE ID=? AND user_id=?");
        $sql->execute([$taskID, $userid]);
    }

    function urgentTask($pdo, $taskID, $userid) {
        $sql = $pdo->prepare("UPDATE tasks SET urgent = NOT urgent where ID=? AND user_id=?");
        $sql->execute([$taskID, $userid]);
    }

    function filterTaskList(array $tasks, array $filters): array {
        if (empty($filters)) {
            return $tasks;
        }
        return array_filter($tasks, fn($task) => in_array($task["category"], $filters));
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
                            <input type="hidden" name="taskId" value="<?php echo $task["id"]?>">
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
                    <div class="taskTopBar">
                        <span class="actionGroup left"></span>
                        <span class="actionGroup right">
                            <button type="submit" class="taskAction" name="action" value="complete_task">&#8617;</button>
                            <button type="submit" class="taskAction" name="action" value="remove_task">X</button>
                            <input type="hidden" name="taskId" value="<?php echo $task["id"]; ?>">
                            <input type="hidden" name="fromCompleted" value="1">
                        </span>
                    </div>

                    <h1 class="title">
                        <?php echo $task["title"];?>
                    </h1>

                    <p class="time">
                        <?php echo $hasDate ? $formatDate. " ". $formatTime : "";?></p>
                    <p class="description"><?php echo $task["description"]?></p>
                </form>
            </div>  
        <?php endforeach; ?>
    </div>
<?php } ?>