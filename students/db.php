<?php
// 1. تعريف معلومات السيرفر
// $host = "localhost";    // السيرفر المحلي
// $user = "root";         // المستخدم الافتراضي
// $pass = "";             // كلمة المرور (غالباً فارغة في XAMPP)
// $db_name = "students";  // اسم قاعدة البيانات التي أنشأتيها في PHPMyAdmin

// 2. إنشاء الاتصال باستخدام مكتبة mysqli
$conn = new mysqli("localhost" , "root" , "" , "students");

// 3. فحص هل نجح الاتصال أم لا
if ($conn->connect_error) {
    // إذا فشل، اطبع الخطأ وأوقف البرنامج
    die("connection faild " . $conn->connect_error);
}
// else{
//    echo "connection success";اذا صحيح اطبع الاتصال ناجح
// }


?>