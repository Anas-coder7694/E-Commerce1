<?php
include 'dbconnect.php';
if($_GET['order_id']){
    if(isset($_POST['update'])){
        $product_id=$_POST['product_id'];
        $order_id=$_GET['order_id'];
        $total=$_POST['total'];
        $update_query="UPDATE single_order_item SET product_id='$product_id',total='$total'
         WHERE id='$order_id'";
        
        mysqli_query($conn,$update_query);
        header('Location:myorders.php');
    }
}

?>