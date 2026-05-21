<?php
session_start();
include 'connection.php';

// استلام البيانات
$v1 = $_POST['name'];
$v2 = $_POST['universityId'];
$v3 = $_POST['email'];
$v4 = $_POST['password'];
$v5 = $_POST['major'];


// جملة SQL صحيحة
$sql = "INSERT INTO students 
(name,universityId,email,password,major) 
VALUES (?, ?, ?, ?, ?)";

$stmt = $mysqli->prepare($sql);

if (!$stmt) {
    die("خطأ في التحضير: " . $mysqli->error);
}

// ربط المتغيرات
$stmt->bind_param("sisss", $v1, $v2, $v3, $v4, $v5);

// التنفيذ
if ($stmt->execute()) {
    header("location: ../html/log-in-s.html");
    exit();
} else {
    echo "خطأ: " . $stmt->error;
}

// إغلاق الاتصال
$stmt->close();
$mysqli->close();
?>