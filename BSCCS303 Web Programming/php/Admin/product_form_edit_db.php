<?php

include("./connect/conncect.php");
include("./function/function.php");


$product_id  =  $_REQUEST["product_id"];
$product_type_name  =  $_REQUEST["product_name"];
$product_cost =  $_REQUEST["product_cost"];
$product_price  =  $_REQUEST["product_price"];
$product_amount  =  $_REQUEST["product_amount"];

echo "product_id  = $product_id <br> ";
echo "product_type_name  = $product_type_name <br> ";
echo "product_cost  = $product_cost <br> ";
echo "product_price  = $product_price <br> ";
echo "product_amount  = $product_amount <br> ";

//cheack  email in databae not dupplact  
$ck_mail = cheack_name_product($product_type_name, $conn);

if ($ck_mail > 0) {
    echo "<script>";
    echo "alert('มีการใช้ชื่อสินค้าตัวนี้ เเล้วครับ!');";
    echo "window.location='product_type.php?mode=edit'";
    echo "</script>";
} else {

    if ($product_type_name != "") {
        $sql = "UPDATE product SET product_name='$product_type_name',product_cost='$product_cost',product_price='$product_price',product_amount='$product_amount' WHERE  product_id = $product_id";
        
        $query = mysqli_query($conn, $sql);
        mysqli_close($conn);

        // login succeed z
        //  load  page 
        if ($query) {
            echo "<script>";
            echo "window.location='product.php'";
            echo "</script>";
            // loding fall  
            //  load  page index_admin.php 
        } else {
            echo "<script>";
            echo "alert('กรอกข้อมูลไม่ถูกต้อง');";
            echo "window.location='product.php?mode=edit'";
            echo "</script>";
        }
    } else {
        echo "<script>";
        echo "alert('กรุณากรอกข้อมูลให้ครบถ้วน');";
        echo "window.location='product_type.php?mode=edit'";
        echo "</script>";
    }
}
