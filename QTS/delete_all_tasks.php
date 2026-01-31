<?php
include 'db.php';

$conn->query("DELETE FROM tasks");

include 'fetch_tasks.php';
?>
