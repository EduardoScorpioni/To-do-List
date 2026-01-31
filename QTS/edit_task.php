<?php
include 'db.php';

if (isset($_POST['id']) && isset($_POST['title'])) {
    $id = intval($_POST['id']);
    $title = $conn->real_escape_string($_POST['title']);
    $conn->query("UPDATE tasks SET title = '$title' WHERE id = $id");
}

include 'fetch_tasks.php';
?>
