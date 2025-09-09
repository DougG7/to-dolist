<?php
session_start();
require "db.php";

// Redirect if not logged in
if (!isset($_SESSION['UserID'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My To-Do List</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <!-- Header: Dynamic Admin/Username -->
    <div class="header">
        <h2>
            <?php 
            echo isset($_SESSION['is_admin']) && $_SESSION['is_admin'] ? "Admin" : htmlspecialchars($_SESSION['Username']); 
            ?>
        </h2>
        <a href="logout.php" class="btn-logout">🚪 Logout</a>
    </div>

    <!-- Task Form -->
    <form id="taskForm">
        <input type="text" id="taskInput" placeholder="Type your task here..." required>
        <select id="priorityInput">
            <option value="high">🔥 High</option>
            <option value="medium">⚡ Medium</option>
            <option value="low">🟢 Low</option>
        </select>
        <button type="submit">Add Task</button>
    </form>

    <!-- Task List -->
    <div class="task-container">
        <ul class="task-list" id="taskList"></ul>
    </div>
</div>

<script>
// Load tasks from server
function loadTasks() {
    fetch('tasks_ajax.php?action=list')
    .then(res => res.json())
    .then(data => {
        const ul = document.getElementById('taskList');
        ul.innerHTML = '';

        const notDone = data.filter(t => t.is_done == 0);
        const done = data.filter(t => t.is_done == 1);

        const render = task => {
            const li = document.createElement('li');
            li.textContent = task.task_text;

            // Set priority color
            if(task.priority === 'high') li.className = 'task-high';
            else if(task.priority === 'medium') li.className = 'task-medium';
            else li.className = 'task-low';

            if(task.is_done) li.classList.add('done');

            const span = document.createElement('span');

            const toggleBtn = document.createElement('a');
            toggleBtn.className = 'btn btn-toggle';
            toggleBtn.textContent = '✔';
            toggleBtn.onclick = () => toggleTask(task.id);

            const editBtn = document.createElement('a');
            editBtn.className = 'btn btn-edit';
            editBtn.textContent = '✏️';
            editBtn.onclick = () => editTask(task.id, task.task_text, task.priority);

            const delBtn = document.createElement('a');
            delBtn.className = 'btn btn-delete';
            delBtn.textContent = '❌';
            delBtn.onclick = () => deleteTask(task.id);

            span.append(toggleBtn, editBtn, delBtn);
            li.appendChild(span);
            return li;
        }

        notDone.forEach(t => ul.appendChild(render(t)));
        done.forEach(t => ul.appendChild(render(t)));
    });
}

// Add new task
document.getElementById('taskForm').addEventListener('submit', e => {
    e.preventDefault();
    const task = document.getElementById('taskInput').value;
    const priority = document.getElementById('priorityInput').value;

    fetch('tasks_ajax.php?action=add', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `task=${encodeURIComponent(task)}&priority=${encodeURIComponent(priority)}`
    }).then(()=> {
        document.getElementById('taskInput').value='';
        loadTasks();
    });
});

// Toggle task done
function toggleTask(id) { fetch(`tasks_ajax.php?action=toggle&id=${id}`).then(()=>loadTasks()); }
// Delete task
function deleteTask(id) { fetch(`tasks_ajax.php?action=delete&id=${id}`).then(()=>loadTasks()); }

// Edit task
function editTask(id, text, priority){
    const newText = prompt("Edit task:", text);
    if(newText!==null){
        const newPriority = prompt("Priority (high, medium, low):", priority);
        fetch('tasks_ajax.php?action=edit',{
            method:'POST',
            headers:{'Content-Type':'application/x-www-form-urlencoded'},
            body:`id=${id}&task=${encodeURIComponent(newText)}&priority=${encodeURIComponent(newPriority)}`
        }).then(()=>loadTasks());
    }
}

// Initial load
loadTasks();
</script>
</body>
</html>
