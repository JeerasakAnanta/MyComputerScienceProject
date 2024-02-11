<?php


include("./connect/conncect.php");
include("./function/function.php");

$users_id = $_REQUEST['users_id'];
$users_name = $_REQUEST['users_name'];
$users_email = $_REQUEST['users_email'];
$users_pass = base64_encode($_REQUEST['users_password']);

$ck_mail = dup_email($users_email, $conn);

echo  $ck_mail;
if ($ck_mail > 0) {
    echo "<script>";
    echo "alert('มีการใช้งานอีเมลนี้แล้ว กรุณากรอกใหม่');";
    echo "window.location='./register_form_add.php'";
    echo "</script>";
} else {

    if ($users_name != "" && $users_email != "" && $users_pass != "") {
        $sql = "UPDATE users  set user_name ='$user_name' , user_email = '$users_email' , user_pass  = '$users_pass'  WHERE  user_id ='$users_id' ";
        $query = mysqli_query($conn, $sql);
        mysqli_close($conn);

        if ($query) {
            echo "<script>";
            echo "window.location='login_form_add.php'";
            echo "</script>";
        } else {
            echo "<script>";
            echo "window.location='index_admin.php?mode=add'";
            echo "</script>";
        }
    } else {
        echo "<script>";
        echo "alert('กรุณากรอกข้อมูลให้ครบถ้วน');";
        echo "window.location='index_admin.php?mode=add'";
        echo "</script>";
    }
}
