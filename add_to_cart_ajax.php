<?php
session_start();
include 'dbconnect.php';
$total = 0;
// $var='sfsf';
// echo $var['sfsf']; die;
$var = 1;
// print_r($_GET);

if (isset($_POST['product_id'], $_POST['product_price'])) {

    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        $username = mysqli_fetch_assoc(mysqli_query($conn, "SELECT name FROM users WHERE id='$user_id'"));
        $username = $username['name'];
    } else {
        $user_id = 'logged out';
    }


    $product_id = $_POST['product_id'];
    $product_price = $_POST['product_price'];

    

    // Updating stock after purchase
    $update_query = "UPDATE products SET stock=stock-1 WHERE id='$product_id'";
    mysqli_query($conn, query: $update_query);



    $product_name_query = "SELECT name FROM products WHERE id='$product_id' ";
    $product_name = mysqli_query($conn, $product_name_query);
    $product_name = mysqli_fetch_assoc($product_name);
    $product_name = $product_name['name'];
    $new_item = ['user_id' => $user_id, 'product_name' => $product_name, 'product_id' => $product_id, 'product_price' => $product_price, 'quantity' => 1];

    $quantity = 0;

    $found = false; //flag

    
    if (isset($_SESSION['Cart'])) {
        foreach ($_SESSION['Cart'] as $key => $value) {
            if ($value['product_id'] == $product_id) {
                $_SESSION['Cart'][$key]['quantity'] += 1;
                $_SESSION['CartCount']+=1;
                $found = true;
                break;
            }
        }
       // header("Location:index");
    }
    if (!$found) {
        $_SESSION['Cart'][] = $new_item;
        $_SESSION['CartCount']+=1;
        //header("Location:index");
    }
   
//    foreach($_SESSION['Cart'] as $key=>$value){

//     $_SESSION['CartCount']+=$value['quantity'];

//    }
}

echo json_encode(['status'=>'success','data'=>$_SESSION,'cartCount' => $_SESSION['CartCount']]);
