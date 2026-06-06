<?php 
// 1. تم تعطيل session_start هنا لأنها تعمل تلقائياً داخل ملف الحماية auth.php لمنع تكرارها وظهور تنبيهات.
//session_start();

// 2. دالة لفحص محتويات الجلسة (السيشين) ورؤية البيانات؛ تم تعطيلها بعد التأكد من نجاح الدخول حتى لا تخرب التصميم.
//print_r($_SESSION);

/* 3. بوابتك الأمنية المشددة: تم استخدام require لضمان الحماية الإلزامية؛ 
 فلو حُذف ملف auth.php أو حصل فيه خطأ، يتوقف السيرفر تماماً ولا تفتح صفحة البروفايل أبداً.
*/

require 'auth.php';
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title> Document </title>
    </head>
    <body>
       <ul>
            <li> <a href="logout.php">log out</a></li>
       </ul>    
    </body>
</html>