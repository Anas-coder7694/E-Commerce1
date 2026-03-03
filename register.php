<?php 
include "dbconnect.php";
if(isset($_POST['btnsubmit'])){
    $name =$_POST['name'];
    $email =$_POST['email'];
    $password =$_POST['password'];
    $phone =$_POST['phone'];
    $address=$_POST['address'];
    $role="user";

    $sql ="INSERT into users  (name,email,password,phone,address,role) 
    VALUES('$name','$email','$password','$phone','$address','$role') ";
    $result=mysqli_query($conn,$sql);
    if(!$result){
        echo "Error!:{$conn->error}";
    }
    else{
        echo "Registered Successfully";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 20px;
            text-align: center; /* Center shop link */
        }

        .shoplink{
            display: inline-block;
            text-decoration: none;
            background-color: lightgreen;
            padding: 10px 20px;
            border-radius: 5px;
            color: black;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .register{
            max-width: 350px;
            margin: 0 auto;
            background: white;
            padding: 30px; /* Increased padding */
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: left; /* Reset to normal so form text aligns left */
        }

        .register form input,
        .register form textarea{
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        .register input[type="submit"]{
            background: #28a745;
            color: white;
            cursor: pointer;
            font-weight: bold;
            border: none;
        }

        .register input[type="submit"]:hover{
            background: #218838;
        }
    </style>
</head>
<body>

<a class="shoplink" href="index.php">Shop</a>

<div class="register">
    <form action="register.php" method="post">
        <input type="text" name="name" placeholder="Enter your name">
        <input type="email" name="email" placeholder="Enter your email">
        <input type="password" name="password" placeholder="Enter your password">
        <input type="text" name="phone" placeholder="Enter your phone number">
        <textarea name="address" placeholder="Enter your Address"></textarea>
        <input type="submit" name="btnsubmit" value="Sign Up">
    </form>
</div>

</body>
</html>
