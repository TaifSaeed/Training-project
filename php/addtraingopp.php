<?php
session_start();
include 'connection.php';

// استلام البيانات
$v1 = $_POST['title'];
$v2 = $_POST['description'];
$v3 = $_POST['duration'];
$v4 = $_POST['seats'];
$v5 = $_POST['start_date'];
$v6 = $_POST['status'];
$v7 = $_GET['email'];

// جملة SQL صحيحة
$sql = "INSERT INTO trainingopportunity 
(title, description, duration, seats, start_date, status, company_id) 
VALUES (?, ?, ?, ?, ?, ?, (SELECT ID FROM company WHERE email = ?))";

$stmt = $mysqli->prepare($sql);

if (!$stmt) {
    die("خطأ في التحضير: " . $mysqli->error);
}

// ربط المتغيرات
$stmt->bind_param("sssssss", $v1, $v2, $v3, $v4, $v5, $v6, $v7);

// التنفيذ
if ($stmt->execute()) {
    header("location: ../html/company.php?email=$v7");
    exit();
} else {
    echo "خطأ: " . $stmt->error;
}

// إغلاق الاتصال
$stmt->close();
$mysqli->close();
?>