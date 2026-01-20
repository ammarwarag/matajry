<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "sopping";

$conn = mysqli_connect($host, $username, $password, $dbname);
if (!$conn) {
      die("فشل الاتصال بقاعدة البيانات");
}
mysqli_set_charset($conn, "utf8");
?>

<!DOCTYPE html>
<html lang="ar">

<head>
      <meta charset="UTF-8">
      <title>صفحة المنتجات</title>
      <link rel="stylesheet" href="style.css?v=1.0">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
      
</head>

<body><br>

 
      <?php
// كود الحذف
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']); // حماية بسيطة

    $query = "DELETE FROM products WHERE id = $id";
    $delete = mysqli_query($conn, $query);

    if ($delete) {
        echo "<script>
            alert('تم حذف المنتج بنجاح');
            window.location.href='product.php';
        </script>";
        exit;
    }
}



?>


<button class="add_prodect2"><a href="addprodect.php">
                        إضافة منتج <i class="fa-solid fa-plus"></i>
                    </a></button>
    </div>


      <div class="prduct_comtainer">

    

            <table>
                  <tr>
                        <th>#</th>
                        <th>اسم المنتج</th>
                        <th>صورة المنتج</th>
                        <th>وصف المنتج</th>
                        <th>الاحجام المتوفرة</th>
                        <th>القسم</th>
                        <th>حالة التوفر</th>
                        <th>تعديل</th>
                        <th>حذف</th>
                  </tr>

                  <?php
                  $query = "SELECT * FROM products";
                  $result = mysqli_query($conn,$query);

                  while ($row = mysqli_fetch_assoc($result)) {
                  ?>
                        <tr>
                              <td><?php echo $row['id']; ?></td>
                              <td><?php echo $row['prodectname']; ?></td>

                              <td>
                                    <img src="../uploads/img//<?php echo $row['proimage']; ?>" width="50">
                              </td>

                              <td><?php echo $row['prodscription']; ?></td>
                              <td><?php echo $row['prozize']; ?></td>
                              <td><?php echo $row['prosection']; ?></td>
                              <td><?php echo $row['prounv']; ?></td>
 <td>
    <a href="addprodect.php?id=<?php echo $row['id']; ?>">
        <button class="update">تعديل</button>
    </a>
</td>


                              <td>
                                    <a href="product.php?delete=<?php echo $row['id']; ?>"
                                          onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                          <button class="delet">حذف</button>
                                    </a>
                              </td>
                        </tr>
                  <?php }

                  ?>

            </table>
      </div>

</body>

</html>