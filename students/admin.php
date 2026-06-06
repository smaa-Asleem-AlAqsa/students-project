<?php
//للاتصال بصفحة قاعدة البيانات
include "db.php";
require 'auth.php';
require 'adminAuth.php';
//لاستدعاء البيانات من جدول البيانات من قاعدة المستخدمين
$sql = "SELECT id , name , phone , email , major , level FROM users";

//للقيام بطباعة عملية الحذف 
if(isset($_GET['msg'])){
    $msg = $_GET['msg'];
    echo $msg . "<br>";
}

//لتنفيذ جملة السيليكت السابقة على جدول المستخدمين وجلبت هذه البيانات
$result = $conn->query($sql);

if($result-> num_rows >0){
     //هاي لطباعة عدد الطلاب المدخلين بالجدول فقط للطباعة
     // echo "<p> count of student" . $result-> num_rows . "</p>";
     // echo $result-> num_rows >0 ;//هيطبع 1 فقط للشرح

     echo "<table border = '1' width = '100%'>";
     echo "<tr style = 'background-color = gray'>
         <th> ID </th>
         <th> name </th>
         <th> email </th>
         <th> phone </th>
         <th> level </th>
         <th> major </th>
         <th> delete </th>
         <th> edit </th> </tr>
        ";

        while($row = $result->fetch_assoc()) {
                echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td>" . $row['name'] . "</td>";
                    echo "<td>" . $row['email'] . "</td>";
                    echo "<td>" . $row['phone'] . "</td>";
                    echo "<td>" . $row['level'] . "</td>";
                    echo "<td>" . $row['major'] . "</td>";
                    echo "<td><a href = 'deleteStudent.php?id=".$row["id"]."'> delete </a></td>"; 
                    echo "<td><a href = 'editStudent.php?id=".$row["id"]."'> edit </a></td> 
                </tr>";
        }   
        echo "</table>"; 

}   else{
          echo"no student";//لو الشرط اقل من صفر هيطبع هاي الجملة انه لا يوجد طلاب
    }   
 $conn->close();//لاغلاق الاتصال مع قاعدة البيانات    
?>