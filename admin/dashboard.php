<?php
session_start();
include "../dbconnect.php";


if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

if ($_SESSION['user_role'] !== "admin") {
    header("Location: ../dashboard.php");
    exit;
}


// $sql = "
//     SELECT 
//         users.name,
//        sum( single_order_item.total) as total
//     FROM users
//     INNER JOIN single_order_item 
//         ON users.id = single_order_item.user_id
//         GROUP BY users.name;
    
// ";

// $result = mysqli_query($conn, $sql);


// $dataPoints = [];

// if ($result) {
//     while ($row = mysqli_fetch_assoc($result)) {
//         $dataPoints[] = [
//             "label" => $row['name'],
//             "y"     => (int)$row['total']
//         ];
//     }
// }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

<style>
body{
    margin:0;
    font-family:Arial,sans-serif;
    background:#ecf0f1;
}
.dashboard_sidebar{
    width:220px;
    height:100vh;
    background:#2c3e50;
    padding:20px 0;
    position:fixed;
}
.dashboard_sidebar h2{
    color:white;
    text-align:center;
}
.dashboard_sidebar ul{
    list-style:none;
    padding:0;
}
.dashboard_sidebar ul li a{
    display:block;
    padding:12px 20px;
    color:#ecf0f1;
    text-decoration:none;
}
.dashboard_sidebar ul li a:hover{
    background:#34495e;
}
.dashboard_main{
    margin-left:220px;
    padding:30px;
}
</style>

<script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
<script>
window.onload = function () {

    var chart = new CanvasJS.Chart("chartContainer", {
        animationEnabled: true,
        title:{
            text: "User Revenue"
        },
        axisY:{
            title: "Total Amount",
            includeZero: true
        },
        data: [{
            type: "bar",
            dataPoints: <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK); ?>
        }]
    });

    chart.render();
}
</script>
</head>

<body>

<div class="dashboard_sidebar">
    <h2>Dashboard</h2>
    <ul>
        <li><a href="addproduct.php">Add Products</a></li>
        <li><a href="vieworders.php">View Orders</a></li>
        <li><a href="../logout.php">Logout</a></li>
    </ul>
</div>

<div class="dashboard_main">
    <div id="chartContainer" style="height:370px;width:100%;"></div>
</div>

</body>
</html>
