<?php


include("./connect/conncect.php");
include("./function/function.php");

$users_name = $_REQUEST['users_name'];
$users_email = $_REQUEST['users_email'];
$users_pass = base64_encode($_REQUEST['users_password']);

$ck_mail = dup_email($users_email, $conn);

echo  $ck_mail;
if ($ck_mail > 0) {
    echo "<script>";
    echo "alert('มีการใช้งานอีเมลนี้แล้ว กรุณากรอกใหม่');";
    echo "window.location='./index_admin.php?mode=='add'";
    echo "</script>";
} else {

    if ($users_name != "" && $users_email != "" && $users_pass != "") {
        $sql = "INSERT INTO users (user_id,user_name,user_email,user_pass,user_type) VALUES ('','$users_name','$users_email','$users_pass',0)";
        $query = mysqli_query($conn, $sql);
        mysqli_close($conn);

        if ($query) {
            echo "<script>";
            echo "window.location='login_form_add.php'";
            echo "</script>";
        } else {
            echo "<script>";
            echo "window.location='register_form_add.php'";
            echo "</script>";
        }
    } else {
        echo "<script>";
        echo "alert('กรุณากรอกข้อมูลให้ครบถ้วน');";
        echo "window.location='login_form_add.php'";
        echo "</script>";
    }
}
