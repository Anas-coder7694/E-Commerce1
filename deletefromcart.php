<?php 

session_start();


// print_r($_SESSION['Cart']);
if(isset($_GET['product_id'] ) ){
    
$product_id=$_GET['product_id'];

   

    // print_r($_SESSION['groupedCart']);
    foreach($_SESSION['Cart'] as $key=>$value){
    
       

        if($value['product_id']==$_GET['product_id']){
           
        unset($_SESSION['Cart'][$key]);
            
        }

    }
   
}
header('Location:cart.php');

?>