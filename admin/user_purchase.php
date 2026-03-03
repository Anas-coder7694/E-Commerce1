<?php 
include'../dbconnect.php';
if(isset($_GET['id'])){
 $user_id=$_GET['id'];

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
WHERE single_order.user_id = $user_id";


// echo $sql;die;

 $result = mysqli_query($conn,$sql);

}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Display Item</title>
	<style>
        body {
            font-family: Arial, sans-serif;
            background: #ecf0f1;
            padding: 20px;
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 12px rgba(0,0,0,0.1);
        }

        thead {
            background: #2c3e50;
            color: white;
        }

        thead th {
            padding: 12px 15px;
            text-align: left;
            font-size: 15px;
        }

        tbody tr {
            border-bottom: 1px solid #ddd;
        }

        tbody tr:hover {
            background: #f5f7f7;
        }

        tbody td {
            padding: 12px 15px;
            font-size: 14px;
        }

        img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        /* Buttons */
        .update, .delete {
            padding: 8px 14px;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .update {
            background: #3498db;
        }
        .update:hover {
            background: #2980b9;
        }

        .delete {
            background: #e74c3c;
        }
        .delete:hover {
            background: #c0392b;
        }

    </style>


</head>
<body>
<h1>USER PURCHASE DETAIL</h1>

<table>
   
    <h1></h1>
	<thead>
        <th>Order ID</th>
		<th>Name</th>
		
		<th>Product Name</th>
		<th>Product ID</th>
        <th>Total</th>
        <th>Action</th>
		<th>Action</th>
		

		
	</thead>


	<?php while($row =mysqli_fetch_assoc($result)){  ?>

    <tbody >
       
        <td><?php echo $row['order_id'] ?></td>
		<td><?php echo $row['uname'] ?></td>
		<td><?php echo $row['pname']; ?></td>
		<td><?php echo $row['product_id']; ?></td>
		<td><?php echo $row['total']; ?></td> 
        <td><a class="update" href="userpurchasedeatils.php?product_id=<?php echo $row['product_id']?>&user_id=<?php echo $row['user_id']?>&order_id=<?php echo $row['order_id']?>">Update</a></td>
        <!-- <td><a class="update" href="userpurchasedeatils.php?user_id=<?php echo $row['user_id']?>">Update</a></td> -->
		<td>

    <a class="delete" href="deleteorder.php?order_id=<?php echo $row['order_id']?>&user_id=<?php echo $row['user_id']?>" onclick="return confirm('Are you sure?')">Delete</a>

         
    
    </td>
		
		
	</tbody>
	<?php } ?>
</table>
</body>
</html>