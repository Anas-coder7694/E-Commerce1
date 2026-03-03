<?php 
session_start();
include '../dbconnect.php';

    if($_SESSION['user_role']!='admin'){
        echo 'You are not authorized for this page';
    }
    
    else{
            
            
          $sql_query_for_join = "
                                SELECT 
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

                                ";


           $result_for_join=mysqli_query($conn,$sql_query_for_join);
          
         	// $sql = "SELECT * FROM single_order ";
            // $result =mysqli_query($conn,$sql);
            

    		
            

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
<a href="addproduct.php">ADD</a>
<table>
	<thead>
		<th>User ID</th>
		<th>User Name</th>
		<th>Total</th>
        <th>Count</th>
		
		

		
	</thead>
	<?php while($row_for_join =mysqli_fetch_assoc($result_for_join)){ ?>
	<tbody >

	    <td><?php echo $row_for_join['user_name'] ?></td>	

		<td><a href="user_purchase.php?id=<?php echo $row_for_join['id'] ?>"><?php echo $row_for_join['name'] ?></a></td>
        
		<td><?php echo $row_for_join['total'] ?></td>
		
        <td><?php echo $row_for_join['count'] ?></td> 

        
        
		
		
	</tbody>
	<?php } ?>
</table>
</body>
</html>