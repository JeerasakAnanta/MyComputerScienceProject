<?php

include("./connect/conncect.php");

$id  = $_REQUEST['id'];

$sql = "SELECT product_image FROM product WHERE product_id  = '$id'";

$query =  mysqli_query($conn, $sql) or die("Error  in query  : $sql");

$row = mysqli_fetch_array($query);

$filePath = "./image/" . $row['product_image'];

if (file_exists($filePath)) {
    // Delete the file
    if (unlink($filePath)) {
        echo 'Image deleted successfully.';
    } else {
        echo 'Unable to delete the image.';
    }
} else {
    echo 'The image file does not exist.';
}

//  
$sql = "DELETE FROM product WHERE product_id  = '$id'";
$query =  mysqli_query($conn, $sql) or die("Error  in query  : $sql");

if ($query) {
    echo "<script>";
    echo "alert('ลบได้เเล้ว');";
    echo "window.location='product.php'";
    echo "</script>";
} else {
    echo "<script>";
    echo "alert('ไม่สามารถ ลบได้ ');";
    echo "window.location='product.php'";
    echo "</script>";
}   
