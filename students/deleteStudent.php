<?php 
include "db.php"; 
//, لارسال رقم الطالب المحذوفو ولفحص هل المتغير موجود او لا 
if(isset($_GET["id"])){
    $id = $_GET["id"];
    $sql = "DELETE FROM users WHERE id= $id";
    if($conn->query($sql) === TRUE){
        header("Location: admin.php?msg=تم الحذف");
        //هاد الكود بيقوم بحذف الطلب والبقاء في نفس الصفحة مع ارسال رسالة انه تم الحذف

    }else{
        echo "error";
    }
}
?>