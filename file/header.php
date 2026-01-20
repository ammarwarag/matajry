
<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "sopping";

$conn = mysqli_connect($host, $username, $password, $dbname);
if( isset($conn)){
    // echo "Connected Successfully";
    echo "تم الاتصال بنجاع بقاعدة البيانات";
}

else {
    echo "لم يتم الاتصال  بقاعدة البيانات: " ;
}

?>


<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الصقحة الرئيسية </title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=1.2">

</head>

<body>

    <header>
        <!--stsrt logo-->
        <div class="logo">

            <h2>sopping</h2>
            <img src="img/logo.png" alt="Logo">

        </div>
        <!--end logo-->



        <!--------------------------------------------------------------------------------------------------------------------------------------->


        <!--stsrt sesrch-->

        <div class="search">
            <div class="cearch_bar">
                <form action="" method="get">
                    <input type="text" class="search_input" name="" placeholder="ابحث هنا ...">
                    <button type="submit" class="search_btn" name="search_btn">بحث</button>
                </form>

            </div>
        </div>
        <!--end sesrch-->





        <!--------------------------------------------------------------------------------------------------------------------------------------->




    </header>



    <!--stsrt social igon-->

    <nav>
        <div class="social">
            <ul>
                <li><a href="" target="_blank"><i class="fa-brands fa-facebook"></i></a></li>
                <li><a href="" target="_blank"><i class="fa-brands fa-facebook-messenger"></i></a></li>
                <li><a href="" target="_blank"><i class="fa-brands fa-square-instagram"></i></a></li>
                <li><a href="" target="_blank"><i class="fa-brands fa-whatsapp"></i></a></li>

            </ul>
        </div>
        <!--End social igon-->




        <!--Start section -->
        <div class="section">

           <ul>
    <li><a href="index.html">الصفحة الرئيسية</a></li>

    <?php
    $query = "SELECT * FROM section";
    $result = mysqli_query($conn, $query);

    while ($row = mysqli_fetch_assoc($result)) {
    ?>
        <li>
            <a href="#">
                <?php echo $row['sectionname']; ?>
            </a>
        </li>
    <?php
    }
    ?>
</ul>

        </div>
        <!--End section -->

    </nav>

    <!--------------------------------------------------------------------------------------------------------------------------------------->


    <!--start  last_post section2 -->
    <div class="last_post">
        <h4>مضاف حديثا</h4>

        <ul>
<?php 

                $query = "SELECT * FROM products ORDER BY ID DESC LIMIT 4 ";//هذا السطر يحدد كم عدد لعرض صور المنتجات حديثا فوق الهيدر
                  $result = mysqli_query($conn,$query);
                while($row=mysqli_fetch_assoc($result)){

               

?>
            <li>

                <a href="">
                    <span class="span-img">
                        <img src="uploads/img//<?php echo $row['proimage']; ?>" alt="">
                    </span>
                </a>

            </li>

            <?php 
                }
            ?>
        </ul>


        <!--start cart  and signup user-->
        <div class="cart">

            <ul>
                <li>
                    <a href="signup.php"><i class="fa-solid fa-user"></i> </a>
                </li>

                <li class="cart-icon">
                    <a href="cart.php"><i class="fa-solid fa-shopping-cart"></i> </a>
                    <span class="cart-acount">1</span>
                </li>
            </ul>
        </div>
        <!--end cart  and signup user-->

    </div>
    <!--end  last_post section2 -->