<?php


//  ตรวจสอบว่า emaill ไม้ได้มี อยู่ก่อนเเล้ว  ใน database  
//  return  number of row  
function dup_email($user_email, $conn)
{

    $sql  = "SELECT  user_email FROM users  WHERE user_email =  '$user_email' ";

    $query =  mysqli_query($conn, $sql);
    $row =  mysqli_num_rows($query);
    return $row;
}


//  cheack  name in database product type   
function cheack_name($product_name, $conn)
{
    $sql  =  " SELECT prodcut_type_name FROM product_type  WHERE  prodcut_type_name = '$product_name'";
    $query = mysqli_query($conn, $sql);
    $row = mysqli_num_rows($query);
    return  $row;
}

// cheack name of database name product  
// input product_name ,  conncention    
// return  number of coder
function cheack_name_product($product_name, $conn)
{
    $sql =  "SELECT product_type_name FROM product_type WHERE product_type_name ='$product_name'";
    $query  =  mysqli_query($conn, $sql);
    $row =  mysqli_num_rows($query);
    return $row;
}
