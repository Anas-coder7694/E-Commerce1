<?php 
include 'dbconnect.php';
session_start();
session_destroy();
header("Location: login.php");

mysqli_query($conn,"DELETE FROM cart");
exit();

?>