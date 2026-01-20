<?php
session_start();
include('../include/connected.php'); // ربط قاعدة البيانات

// تحقق من إرسال النموذج فقط عند الضغط على زر "تسجيل الدخول"
if(isset($_POST['add'])) {

    // استلام البيانات مع trim لإزالة المسافات الفارغة
    $ADemail = trim($_POST['email'] ?? '');
    $ADpassword = trim($_POST['password'] ?? '');

    // التحقق من أن الحقول ليست فارغة
    if($ADemail === '' || $ADpassword === '') {
        // رسالة خطأ للمستخدم إذا لم يدخل البريد أو كلمة السر
        echo '<script>alert("الرجاء إدخال البريد الإلكتروني وكلمة السر");</script>';
    } else {

        // استعلام التحقق من المدير في قاعدة البيانات
        $query = "SELECT * FROM admin WHERE EMAIL='$ADemail' AND password='$ADpassword'";
        $result = mysqli_query($conn, $query);

        if(mysqli_num_rows($result) == 1){
            // إذا كانت بيانات صحيحة → تخزين البريد في SESSION
            $_SESSION['EMAIL'] = $ADemail;

            // تخزين رسالة ترحيبية لعرضها في لوحة التحكم
            $_SESSION['msg'] = "مرحبا بك ايها المدير";

            // توجيه المستخدم إلى لوحة التحكم مباشرة
            header("Location: adminpanel.php");
            exit;

        } else {
            // إذا كانت البيانات خاطئة → توجيه المستخدم إلى المتجر
            header("Location: ../index.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>صفحة تسجيل الدخول</title>
</head>

<style>
/* تنسيق الصفحة */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Cairo', sans-serif;
}

.container {
    width: 400px;
    margin: 80px auto;
    padding: 30px;
    border-radius: 15px;
    background: #091060;
}

h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #ffffff;
}

form {
    display: flex;
    flex-direction: column;
    direction: rtl;
    color: #ffffff;
    font-size: 18px;
}

label {
    display: block;
    margin-bottom: 5px;
}

input[type="text"],
input[type="email"],
input[type="password"] {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 14px;
    cursor: pointer;
}

button {
    width: 100%;
    padding: 10px;
    background: #0095d9;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 18px;
    cursor: pointer;
}
</style>

<body>

<main>
    <div class="container">
        <h2>تسجيل الدخول</h2>
        <form action="admin.php" method="post">
            <label for="em">البريد الإلكتروني</label>
            <input type="email" name="email" id="em" placeholder="ادخل البريد الإلكتروني هنا">

            <label for="pass">الرقم السري</label>
            <input type="password" name="password" id="pass" placeholder="ادخل الرقم السري هنا">

            <button type="submit" name="add">تسجيل الدخول</button>
        </form>
    </div>
</main>

</body>
</html>
