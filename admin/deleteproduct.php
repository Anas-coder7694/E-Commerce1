<?php 
session_start();
include "../dbconnect.php";
if(isset($_SESSION['user_id']) && $_SESSION['user_role']=="admin"){
	if(isset($_GET['product_id'])){
		$product_id =$_GET['product_id'];
		$sql="DELETE FROM products WHERE id ='$product_id'";
		$result= mysqli_query($conn,$sql);
		if (!$result) {
			echo "Error!:{$conn->error}";
		}
		else{
			echo "Deleted Successfully";

		}


	}else{
		echo "go for dashboard";
		?>
		<a href="displayproduct.php">GO BACK</a>
		<?php
	}
}
else{
	header("Location:../index.php");
}
?>