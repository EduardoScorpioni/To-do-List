<?php
include 'db.php';

if (isset($_POST['id']) && isset($_POST['completed'])) {
    $id = intval($_POST['id']);
    $completed = intval($_POST['completed']);
    $conn->query("UPDATE tasks SET completed = $completed WHERE id = $id");
}
?>
