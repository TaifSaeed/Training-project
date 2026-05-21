
<?php
include '../php/connection.php';
$id = $_GET['id'];

// إعداد جملة الحذف
$sql = "DELETE FROM trainingopportunity WHERE ID = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => $stmt->error]);
}

// إغلاق الاتصال
$stmt->close();
$mysqli->close();
?>













