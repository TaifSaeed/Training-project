<?php
include '../php/connection.php';

// الحصول على البيانات من النموذج
$email = $_POST['email'];
$password = $_POST['password'];

// التحقق من صحة البيانات
if (empty($email) || empty($password)) {
    die("البريد الإلكتروني وكلمة المرور مطلوبان.");
}

// استعلام للتحقق من وجود المستخدم
$sql = "SELECT password FROM universityadmin WHERE email = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("s", $email); // s لأن الإيميل نص
$stmt->execute();
$stmt->store_result();

// التحقق مما إذا كان المستخدم موجودًا
if ($stmt->num_rows > 0) {
    $stmt->bind_result($password2);
    $stmt->fetch();

    // التحقق من كلمة المرور
    if ($password == $password2) {
        // تسجيل الدخول ناجح، بدء جلسة
        session_start();
        $_SESSION['email'] = $email; 
        
        // إعادة توجيه إلى الصفحة
        header("Location: ../html/universityadmin.php?email=" . urlencode($email)); 
        exit();
    } else {
        echo "خطأ: كلمة المرور غير صحيحة.";
    }
} else {
    echo "خطأ: المستخدم غير موجود.";
}

// إغلاق الاتصال
$stmt->close();
$mysqli->close();
?>