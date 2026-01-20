<?php
session_start();
include('../include/connected.php');

if (isset($_POST['add_product'])) {

      $prodectname   = trim($_POST['prodectname']);
      $proprice      = trim($_POST['proprice']);
      $prosection    = trim($_POST['prosection']);
      $prodscription = trim($_POST['prodscription']);
      $prozize       = trim($_POST['prozize']);
      $prounv        = trim($_POST['prounv']);

      $proimage = $_FILES['proimage']['name'];
      $imageTmp = $_FILES['proimage']['tmp_name'];

      // التحقق من الحقول
      if (
            empty($prodectname) ||
            empty($proprice) ||
            empty($prosection) ||
            empty($prodscription) ||
            empty($prozize) ||
            empty($prounv) ||
            empty($proimage)
      ) {
            echo "<script>alert('الرجاء تعبئة جميع الحقول');</script>";
      } else {

            // مجلد رفع الصور
            $upload_dir = "../uploads/img/";
            if (!is_dir($upload_dir)) {
                  mkdir($upload_dir, 0777, true);
            }

            $image_name = time() . "_" . $proimage;
            move_uploaded_file($imageTmp, $upload_dir . $image_name);

            // إدخال المنتج
            $query = "
            INSERT INTO products 
            (prodectname, proimage, proprice, prosection, prodscription, prozize, prounv)
            VALUES
            ('$prodectname', '$image_name', '$proprice', '$prosection', '$prodscription', '$prozize', '$prounv')
        ";

            if (mysqli_query($conn, $query)) {
                  echo "<script>
                alert('تم إضافة المنتج بنجاح');
                window.location='addprodect.php';
            </script>";
                  exit;
            } else {
                  echo "<script>alert('حدث خطأ أثناء الإضافة: " . mysqli_error($conn) . "');</script>";
            }
      }
}
?>

<!DOCTYPE html>
<html lang="ar">

<head>
      <meta charset="UTF-8">
      <title>إضافة منتج</title>
      <link rel="stylesheet" href="style.css?v=1.0">
</head>

<body>

      <main class="admin-main">
            <div class="form_container">
                  <h1>إضافة منتج جديد</h1>

                  <form method="post" enctype="multipart/form-data">

                        <div class="input-group">
                              <label>اسم المنتج</label>
                              <input type="text" name="prodectname">
                        </div>

                        <div class="input-group">
                              <label>صورة المنتج</label>
                              <input type="file" name="proimage">
                        </div>

                        <div class="input-group">
                              <label>السعر</label>
                              <input type="text" name="proprice">
                        </div>

                        <div class="input-group">
                              <label>وصف المنتج</label>
                              <input type="text" name="prodscription">
                        </div>

                        <div class="input-group">
                              <label>الأحجام</label>
                              <input type="text" name="prozize">
                        </div>

                        <div class="input-group">
                              <label>القسم</label>
                              <select name="prosection" required>
                                    <option value="">-- اختر القسم --</option>
                                    <?php
                                    $sec = mysqli_query($conn, "SELECT * FROM section");

                                    if (!$sec) {
                                          echo '<option value="">حدث خطأ في قاعدة البيانات</option>';
                                    } else {
                                          if (mysqli_num_rows($sec) == 0) {
                                                echo '<option value="">لا توجد أقسام مضافة</option>';
                                          } else {
                                                while ($row = mysqli_fetch_assoc($sec)) {
                                                      // ضع هنا اسم العمود الصحيح في جدولك
                                                      $col_name = 'sectionname'; // <-- عدل إذا كان اسم العمود مختلف
                                                      echo '<option value="' . $row[$col_name] . '">' . $row[$col_name] . '</option>';
                                                }
                                          }
                                    }
                                    ?>
                              </select>
                        </div>

                        <div class="input-group">
                              <label>حالة التوفر</label>
                              <input type="text" name="prounv">
                        </div>

                        <button type="submit" name="add_product" class="submit-btn">
                              إضافة المنتج
                        </button>

                  </form>
            </div>
      </main>

</body>

</html>