<?php 
include'../dbconnect.php';
//$_GET['product_id'],,,$_GET['order_id']







if (isset($_GET['product_id'],$_GET['user_id'],$_GET['order_id'])) {
   
        $product_id=$_GET['product_id'];
        $user_id=$_GET['user_id'];
        $order_id=$_GET['order_id'];
        

        $sql_select="SELECT 
        
        single_order.id as order_id,
        users.name as user_name,
        products.name as product_name,
        products.id as product_id,
        single_order.total as total
    FROM single_order
    INNER JOIN users ON users.id = single_order.user_id
    INNER JOIN products on products.id=single_order.product_id
    WHERE single_order.user_id = $user_id  AND single_order.id=$order_id";

    $result=mysqli_query($conn,$sql_select);
    $row=mysqli_fetch_assoc($result);

    
    
}



if(isset($_POST['update'])){
$u_name=$_POST['user_name'];

$p_id=$_POST['product_id'];
$total=$_POST['total'];


 $sql_update = "UPDATE 
         single_order
   
    SET 
    
    single_order.product_id=$p_id,
    single_order.total=$total
    WHERE single_order.id = $order_id ";
    mysqli_query($conn,$sql_update);
   
  

    // echo "Updated";
    // header()
    header("Location:http://localhost/E-COMMERCE/admin/user_purchase.php?id=$user_id");
    
}


$sql_options=  " SELECT * FROM products";
$result_options=mysqli_query($conn,$sql_options);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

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
   
  
    <!-- Main Section --> 
    <div class="dashboard_main">
        <h1>ORDER ID:<?php echo $_GET['order_id']; ?></h1>
        <form action=""  method="post" enctype="multipart/form-data">

   

    

    <input type="text" name="user_name" 
           value="<?php echo $row['user_name']; ?>">



    <select name="product_id" <?php while($options=mysqli_fetch_assoc($result_options)){ ?>>
        <option value="<?php echo $options['id'] ?>" <?=$options['id']==$_GET['product_id']?'selected':""?> > <?php echo $options['name'] ?> </option>
        <?php } ?>
    </select>
    
    
    <input type="number" name="total" 
           value="<?php echo $row['total']; ?>">
   
   

    <input type="submit" name="update" value="Update">
</form>

    </div>

</body>
</html>
