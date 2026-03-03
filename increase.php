<?php 

session_start();


// print_r($_SESSION['Cart']);
if(isset($_GET['product_id'] ) && $_GET['action']=='plus'){
    
$product_id=$_GET['product_id'];

   

    // print_r($_SESSION['groupedCart']);
    foreach($_SESSION['Cart'] as $key=>$value){
    
       

        if($value['product_id']==$_GET['product_id']){
           
             $_SESSION['Cart'][$key]['quantity']+=1;
            
        }

    }
   header('Location:cart.php');
}

if(isset($_GET['product_id'] ) && $_GET['action']=='minus'){
    
$product_id=$_GET['product_id'];

   

    // print_r($_SESSION['groupedCart']);
    foreach($_SESSION['Cart'] as $key=>$value){
    
       

        if($value['product_id']==$_GET['product_id']){
            if($_SESSION['Cart'][$key]['quantity']>0){
                $_SESSION['Cart'][$key]['quantity']-=1;
            }
             
            
        }

    }
   header('Location:cart.php');
}


?>