<?php

include("./connect/conncect.php");

$id  = $_REQUEST['id'];

$sql = "DELETE FROM product_type WHERE product_type_id  = '$id'";
$query =  mysqli_query($conn, $sql) or die("Error  in query  : $sql");

if ($query) {
    echo "<script>";
    echo "alert('ลบได้เเล้ว');";
    echo "window.location='product_type.php?mode=manage'";
    echo "</script>";
} else {
    echo "<script>";
    echo "alert('ไม่สามารถ ลบได้ ');";
    echo "window.location='./register_form_add.php'";
    echo "</script>";
}
