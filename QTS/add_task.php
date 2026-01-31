<?php
include 'db.php';

if (isset($_POST['task']) && isset($_POST['due_date'])) {
    $task = $conn->real_escape_string($_POST['task']);
    $due_date = $conn->real_escape_string($_POST['due_date']); // Data da tarefa
    
    // Insira a tarefa com a data no banco de dados
    $conn->query("INSERT INTO tasks (title, due_date) VALUES ('$task', '$due_date')");
}

include 'fetch_tasks.php'; // Chama o arquivo para mostrar as tarefas atualizadas
?>
