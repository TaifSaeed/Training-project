
<?php
include 'connection.php';
header('Content-Type: application/json');
$email = $_GET['email'];

$sql = "SELECT a.ID,s.name,t.title,Company_status FROM trainingopportunity as t,students as s,application as a
 where student_id = s.ID and Opportunity_id=t.ID and t.company_id = ( select ID from  company  WHERE  email=?)";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("s", $email);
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