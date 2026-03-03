<?php 
session_start();
include 'dbconnect.php';
$user_id=$_SESSION['user_id'];
    if(isset($_GET['id'])){
        $id=$_GET['id'];
    $sql ="DELETE FROM cart WHERE id ='$id'";
    mysqli_query($conn,$sql);
    echo "ENTRY DELETED";
    }
    header("Location:cart.php?user_id='$user_id'");
?>