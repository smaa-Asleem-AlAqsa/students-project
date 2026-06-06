<?php
// استدعاء ملف الاتصال
include "db.php"; 
session_start();//لإنشاء جلسة جديدة أو استئناف الجلسة الحالية لاستخدام المتغيرات الجلسية في تخزين معلومات المستخدم بعد التسجيل  

// print_r($_POST); للتوضيح فقط
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name= $_POST["name"];
    $email= $_POST["email"] ;
    $password= password_hash($_POST["password"] , PASSWORD_DEFAULT);
    $phone= $_POST["phone"]; 
    $level= $_POST["level"];
    $major= $_POST["major"];
    $fileDist = "";//متغير لتخزين المسار النهائي للصورة بعد رفعهاوضعته هنا لظهور رسالة تحذير وبحثت عن الحل وهو هذا الحل 
    if(isset($_FILES["image"])){
        $file = $_FILES["image"];//لتخزين جميع القيم والمتغيرات
        $fileName = $file["name"];//اسم الصورة 
        $fileTmpName = $file["tmp_name"];//المسار المؤقت للملف على السيرفر
        $fileSize = $file["size"];//شرط لتحديد حجم الملف المرسل
        $fileEXT = strtolower (pathinfo($fileName , PATHINFO_EXTENSION));//هاي عشان تجيب امتداد الملف من اسم الملف او الصورة ككل
        //السطر 20 كلمة الاس تي ار هاي عشان احنا حطينا امتداد الصورة بالكود سمول فبيحوله من الصورة لو كان كابيتال الى سمول عشان ما يصير اي خطأ حين جلب الامتداد
        $allowed = ["jpg" , "png" , "gif" , "jpeg"];  
        $fileError = $file["error"];//لتحديد الخطأ ان وجد
        //هاد كود ذكي بيعتمد على نظام الحماية والفلاتر قبل قبول الملف وحفظه في السيرفر
        if($fileError === 0){
            if(in_array($fileEXT , $allowed)){
                if($fileSize < 5000000){
                 $newFileName = uniqid("user", true).".".$fileEXT;//هاي عشان نغير اسم الصورة لاسم جديد عشوائي عشان ما يصير تكرار في اسماء الصور اللي بيدخلها المستخدم
                 $fileDist = "upload/".$newFileName;//المسار النهائي للصورة بعد رفعهاوتخزينها في مجلد ابلود
                 //بنقول للبرنامج امسك الصورة من المسار المؤقت وادخلها في المجلد النهائي
                 if(move_uploaded_file($fileTmpName , $fileDist)){
                    //بنحط اف عشان ما يصير اي اشكالية 
                   // echo "success";
                   echo "<img src='$fileDist' width='200' height='200'>";//للتجريب فقط لعرض الصورة بعد رفعها في صفحة البروفايل
                   exit();
                } 
                }else{
                echo "maximum 5 mega";
                }
            }else{
                echo "unexpected extention";
            } 
        }else{
            echo "error in sending the file";
        }
    }


    $sql= "INSERT INTO users(name , email , password , phone , 
      level , major , image)VALUES('$name', '$email', '$password', '$phone' ,
      '$level', '$major', '$fileDist')";

    if($conn->query($sql) === TRUE){
        $_SESSION['name'] = $name;
        $_SESSION['role'] = 0;//لأن الطالب هو دور 0 والمشرف هو دور 1
        $_SESSION['id'] = $conn->insert_id;//هاي عشان تجيب رقم التعريف الفريد اللي تم انشاؤه تلقائياً في قاعدة البيانات بعد عملية الإدراج    
        $_SESSION['logged'] = TRUE;
         header("Location:profile.php");
    }else{
         echo $conn->error;
        }
}
    
$conn->close();//كي يتم اغلاق الاتصال وحتى لو نسينا نكتبها البي اتش بي بتغلقها لحالها
//اما في حال كان المشروع كبير فهيصير عملية الاتصال والاغلاق أبطأ ويصبح هناك مشاكل
?>
