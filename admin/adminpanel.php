<?php
session_start();
include('../include/connected.php');

/* =========================
   إضافة قسم
   ========================= */
if (isset($_POST['secadd'])) {

    $sectionname = trim($_POST['sectionname']);

    if (empty($sectionname)) {
        $_SESSION['error'] = "الرجاء ملء حقل اسم القسم";
    } elseif (strlen($sectionname) > 50) {
        $_SESSION['error'] = "اسم القسم طويل جداً";
    } else {
        $stmt = $conn->prepare("INSERT INTO section (sectionname) VALUES (?)");
        $stmt->bind_param("s", $sectionname);

        if ($stmt->execute()) {
            $_SESSION['success'] = "تم إضافة القسم بنجاح";
        } else {
            $_SESSION['error'] = "حدث خطأ أثناء الإضافة";
        }
    }

    header("Location: adminpanel.php");
    exit();
}

/* =========================
   حذف قسم
   ========================= */
/* =========================
   حذف قسم واحد
   ========================= */
if (isset($_GET['delete'])) {

    // تحويل القيمة إلى رقم صحيح
    $id = intval($_GET['delete']);

    // تحضير الاستعلام
    $stmt = $conn->prepare("DELETE FROM section WHERE id = ?");
    $stmt->bind_param("i", $id);

    // تنفيذ الحذف
    if ($stmt->execute()) {
        $_SESSION['success'] = "تم حذف القسم بنجاح";
    } else {
        $_SESSION['error'] = "فشل حذف القسم";
    }

    // إعادة التوجيه لمنع التكرار
    header("Location: adminpanel.php");
    exit();
}



/* =========================
   تحديث قسم
   ========================= */
if (isset($_POST['update'])) {

    $id = intval($_POST['id']);
    $sectionname = trim($_POST['sectionname']);

    if (empty($sectionname)) {
        $_SESSION['error'] = "اسم القسم لا يمكن أن يكون فارغاً";
    } else {
        $stmt = $conn->prepare("UPDATE section SET sectionname=? WHERE id=?");
        $stmt->bind_param("si", $sectionname, $id);

        if ($stmt->execute()) {
            $_SESSION['success'] = "تم تعديل القسم بنجاح";
        } else {
            $_SESSION['error'] = "فشل التعديل";
        }
    }

    header("Location: adminpanel.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=1.0">
</head>

<body>

    <?php
    if (!isset($_SESSION['EMAIL'])) {
        header("Location: ../index.php");
        exit();
    }
    ?>

    <div class="sidebar_container">

        <!-- ===== Sidebar ===== -->
        <div class="sidebar">
            <h1>لوحة تحكم الإدارة</h1>
            <ul>
                <li><a href="../index.php" target="_blank">الصفحة الرئيسية <i class="fas fa-home"></i></a></li>
                <li><a href="product.php" target="_blank">صفحة المنتجات <i class="fas fa-box"></i></a></li>
                <li>
                    <a href="addprodect.php">
                        إضافة المنتجات <i class="fa-solid fa-plus"></i>
                    </a>
                </li>

                <li><a href="../index.php" target="_blank">معلومات الأعضاء <i class="fas fa-users"></i></a></li>
                <li><a href="../index.php" target="_blank">طلبات الزبائن <i class="fas fa-shopping-cart"></i></a></li>
                <li><a href="admin.php" class="logout">تسجيل الخروج <i class="fas fa-sign-out-alt"></i></a></li>
            </ul>
        </div>

        <!-- ===== Content ===== -->
        <div class="content_sec">

            <!-- ===== الرسائل ===== -->
            <?php
            if (isset($_SESSION['success'])) {
                echo '<div class="success">' . $_SESSION['success'] . '</div>';
                unset($_SESSION['success']);
            }
            if (isset($_SESSION['error'])) {
                echo '<div class="error">' . $_SESSION['error'] . '</div>';
                unset($_SESSION['error']);
            }
            ?>

            <!-- ===== نموذج الإضافة / التعديل ===== -->
            <?php
            if (isset($_GET['edit'])) {
                $id = intval($_GET['edit']);
                $result = mysqli_query($conn, "SELECT * FROM section WHERE id=$id");
                $editRow = mysqli_fetch_assoc($result);
            ?>
                <form method="post">
                    <input type="hidden" name="id" value="<?= $editRow['id']; ?>">
                    <label>تعديل اسم القسم</label>
                    <input type="text" name="sectionname" value="<?= $editRow['sectionname']; ?>">
                    <br>
                    <button class="add" type="submit" name="update">تحديث</button>
                </form>
               

            <?php }
            
            
            else { ?>
                <form method="post">
                    <label>إضافة قسم جديد</label>
                    <input type="text" name="sectionname">
                    <br>
                    <button class="add" type="submit" name="secadd">إضافة</button>
                </form>
            <?php } ?>

            <br>

            <!-- ===== Table ===== -->
            <table>
                <tr>
                    <th>#</th>
                    <th>اسم القسم</th>
                    <th>تعديل</th>
                    <th>حذف</th>
                </tr>

                <?php
                $result = mysqli_query($conn, "SELECT * FROM section");
                while ($row = mysqli_fetch_assoc($result)) {
                ?>
                    <tr>
                        <td><?= $row['id']; ?></td>
                        <td><?= $row['sectionname']; ?></td>
                        <td>
                            <a href="adminpanel.php?edit=<?= $row['id']; ?>" class="edit">تعديل</a>
                        </td>
                        <td>
                            <a href="adminpanel.php?delete=<?= $row['id']; ?>"
                                class="delet"
                                onclick="return confirm('هل أنت متأكد من الحذف؟');">
                                حذف
                            </a>
                        </td>
                    </tr>

                <?php

                }

                ?>


            </table>

        </div>
    </div>






</body>

</html>