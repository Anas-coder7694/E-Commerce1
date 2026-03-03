<?php 
session_start();
include 'dbconnect.php';
if(isset($_SESSION['user_id'])){
   $user_id=$_SESSION['user_id'];
    
    if($_SESSION['user_role']=='user'){

            
            
         	$sql = "SELECT      s.id,
                                u.name AS user_name,
                                p.name AS product_name,
                                s.quantity,
                                s.price,
                                s.total
                            FROM single_order_item AS s
                            INNER JOIN users AS u
                                ON u.id = s.user_id
                            INNER JOIN products AS p
                                ON p.id = s.product_id
                                
                            WHERE u.id='$user_id'";
            

            $sql_for_username="SELECT * FROM users WHERE id ='$user_id'";

            $result_user=mysqli_query($conn,$sql_for_username);
            $USERNAMEfetch=mysqli_fetch_assoc($result_user);
            $USERNAME=$USERNAMEfetch['name'];

    		$result = mysqli_query($conn,$sql);
            
                

    }
    else{
        echo "Go for user Dashboard";
    }
}
else{
    header("Location:../index.php");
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
    <h1><?php echo "HELLO :".$USERNAME ?></h1>

<table>
	<thead>
		<th>Order ID</th> 
		 <th>User Name</th><!-- username -->
		<th>Product Name</th> <!--product name -->
		<th>Total</th>
		<th>Action</th>
		<th>Action</th>
		

		
	</thead>
	<?php while($row =mysqli_fetch_assoc($result)){ ?>
	<tbody >

		<td><?php echo $row['id'] ?></td>
		<td><?php echo $row['user_name']; ?></td>
		<td><?php echo $row['product_name'] ;?></td>
		<td><?php echo $row['total']; ?></td>
		
		<td><a class="update" href="updateorder.php?order_id=<?php echo $row['id']?>">Update</a></td>
		<td><a class="delete" href="deleteorder.php?order_id=<?php echo $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a></td>
		
	</tbody>
	<?php } ?>
</table>
</body>
</html>