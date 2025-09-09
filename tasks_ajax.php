<?php
session_start();
require "db.php";

if (!isset($_SESSION['UserID'])) {
    echo json_encode([]);
    exit();
}

$userId = $_SESSION['UserID'];
$action = $_GET['action'] ?? '';

switch ($action) {

    case 'list':
        $stmt = $conn->prepare("SELECT id, task_text, color, priority, is_done FROM tasks WHERE user_id=? ORDER BY id DESC");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $tasks = [];
        while ($row = $result->fetch_assoc()) {
            $tasks[] = [
                'id' => $row['id'],
                'task_text' => $row['task_text'],
                'color' => $row['color'],
                'priority' => $row['priority'],
                'is_done' => $row['is_done']
            ];
        }
        echo json_encode($tasks);
        break;

    case 'add':
        $task = $_POST['task'] ?? '';
        $color = $_POST['color'] ?? 'task-blue';
        $priority = $_POST['priority'] ?? 'medium';
        if ($task) {
            $stmt = $conn->prepare("INSERT INTO tasks (user_id, task_text, color, priority, is_done) VALUES (?, ?, ?, ?, 0)");
            $stmt->bind_param("isss", $userId, $task, $color, $priority);
            $stmt->execute();
        }
        break;

    case 'toggle':
        $id = $_GET['id'] ?? 0;
        $stmt = $conn->prepare("UPDATE tasks SET is_done = NOT is_done WHERE id=? AND user_id=?");
        $stmt->bind_param("ii", $id, $userId);
        $stmt->execute();
        break;

    case 'delete':
        $id = $_GET['id'] ?? 0;
        $stmt = $conn->prepare("DELETE FROM tasks WHERE id=? AND user_id=?");
        $stmt->bind_param("ii", $id, $userId);
        $stmt->execute();
        break;

    case 'edit':
        $id = $_POST['id'] ?? 0;
        $task = $_POST['task'] ?? '';
        $color = $_POST['color'] ?? 'task-blue';
        $priority = $_POST['priority'] ?? 'medium';
        if ($task) {
            $stmt = $conn->prepare("UPDATE tasks SET task_text=?, color=?, priority=? WHERE id=? AND user_id=?");
            $stmt->bind_param("sssii", $task, $color, $priority, $id, $userId);
            $stmt->execute();
        }
        break;
}
?>
