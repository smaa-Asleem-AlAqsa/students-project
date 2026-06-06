<?php
// استدعاء ملف الاتصال
include "db.php"; 

//عشان أتأكد عندي انه جاي بيالريكويست ميثود قيمتها بوست
if($_SERVER["REQUEST_METHOD"] == "POST" ){
  $id = $_POST["id"]; 
  $name = $_POST["name"];
  $email = $_POST["email"];
  $phone = $_POST["phone"];
  $level = $_POST["level"];
  $major = $_POST["major"];
  $sql = "UPDATE users SET 
          name = '$name',
          email = '$email', 
          phone = '$phone',
          level = '$level',
          major = '$major'
          WHERE id = $id  ";

   //لتنفيذ sqlوارجاعها لصفحة الادمن بعد التعديل
   if($conn->query($sql) === TRUE){
      header("Location:admin.php"); 
   }  else{
    echo "error";
   }    
}


?>