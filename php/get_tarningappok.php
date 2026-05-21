

<?php
include 'connection.php';

header('Content-Type: application/json');

if (!isset($_GET['email'])) {
    echo json_encode([]);
    exit();
}

$email= $_GET['email'];

$sql = "SELECT a.ID,University_status,Company_status,title,description,duration,seats,start_date,t.status,companyName
FROM students as s,application as a,trainingopportunity as t,company as c
 WHERE s.ID=student_id and Opportunity_id=t.ID and 
company_id=c.ID and  s.email = ? and University_status='مقبول' and Company_status='مقبول' ";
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