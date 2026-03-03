<?php 
include "dbconnect.php";
session_start();

if(isset($_POST['lnSubmit'])){
    $email=$_POST['email'];
    $password=$_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email' AND password ='$password'";
    $result = mysqli_query($conn,$query);

    if ($result->num_rows > 0) {
        $row = mysqli_fetch_assoc($result);

       

        $_SESSION['user_id']=$row['id'];
        $_SESSION['user_name']=$row['name'];
        $_SESSION['user_role']=$row['role'];
        $_SESSION['email']=$row['email'];
        $_SESSION['phone']=$row['phone'];
        $_SESSION['address']=$row['address'];

        if($_SESSION['user_role']=='admin'){
            header('Location:admin/dashboard.php');
            
        }else{
            header('Location:userdashboard.php'); 
        }
        exit();
    } else {
        echo "Email not registered...Please sign up first!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 20px;
            text-align: center;
        }

        .register{
            max-width: 350px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: left;
        }

        .register input{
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

    <div class="register">
        <h2>Login</h2>
        <form action="login.php" method="post">
            <input type="text" name="email" placeholder="Enter your email">
            <input type="password" name="password" placeholder="Enter Password">
            <input type="submit" name="lnSubmit" value="Login">
        </form>
    </div>

</body>
</html>
