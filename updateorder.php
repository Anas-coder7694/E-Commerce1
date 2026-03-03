<?php
session_start();
include 'dbconnect.php';
if(isset($_SESSION['user_id'],$_GET['order_id'])){
    $user_id=$_SESSION['user_id'];
    $order_id=$_GET['order_id'];


$sql = "SELECT 
    users.id as user_id,
    single_order.id as order_id,
    products.id as product_id,
    users.name as uname,
    products.name as pname,
    single_order.total
FROM single_order
INNER JOIN users ON users.id = single_order.user_id
INNER JOIN products on products.id=single_order.product_id
WHERE single_order.id = $order_id";


// echo $sql;die;

 $result = mysqli_query($conn,$sql);
 $row =mysqli_fetch_assoc($result);
//    print_r($row) ;
//    die;

 $sql_product ="SELECT * FROM products ";
 $product_result =mysqli_query($conn,$sql_product);



}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>

        body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #ecf0f1;
}

/* Sidebar */
.dashboard_sidebar {
    width: 220px;
    height: 100vh;
    background: #2c3e50;
    padding: 20px 0;
    position: fixed;
    top: 0;
    left: 0;
    box-shadow: 2px 0 10px rgba(0,0,0,0.3);
}

.dashboard_sidebar h2 {
    color: white;
    text-align: center;
    margin-bottom: 25px;
    font-size: 22px;
}

.dashboard_sidebar ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.dashboard_sidebar ul li {
    margin: 10px 0;
}

.dashboard_sidebar ul li a {
    display: block;
    padding: 12px 20px;
    color: #ecf0f1;
    text-decoration: none;
    font-size: 15px;
    border-left: 4px solid transparent;
    transition: 0.3s ease;
}

.dashboard_sidebar ul li a:hover {
    background: #34495e;
    border-left: 4px solid #1abc9c;
    color: white;
}

/* Main Content */
.dashboard_main {
    margin-left: 220px; /* prevents sidebar overlap */
    padding: 30px;
    min-height: 100vh;
    box-sizing: border-box;
}

/* Form Styling */
.dashboard_main form {
    background: white;
    padding: 20px;
    width: 60%;
    border-radius: 8px;
    box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
    margin: 20px auto;
}

.dashboard_main input,
.dashboard_main select,
.dashboard_main textarea {
    width: 100%;
    padding: 10px 12px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 15px;
    box-sizing: border-box;
}

textarea {
    height: 120px;
    resize: none;
}

/* Buttons */
.dashboard_main button,
.dashboard_main input[type="submit"] {
    background: #1abc9c;
    border: none;
    padding: 12px 20px;
    color: white;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    font-weight: bold;
}

.dashboard_main button:hover,
.dashboard_main input[type="submit"]:hover {
    background: #17a387;
}


    </style>
</head>
<body>
    <form action="updateorderexecute.php?user_id=<?php echo  $row['user_id']?> &order_id=<?php echo  $row['order_id']?>" method="post">
        <h1>OrderID: <?php echo  $row['order_id']    ?></h1>
    <h1>User ID: <?php echo  $row['user_id']    ?></h1>
   
    <h1><?php echo  $row['uname']    ?></h1>
    <h1><?php echo  $row['pname']    ?></h1>

        

    <select name="product_id"  <?php while($products=mysqli_fetch_assoc($product_result)){ ?> >
        <option value="<?php echo  $products['id']  ?>"  <?=$products['id']==$row['product_id']?'selected':""?> >  <?php echo $products['name'] ?> </option>
        <?php }?>
    </select >
    <br>
    <label for="total">Total</label>
    <input name =total value=<?php echo  $row['total']    ?> >

    <input type="submit" name="update" value="update">
    </form>


</body>
</html>