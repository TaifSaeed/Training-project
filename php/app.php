<?php
include 'connection.php';

header('Content-Type: application/json');

if (!isset($_GET['id']) || !isset($_GET['email'])) {
    echo json_encode(["status" => "error", "message" => "Missing data"]);
    exit();
}

$id = intval($_GET['id']);
$email = trim($_GET['email']);

$sql = "INSERT INTO application(Opportunity_id, student_id)
        SELECT ?, ID FROM students WHERE email=?";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("is", $id, $email);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "message" => "الإيميل غير موجود"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => $stmt->error]);
}

$stmt->close();
$mysqli->close();
?>