<?php
include 'db.php';

if (isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $conn->query("DELETE FROM tasks WHERE id = $id");
}

include 'fetch_tasks.php';
?>
