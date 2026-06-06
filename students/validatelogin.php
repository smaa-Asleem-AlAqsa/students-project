<?php
 
// // استدعاء ملف الاتصال
// include "db.php"; 
// session_start();

// // 3. التحقق من الضغط والإرسال: نضمن أولاً أن المستخدم جاء عن طريق زر الفورم وأن الحقول تم إرسالها فعلياً عبر الـ POST.
// if(isset($_POST['email']) && isset($_POST['password'])){
//     // 4. استلام البيانات: تخزين القيم القادمة من حقول الإدخال في متغيرات محلية سهلة الاستخدام.
//     $email = $_POST['email'];
//     $password = $_POST['password'];
//     // 5. فحص حقل الإيميل: إذا كان فارغاً (empty)، نرجعه فوراً لصفحة اللوجن مع رسالة خطأ بالرابط.
//     if(empty($email)){
//         header("Location:login.php?error=Email is empty");
//         exit();//هاي عشان لو الايميل فارغ ما يكمل ويطلع ايرور وينزل يشوف الباسوورد فارغ او لا 
//     }
//     if(empty($password)){
//         header("Location:login.php?error= Password is empty");
//         exit();
//     }
//     // 7. تجهيز الاستعلام (SQL): نبحث في جدول users عن السطر الذي يحتوي على الإيميل الذي أدخله المستخدم.
//     $sql = "SELECT * FROM users WHERE email='$email'";

//     // 8. تنفيذ الاستعلام: نرسل الأمر لقاعدة البيانات باستخدام متغير الاتصال $conn ونص الاستعلام $sql.
//     $result = mysqli_query($conn , $sql);
//     // 9. فحص وجود الحساب: الدالة تحسب عدد الأسطر الناتجة؛ إذا كانت تساوي 1 تماماً، يعني أن الإيميل مسجل وموجود.
//     if(mysqli_num_rows($result) === 1){
//        // echo "email is registered";
//        // 10. جلب البيانات (Fetch): نحول السطر القادم من قاعدة البيانات إلى مصفوفة ترابطية $row لنقرأ منها الباسورد والاسم.
//         $row = mysqli_fetch_assoc($result);

//         /* 11. الفحص الأمني السري (password_verify):
//            - الدالة تأخذ كلمة السر العادية التي كتبها المستخدم ($password).
//            - وتأخذ الهاش المشفر الطويل المخزن في قاعدة البيانات ($row["password"]).
//            - وتقوم بمطابقتهما برمجياً بطريقة آمنة جداً.
//         */
//         if(password_verify($password , $row["password"])){
//            // echo "Logged in";
//               // 12. إنشاء جلسة (Session): إذا كانت كلمة السر صحيحة، نبدأ جلسة جديدة ونخزن فيها معلومات المستخدم مثل الاسم والدور والرقم التعريفي.
//            $_SESSION['name'] = $row['name'];// حفظ اسم الطالب لعرضه ترحيبياً
//            $_SESSION['role'] = $row['role'];// حفظ دور المستخدم (مثلاً: student أو admin)
//            $_SESSION['id'] = $row['id'];// حفظ رقم التعريف الفريد للطالب لاستخدامه في العمليات المستقبلية
//            $_SESSION['logged'] = TRUE; // علامة لتأكيد أن المستخدم قد سجل دخوله بنجاح
//            header("Location:profile.php");// إعادة توجيه المستخدم إلى صفحة الملف الشخصي بعد تسجيل الدخول الناجح
//            exit();
//         }else{
//            // echo "not registered";
//              // إذا كانت كلمة السر غير صحيحة، نعيده لصفحة اللوجن مع رسالة خطأ.
//              header("Location:login.php?error=not registered");
//              exit();
//          }
//       }
// }
?>

//الكود الجديد المختص بالجداول الجديدة 
<?php
 
// استدعاء ملف الاتصال بقاعدة البيانات
include "db.php"; 
session_start();

// التحقق من أن المستخدم ضغط على زر الدخول وأرسل البيانات عبر الـ POST
if(isset($_POST['email']) && isset($_POST['password'])){
    
    // استلام البيانات وتجهيزها لحمايتها من ثغرات الـ SQL Injection
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    
    // فحص إذا كان حقل الإيميل فارغاً
    if(empty($email)){
        header("Location:login.php?error=Email is empty");
        exit();
    }
    // فحص إذا كان حقل كلمة المرور فارغاً
    if(empty($password)){
        header("Location:login.php?error=Password is empty");
        exit();
    }
    
    // تجهيز وتنفيذ الاستعلام للبحث عن الإيميل في جدول المستخدمين
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn , $sql);
    
    // فحص وجود الحساب (إذا رجع سطر واحد يعني الحساب موجود)
    if(mysqli_num_rows($result) === 1){
        $row = mysqli_fetch_assoc($result);

        /* فحص كلمة المرور:
           بما أننا أضفنا حسابك يدوياً بكلمة سر عادية '123456'،
           فهذا الشرط يفحص بالطريقتين (النص العادي، أو المشفر بـ password_verify للطلاب لاحقاً)
        */
        if($password === $row["password"] || password_verify($password , $row["password"])){
            
            // إنشاء الجلسة (Session) وتخزين بيانات المستخدم الحالي
            $_SESSION['name'] = $row['name'];
            $_SESSION['role'] = $row['role']; // هنا بنخزن صلاحية المستخدم (0 أو 1)
            $_SESSION['id'] = $row['id'];
            $_SESSION['logged'] = TRUE; 

            // التوجيه الذكي بناءً على الصلاحيات (role)
            if($row['role'] == 1){
                // إذا كان الدور 1 (حسابك كـ أدمن ومتحكمة)، يوجهكِ لصفحة الإدارة
                header("Location:admin.php"); 
            } else {
                // إذا كان الدور 0 (طالب عادي)، يوجهه لصفحة ملف الطالب الشخصي
                header("Location:profile.php"); 
            }
            exit();

        } else {
             // إذا كانت كلمة السر خاطئة
             header("Location:login.php?error=Incorrect password");
             exit();
        }
    } else {
        // إذا كان الإيميل غير مسجل بالأساس في قاعدة البيانات
        header("Location:login.php?error=User not registered");
        exit();
    }
} else {
    // في حال محاولة دخول الصفحة بشكل غير مباشر بدون تسجيل دخول
    header("Location:login.php");
    exit();
}
?>