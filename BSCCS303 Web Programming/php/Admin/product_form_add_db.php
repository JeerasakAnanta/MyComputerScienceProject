<?php
include("./connect/conncect.php");
include("./function/function.php");


$product_type_id =  $_POST['product_type_id'];
$product_type_name =  $_REQUEST['product_name'];
$product_cost =  $_REQUEST['product_cost'];
$product_price =  $_REQUEST['product_price'];
$product_amount =  $_REQUEST['product_amount'];
$product_image = (isset($_REQUEST['product_image']) ? $_REQUEST['product_image'] : "");
$proudct_name_uploade = $_FILES['product_image'];

// บันทึกรูปลง Server  

if ($proudct_name_uploade <> '') {
    $path = "image/";
    date_default_timezone_set('Asia/Bangkok');
    $date1 = date("Ymd_His");
    $randum  =  (mt_rand());

    $type = strrchr($_FILES['product_image']['name'], ".");
    $new_name  =  $randum . $date1 . $type;

    $path_copy =  $path . $new_name;

    //  move image  to  server  image  
    move_uploaded_file($_FILES['product_image']['tmp_name'], $path_copy);
}

//  TO-DO 
//  image to data base  = 

if ($product_type_name != "" or $product_cost != "" or  $product_price != "" or $product_amount != "") {
    $sql = "INSERT INTO product(product_id, product_type_id, product_name, product_cost, product_price, product_amount, product_image) VALUES ('','$product_type_id','$product_type_name','$product_cost','$product_price','$product_amount','$new_name')";
    // die($sql);
    $query = mysqli_query($conn, $sql);
    mysqli_close($conn);

    // add product to database is  succeed 
    //  load  page  add product 
    if ($query) {
        echo "<script>";
        echo "window.location='product.php'";
        echo "</script>";

        // add product to database is  Fall  
        //  load  page index_admin.php 
    } else {
        echo "<script>";
        echo "window.location='product.php?mode=add'";
        echo "</script>";
    }
}
//  when  not กรอบข้อมูลไม่ครบ 
else {

    echo "<script>";
    echo "alert('กรุณากรอกข้อมูลให้ครบถ้วน');";
    echo "window.location='product.php?mode=add'";
    echo "</script>";
}
