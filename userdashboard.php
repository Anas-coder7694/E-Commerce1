<?php 
session_start();
include 'dbconnect.php';
if(isset($_SESSION['user_id'])){
    $user_id =$_SESSION['user_id'];
    if($_SESSION['user_role']=="user"){

    }
    else{
        header("Location: userdashboard.php");
    }
}
else{
    header("Location: ../index.php");
}

            $sql_for_username="SELECT * FROM users WHERE id ='$user_id'";

            $result_user=mysqli_query($conn,$sql_for_username);
            $USERNAMEfetch=mysqli_fetch_assoc($result_user);
            $USERNAME=$USERNAMEfetch['name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>

        body{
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
            box-shadow: 2px 0 10px rgba(0,0,0,0.2);
        }

        .dashboard_sidebar h2 {
            color: white;
            text-align: center;
            margin-bottom: 20px;
            font-size: 22px;
            letter-spacing: 1px;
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

        .dashboard_sidebar ul li a.active {
            background: #1abc9c;
            color: white;
            border-left: 4px solid white;
        }

        /* MAIN CONTENT */
        .dashboard_main {
            margin-left: 220px; /* important fix */
            padding: 30px;
        }

        .dashboard_main p{
            font-size: 16px;
            line-height: 1.6;
        }

    </style>
</head>

<body>

    <div class="dashboard_sidebar">
        <h2>Dashboard</h2>
        <ul>
            <li><a href="index.php">View Products</a></li>
            <li><a href="myorders.php">View Orders</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="dashboard_main">
        <h1>Welcome, <?php echo $USERNAME ?></h1>
        <p>
        Lorem ipsum dolor sit amet consectetur adipisicing elit.
        Aperiam molestiae deleniti sunt culpa sequi numquam aut officiis veritatis architecto adipisci.
        </p>
    </div>

</body>
</html>
