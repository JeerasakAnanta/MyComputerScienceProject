<?php


include("./connect/conncect.php");
include("./function/function.php");

$product_type_name = $_REQUEST['product_type_name'];

//cheack  email in databae not dupplact  
$ck_mail = cheack_name_product($product_type_name, $conn);

if ($ck_mail > 0) {
    echo "<script>";
    echo "alert('มีการใช้ชื่อสินค้านี้เเล้ว');";
    // echo "window.location='product_type.php?mode=add";
    echo "</script>";
} else {

    if ($product_type_name != "") {
        $sql = "INSERT INTO product_type (product_type_name) VALUES ('$product_type_name')";
        // die($sql);
        $query = mysqli_query($conn, $sql);
        mysqli_close($conn);

        // login succeed 
        //  load  page 
        if ($query) {
            echo "<script>";
            echo "window.location='product_type.php?mode=manage'";
            echo "</script>";
            // loding fall  
            //  load  page index_admin.php 
        } else {
            echo "<script>";
            echo "window.location='product_type.php?mode=add'";
            echo "</script>";
        }
    } else {
        echo "<script>";
        echo "alert('กรุณากรอกข้อมูลให้ครบถ้วน');";
        echo "window.location='index_admin.php?mode=add'";
        echo "</script>";
    }
}
