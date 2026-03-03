<?php
session_start();
include 'dbconnect.php';
if(isset($_GET['product_id'])){
    $productID=$_GET['product_id'];
    $sql="SELECT * FROM products WHERE id=$productID";
    $result=mysqli_query($conn,$sql);
    $row= mysqli_fetch_assoc($result);
    // print_r($row);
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
    max-width: 300px;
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
    height: 400px;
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

    h2{
        color: #ccc;
    }
    
    .product{
        max-width: 90%;
    }
}

    </style>
</head>
<body>
     <img src="img/<?php echo $row['image']; ?>" alt="">
            <h2 ><?php echo $row['name']; ?></h2>
            <p><?php echo $row['description']; ?></p>
            <p>product quantity <?php echo $row['stock']; ?></p>
            <p>product price <?php echo $row['price']; ?></p>
            
           
            <?php if(isset($_SESSION['user_id'])){ ?>
           <a href="singleorder.php?user_id=<?php echo $_SESSION['user_id'];?>&product_id=<?php echo $row['id']; ?>& product_price=<?php echo $row['price']; ?>" >Buy Now</a>
            <?php }?>
            <?php if(!isset($_SESSION['user_id'])){ ?>
            <a href="login.php">Buy Now</a>
            <?php } ?>
    
</body>
</html>