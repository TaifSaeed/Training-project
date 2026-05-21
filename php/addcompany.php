<?php
session_start();
include 'connection.php';

// استلام البيانات
$v1 = $_POST['companyName'];
$v2 = $_POST['email'];
$v3 = $_POST['password'];
$v4 = $_POST['commercialRegister'];


$imageName = $_FILES['image']['name'];
$tmpName   = $_FILES['image']['tmp_name'];

// اسم جديد (اختياري)
$newName = time() . "_" . $imageName;

// المسار الفعلي للحفظ داخل مجلد IMG
$uploadPath = "../images/" . $newName;

// رفع الصورة إلى المجلد
move_uploaded_file($tmpName, $uploadPath);

// نحفظ فقط اسم الصورة (بدون IMG/)
$v5 = $newName;





// جملة SQL صحيحة
$sql = "INSERT INTO company 
(companyName,email,password,commercialRegister,image) 
VALUES (?, ?, ?, ?, ?)";

$stmt = $mysqli->prepare($sql);

if (!$stmt) {
    die("خطأ في التحضير: " . $mysqli->error);
}

// ربط المتغيرات
$stmt->bind_param("sssis", $v1, $v2, $v3, $v4, $v5);

// التنفيذ
if ($stmt->execute()) {
    header("location: ../html/log-in-c.html");
    exit();
} else {
    echo "خطأ: " . $stmt->error;
}

// إغلاق الاتصال
$stmt->close();
$mysqli->close();
?>