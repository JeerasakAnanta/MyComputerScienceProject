<?php
error_reporting(error_reporting() & ~E_NOTICE);

$servername = "localhost";
$username = "root";
$password = "";
$database  = "nshop";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
} else {
//     echo "OK <br> ";
//     echo "Connected successfully :) ";
}


// test select  from database  
// $sql = "SELECT  user_name FROM  users";
// $query = mysqli_query($conn, $sql);

// $row  =  mysqli_num_rows($query);
// echo $row;
// echo "<br>";
// $sql =  "SELECT * FROM users";
// $result = mysqli_query($conn,  $sql);

// // 
// if ($result->num_rows > 0) {
//     // output data of each row
//     while ($row = $result->fetch_assoc()) {
//         echo "id: " . $row["user_name"];
//         echo "user_email = ".  $row["user_email"];
//     }
// } else {
//     echo "0 results";
// }
