<?php

include '../dbconnect.php';

if(isset($_GET['order_id'],$_GET['user_id'])){
    $order_id=$_GET['order_id'];
    $user_id=$_GET['user_id'];
    $sql_delete=  "DELETE FROM single_order WHERE id=$order_id ";
   
    mysqli_query($conn,$sql_delete);
    header("location:http://localhost/E-COMMERCE/admin/user_purchase.php?id=$user_id");
    
    
   
   
}

?>