<?php
$email = $_GET['email'];
$id = $_GET['id'];

// إعداد جملة الاستعلام
include '../php/connection.php';
$sql = "SELECT * FROM application WHERE ID = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $section = $result->fetch_assoc();
} else {
    die("application not found.");
}

// إغلاق الاتصال
$stmt->close();
$mysqli->close();
?>



<!DOCTYPE html>
<html dir="rtl">
<head>
<meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
 
  <title>
   التدريب التعاوني
 </title>
 <link rel="icon" href="../images/logo/icon.png" type="image/x-icon">

    
    <link rel="stylesheet" href="../css/account.css">
    <link rel="stylesheet" href="../css/head.css">
</head>

<body>
<div class="T">
  <div class="head1">
    <div class="right">
      <div class="phone">
        <a class="line" href="../html/contact-us.html">
          <img id="phone" src="../images/icons/telephone.png" alt="phone">
      </a>
      </div>

   <div class="login1">
    <a class="line" href="../html/log-in.html">
      <img id="user" src="../images/icons/user.png" alt="user">
      <h3>تسجيل الدخول</h3>
  </a>
   </div>
    </div>

    <div class="left">
      <div>
        <a class="line" href="#">
          <div class="notification_all">
            <img id="notifications" src="../images/icons/notification.png" alt="notifications">
            <span class="notification">.</span>
          </div>
          <h3>الإشعارات</h3>
      </a>
      </div>
     
  </div>
   </div>

  

   <div class="bar">
    
     <div>
     <img id="icon" src="../images/logo/icon.jpg" alt="icon">
   </div>
      <nav>
          <ul>
             <li >
    <a href="../html/universityadmin.php?email=<?php echo urlencode($email); ?>">إدارة الشركات</a></li>
            <li class="active"><a href="../html/requestAdmain.php?email=<?php echo urlencode($email); ?>">عرض الطلبات</a></li>
              <li ><a href="../html/studentAdmain.php?email=<?php echo urlencode($email); ?>">إدارة الطلاب</a></li>
               <li ><a href="../index.html">تسجيل الخروج</a></li>
          </ul>
        </nav>
      </div>
  </div>


<main>



 <div class="container">
        <h2>تعديل حالة الطلب</h2>
            <form id="registration-form" action="../php/updatetraingappunv.php?id=<?php echo $id; ?>&email=<?php echo urlencode($email); ?>" method="POST">


                <div class="form-group">
                  <label for="password" class="la">حالة الطلب</label>
                    <select type="text" id="status" name="status" placeholder=" "  required>
                        <option><?php echo $section['University_status']; ?></option>
                            <option>قيد المراجعة</option>
                        <option>مقبول</option>
                        <option>مرفوض</option>
                        </select>
                </div>
            <input type="submit" value="تعديل">
        </form>
    </div>

</main>



<footer>
 <div class="location">
  <div class="item">
    <img src="../images/icons/location.gif" alt="">
      <h3 id="locationText2">المملكة العربية السعودية – الخرج - الدلم</h3>
  </div>
  <div class="item">
    <img src="../images/icons/telephone.gif" alt="">
    <h3 class="ltr_dri" id="phonesText2">+966 11 234 5678</h3>
  </div>
  <div class="social-media-icons">
    <a id="whatsappLink" href="#"><img class="social" src="../images/icons/whatsapp.gif" alt="WhatsApp"></a>
    <a id="facebookLink" href="#"><img class="social" src="../images/icons/facebook.gif" alt="Facebook"></a>
    <a id="instagramLink" href="#"><img class="social" src="../images/icons/instagram.gif" alt="Instagram"></a>
    <a id="tiktokLink" href="#"><img class="social" src="../images/icons/tiktok.gif" alt="Tiktok"></a>
  </div>
</div>
  <div class="foot">
          <p id="yearText">جميع الحقوق محفوظة 2026</p>
  </div>
  </footer>

</body>
</html>