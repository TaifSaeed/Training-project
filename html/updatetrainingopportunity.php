<?php
$email = $_GET['email'];
$id = $_GET['id'];

// إعداد جملة الاستعلام
include '../php/connection.php';
$sql = "SELECT * FROM trainingopportunity WHERE ID = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $section = $result->fetch_assoc();
} else {
    die("training opportunity not found.");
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
            <li class="active">
    <a href="../html/company.php?email=<?php echo urlencode($email); ?>">إدارة الفرص التدريبية</a></li>
            <li ><a href="../html/request.php?email=<?php echo urlencode($email); ?>">عرض الطلبات</a></li>
              <li ><a href="../html/addtarning.php?email=<?php echo urlencode($email); ?>">إضافة فرصة تدريبية</a></li>
               <li ><a href="../index.html">تسجيل الخروج</a></li>
          </ul>
        </nav>
      </div>
  </div>


<main>



 <div class="container">
        <h2>تعديل الفرصة التدربية</h2>
            <form id="registration-form" action="../php/updatetraingopp.php?id=<?php echo $id; ?>&email=<?php echo urlencode($email); ?>" method="POST">

              <div class="form-group">
                <label for="student-id" class="la" >العنوان</label>
                <input type="text" id="title" name="title" placeholder=" " value="<?php echo $section['title']; ?>" required>
                    </div>


                         <div class="form-group">
                  <label for="password" class="la">الوصف</label>
                    
                <textarea  id="description" name="description" placeholder=" " required><?php echo $section['description']; ?>
             </textarea>    
            </div>


                     <div class="form-group">
                  <label for="password" class="la">الفتره بالايام</label>
                    <input type="number" id="duration" name="duration" placeholder=" " value="<?php echo $section['duration']; ?>" required>
                </div>


                     <div class="form-group">
                  <label for="password" class="la">عدد المقاعد</label>
                    <input type="number" id="seats" name="seats" placeholder=" " value="<?php echo $section['seats']; ?>" required>
                </div>

                     <div class="form-group">
                  <label for="password" class="la">تاريخ البدء</label>
                    <input type="date" id="start_date" name="start_date" placeholder=" " value="<?php echo $section['start_date']; ?>" required>
                </div>

                <div class="form-group">
                  <label for="password" class="la">حالة الفرصة</label>
                    <select type="text" id="status" name="status" placeholder=" "  required>
                        <option><?php echo $section['status']; ?></option>
                        <option>مفتوح</option>
                        <option>مغلق</option>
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