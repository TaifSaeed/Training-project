

<?php
include 'connection.php';

header('Content-Type: application/json');


$sql = "SELECT * FROM students ";
$stmt = $mysqli->prepare($sql);
$stmt->execute();

$result = $stmt->get_result();

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);

$stmt->close();
$mysqli->close();
?>