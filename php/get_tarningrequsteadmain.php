
<?php
include 'connection.php';
header('Content-Type: application/json');

$sql = "SELECT a.ID,s.name,t.title,Company_status,companyName,University_status
 FROM trainingopportunity as t,students as s,application as a,company as c
 where student_id = s.ID and c.ID=t.company_id and Opportunity_id=t.ID ";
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