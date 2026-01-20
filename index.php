<?php
include('file/header.php');
?>
<!--start  prodact section3 -->

<main>


<?php 

                $query = "SELECT * FROM products";
                  $result = mysqli_query($conn,$query);
                while($row=mysqli_fetch_assoc($result)){

               

?>
    <!--------------------------------------------------------------------------------------------------------------------------------------->

    <div class="prodact">
        <!--div-img -->
        <div class="prodact-img">
            <img src="uploads/img//<?php echo $row['proimage'] ;?>" alt=""><span class="uvavailable"></span> <a href=""></a>
        </div>
        <!--div-prodact-section -->
        <div class="prodact-section"><a href=""><?php echo $row['prosection'];?> </a></div>
        <!--div-prodact-name -->
        <div class="prodact-name"><a href="" > <?php echo $row['prodectname'];?> </a></div>
        <!--div-price -->
        <div class="prodact-price"><a href=""> <?php echo $row['proprice'];?> &nbsp; </a></div>
        <!--div-dscription -->
        <div class="prodact-dscription"><a href="details.php"><i class="fa-solid fa-eye"></i> عرض التفاصيل</a></div>


        <!--كمية 
             
             <div class="prodact-quantity">
                <button class="quantity-count-mins">-</button>
               <input type="number" id="quantity" name="" value="1" min="1" max="10">
                <button class="quantity-count-plus">+</button>
             </div><br>
              -->



        <!--add to cart button-->
        <div class="prodact-add-to-cart"><a href=""> <button class="add-to-cart-btn" type="submit" name=""> <i
                        class="fa-solid fa-shopping-cart"> </i> اضف الي السلة </button> </a></div>

    </div>
    <?php 
    
      }

    ?>

   
    <!--------------------------------------------------------------------------------------------------------------------------------------->


   
    <!--------------------------------------------------------------------------------------------------------------------------------------->
</main>


<?php
include('file/footer.php');
?>

<!--end  prodact section3 -->