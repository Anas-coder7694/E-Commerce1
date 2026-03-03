<?php
include 'dbconnect.php';
if(isset($_GET['order_id'])){
$orderid=$_GET['order_id'];
$sql ="DELETE FROM single_order WHERE id=$orderid";
mysqli_query($conn,$sql);
    header('Location:myorders.php');
}


?>