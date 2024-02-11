<?php


include("./connect/conncect.php");
include("./function/function.php");

$userId = $_REQUEST['users_id'];
$users_name = $_REQUEST['users_name'];
$users_email = $_REQUEST['users_email'];
$users_pass = base64_encode($_REQUEST['users_password']);



//cheack  email in databae not dupplact  
$ck_mail = dup_email($users_email, $conn);

if ($ck_mail > 0) {
    echo "<script>";
    echo "alert('มีการใช้งานอีเมลนี้แล้ว กรุณากรอกใหม่');";
    echo "window.location='./register_form_add.php'";
    echo "</script>";
} else {

    if ($users_name != "" && $users_email != "" && $users_pass != "") {
        $sql = "UPDATE  users SET user_name='$users_name', user_email = '$users_email' ,user_pass='$users_pass' WHERE user_id='$userId'";

        $query = mysqli_query($conn, $sql);
        mysqli_close($conn);

        // login succeed 
        //  load  page 
        if ($query) {
            echo "<script>";
            echo "window.location='index_admin.php'";
            echo "</script>";
            // loding fall  
            //  load  page index_admin.php 
        } else {
            echo "<script>";
            echo "window.location='index_admin.php?mode=edit'";
            echo "</script>";
        }
    } else {
        echo "<script>";
        echo "alert('กรุณากรอกข้อมูลให้ครบถ้วน');";
        echo "window.location='index_admin.php?mode=edit'";
        echo "</script>";
    }
}
