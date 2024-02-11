<?php
session_start();
//  del all  
session_destroy();


//  load file  to index 
header('location:../index.php');
