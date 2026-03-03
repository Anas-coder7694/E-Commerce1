<?php 
session_start();
include 'dbconnect.php';

//For display
		$product_id=$_GET['product_id'];
		$sql_product_category = "SELECT * from products WHERE id ='$product_id' ";
    	$result_product_category = mysqli_query($conn,$sql_product_category);
		$row_product_category=mysqli_fetch_assoc($result_product_category);



	
	if(isset($_SESSION['user_id'])){
	if(isset($_GET['user_id'],$_GET['product_id'],$_GET['product_price'])){
		$user_id=$_GET['user_id'];
		$product_id=$_GET['product_id'];
		$total =$_GET['product_price'];
		$sql= "INSERT INTO single_order(user_id,product_id,total) VALUES ('$user_id','$product_id','$total')";

		$result = mysqli_query($conn,$sql);
		if($result){

			$sql_update_stock = "UPDATE products SET stock =stock-1 WHERE id='$product_id' ";
			$result_stock = mysqli_query($conn,$sql_update_stock);
			if(!$result_stock){
				echo "Erro!:{$conn->error}";
			}

			$order_id = mysqli_insert_id($conn);

			$payment_method = "cashon";
			$sql_payment = "INSERT INTO payments(order_id,user_id,total_amount,payment_method) VALUES('$order_id','$user_id',$total,'$payment_method')";
			$result_payment =mysqli_query($conn,$sql_payment);
			if(!$result_payment){
				echo "Error!: {$conn->error}";
			}
			echo "Order Added Successfully";?>
			
			<a href="index.php">Shop More</a>
			<?php
		}
		else{
			echo "Error:{$conn->error}";
		}

	}
}
else{
	header("Location: index.php");
}



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        
    *{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body{
    overflow-x: hidden;
    font-family: Arial, sans-serif;
}

/* Header */
.header{
    position: fixed;
    top: 0;
    width: 100%;
    background-color: gray;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 30px;
    z-index: 1000;
}

.header ul li{
    list-style: none;
    display: inline-block;
    margin-right: 30px;
}

.header a{
    text-decoration: none;
    color: white;
    font-size: 16px;
}

/* Main Section */
.main{
    margin-top: 120px;
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
    padding: 20px;
}

.product{
    border: 1px solid #ccc;
    width: 500px;
	height:500px;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
    background: #f8f8f8;
    transition: 0.3s;
}

.product:hover{
    box-shadow: 0 0 10px rgba(0,0,0,0.2);
}

.product img{
    width: 400px;
    height: 350px;
    background: #ddd;
    border-radius: 10px;
    margin-bottom: 10px;
}

.product a{
    display: inline-block;
    text-decoration: none;
    color: black;
    background-color: greenyellow;
    padding: 10px 15px;
    border-radius: 5px;
    margin-top: 10px;
}

/* Footer */
.footer{
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: gray;
    position: fixed;
    bottom: 0;
    padding: 15px;
    width: 100%;
    color: white;
    font-size: 14px;
}

/* Mobile Responsive */
@media (max-width: 400px){
    .header{
        flex-direction: column;
        text-align: center;
    }

    .header ul li{
        margin-right: 10px;
    }

    .footer{
        flex-direction: column;
        text-align: center;
        background-color: lightblue;
    }

    .product{
        max-width: 90%;
    }
}

    </style>
</head>
<body>
   <?php
   		$sql_product_category = "SELECT * from products WHERE id ='$product_id' ";
    	$result_product_category = mysqli_query($conn,$sql_product_category);
		$row_product_category=mysqli_fetch_assoc($result_product_category);
   ?>


   <main class="main">

    
    

    

        <div class="product">
            <img src="img/<?php echo $row_product_category['image']; ?>" alt="">
            <h2><?php echo $row_product_category['name']; ?></h2>
            <p><?php echo $row_product_category['description']; ?></p>
            <p>product quantity <?php echo $row_product_category['stock']; ?></p>
            <p>product price <?php echo $row_product_category['price']; ?></p>
			
        </div>



        
   </main>


    <footer class="footer">
        <p>copyright@: webtech knowledge</p>
    </footer>
</body>
</html>