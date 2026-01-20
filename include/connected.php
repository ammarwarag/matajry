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