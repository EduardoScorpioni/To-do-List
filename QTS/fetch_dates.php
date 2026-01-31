<?php
include 'db.php';

$month = date('m');
$year = date('Y');

$sql = "SELECT DAY(created_at) as day FROM tasks 
        WHERE MONTH(created_at) = ? AND YEAR(created_at) = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $month, $year);
$stmt->execute();
$result = $stmt->get_result();

$days = [];
while ($row = $result->fetch_assoc()) {
    $days[] = (int)$row['day'];
}

echo json_encode($days);
