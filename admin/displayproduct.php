<?php 
session_start();
include '../dbconnect.php';

if(($_SESSION['user_role']!='admin')){
   
    echo 'you are not authorized for this page';
   
         	
            
}
else{
    
    $sql = "select * from products";
    $result = mysqli_query($conn,$sql);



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

<table>
	<thead>
		<th>Product Title</th>
		<th>Product Description</th>
		<th>Price</th>
		<th>Stock</th>
		<th>Image</th>
		<th>Category Name</th>
		<th>Action</th>
		<th>Action</th>
		

		
	</thead>
	<?php while($row =mysqli_fetch_assoc($result)){ ?>
	<tbody >

		<td><?php echo $row['name'] ?></td>
		<td><?php echo $row['description']; ?></td>
		<td><?php echo $row['price'] ;?></td>
		<td><?php echo $row['stock']; ?></td>
		<td><img src="../img/<?php echo $row['image'];?>"></td>
		<td><?php echo $row['category_name']; ?></td>
		<td><a class="update" href="updateproduct.php?product_id=<?php echo $row['id']?>">Update</a></td>
		<td><a class="delete" href="deleteproduct.php?product_id=<?php echo $row['id']?>">Delete</a></td>
		
	</tbody>
	<?php } ?>
</table>
</body>
</html>
<?php } ?>