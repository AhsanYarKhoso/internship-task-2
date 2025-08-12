<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My To-Do List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .todo-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .task-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        .task-item:last-child {
            border-bottom: none;
        }
        .delete-btn {
            cursor: pointer;
            color: #dc3545;
            transition: all 0.3s;
        }
        .delete-btn:hover {
            transform: scale(1.2);
        }
    </style>
</head>
<body>
    <div class="container todo-container">
        <h1 class="text-center mb-4">My To-Do List</h1>
        
        <div class="input-group mb-4">
            <input type="text" id="taskInput" class="form-control" placeholder="Enter new task...">
            <button id="addTaskBtn" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add Task
            </button>
        </div>
        
        <div id="taskList" class="mt-4">
            <!-- Tasks will be loaded here dynamically -->
        </div>
    </div>

    <script>
        // DOM Elements
        const taskInput = document.getElementById('taskInput');
        const addTaskBtn = document.getElementById('addTaskBtn');
        const taskList = document.getElementById('taskList');

        // Load tasks on page load
        document.addEventListener('DOMContentLoaded', loadTasks);

        // Add new task
        addTaskBtn.addEventListener('click', addTask);
        taskInput.addEventListener('keypress', (e) => {
            if(e.key === 'Enter') addTask();
        });

        function addTask() {
            const taskName = taskInput.value.trim();
            if(taskName === '') return;
            
            const formData = new FormData();
            formData.append('action', 'add');
            formData.append('task_name', taskName);
            
            fetch('api.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if(data.status === 'success') {
                    taskInput.value = '';
                    addTaskToDOM(taskName, data.id);
                }
            });
        }

        function deleteTask(id, element) {
            if(!confirm('Are you sure you want to delete this task?')) return;
            
            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('id', id);
            
            fetch('api.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if(data.status === 'success') {
                    element.closest('.task-item').remove();
                }
            });
        }

        function loadTasks() {
            fetch('api.php?action=get_all')
                .then(response => response.json())
                .then(tasks => {
                    taskList.innerHTML = '';
                    if(tasks.length === 0) {
                        taskList.innerHTML = `<div class="text-center text-muted py-4">No tasks found. Add your first task!</div>`;
                        return;
                    }
                    
                    tasks.forEach(task => {
                        addTaskToDOM(task.task_name, task.id);
                    });
                });
        }

        function addTaskToDOM(taskName, taskId) {
            const taskItem = document.createElement('div');
            taskItem.className = 'task-item';
            taskItem.innerHTML = `
                <span>${taskName}</span>
                <div class="delete-btn" onclick="deleteTask(${taskId}, this)">
                    <i class="fas fa-trash-alt"></i>
                </div>
            `;
            taskList.prepend(taskItem);
        }
    </script>
</body>
</html>