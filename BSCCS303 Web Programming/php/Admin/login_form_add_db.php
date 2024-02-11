<?php
//  * ql  to  database   tow par  
//  user_emain 
// @user_ password

//  include conncention database 
include("./connect/conncect.php");

//  setup   request  user_email and password   from  file login_from_add .php 
$email  =  $_REQUEST['user_email'];
$password = base64_encode($_REQUEST['user_password']);    // endcode  password to cheacking to s 


// select  data  from  database  into  sql  
$sql =  "SELECT * FROM users  WHERE user_email='$email' AND user_pass='$password' ";

$query =  mysqli_query($conn, $sql);

$reseutl  = mysqli_fetch_array($query);

$row = mysqli_num_rows($query);

// display  1 if  user_email and user_password in  table users 
// display  0  if not in  table users
echo  " $row";


$_SESSION['user_id'] = $reseutl['$user_id'];
$_SESSION['user_name'] = $reseutl['$user_name'];
$_SESSION['user_type'] = $reseutl['$user_type'];
