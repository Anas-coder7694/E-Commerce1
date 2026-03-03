<?php 
session_start();
include '../dbconnect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location:../index.php");
    exit;
}

if ($_SESSION['user_role'] !== 'admin') {
    echo "Unauthorized access.";
    exit;
}

// Fetch all categories
$sql1 = "SELECT * FROM categories";
$result1 = mysqli_query($conn, $sql1);

// Get product by ID
if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];
    
    $sql2 = "SELECT * FROM products WHERE id = '$product_id'";
    $result2 = mysqli_query($conn, $sql2);
    $product = mysqli_fetch_assoc($result2);
}

// Update product
if (isset($_POST['update'])) {

    $name        = $_POST['name'];
    $description = $_POST['description'];
    $price       = $_POST['price'];
    $stock       = $_POST['stock'];
    $category    = $_POST['category_name'];

    // File upload
    $image = $product['image']; // default old image

    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../img/" . $image);
    }

    $sql3 = "UPDATE products 
             SET 
                name='$name',
                description='$description',
                price='$price',
                stock='$stock',
                image='$image',
                category_name='$category'
             WHERE id='$product_id'";

             $sql_singile ="select * from single_order WHERE product_id='$product_id'";
$sql_singile= mysqli_query($conn,$sql_category);

    if (mysqli_query($conn, $sql3)) {
        header("Location: displayproduct.php");
        exit;
    } else {
        echo "Update Error: " . $conn->error;
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <style>

        body {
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
    box-shadow: 2px 0 10px rgba(0,0,0,0.3);
}

.dashboard_sidebar h2 {
    color: white;
    text-align: center;
    margin-bottom: 25px;
    font-size: 22px;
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

/* Main Content */
.dashboard_main {
    margin-left: 220px; /* prevents sidebar overlap */
    padding: 30px;
    min-height: 100vh;
    box-sizing: border-box;
}

/* Form Styling */
.dashboard_main form {
    background: white;
    padding: 20px;
    width: 60%;
    border-radius: 8px;
    box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
    margin: 20px auto;
}

.dashboard_main input,
.dashboard_main select,
.dashboard_main textarea {
    width: 100%;
    padding: 10px 12px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 15px;
    box-sizing: border-box;
}

textarea {
    height: 120px;
    resize: none;
}

/* Buttons */
.dashboard_main button,
.dashboard_main input[type="submit"] {
    background: #1abc9c;
    border: none;
    padding: 12px 20px;
    color: white;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    font-weight: bold;
}

.dashboard_main button:hover,
.dashboard_main input[type="submit"]:hover {
    background: #17a387;
}


    </style>
</head>

<body>
   
  
    <!-- Main Section --> 
    <div class="dashboard_main">
        <form action="updateproduct.php?product_id=<?php echo $product_id; ?>" 
      method="post" enctype="multipart/form-data">

    <input type="text" name="name" 
           value="<?php echo $product['name']; ?>">

    <textarea name="description"><?php echo $product['description']; ?></textarea>

    <input type="number" name="price" 
           value="<?php echo $product['price']; ?>">

    <input type="number" name="stock" 
           value="<?php echo $product['stock']; ?>">

    <input type="file" name="image">

    <select name="category_name" required>
        <?php while ($cat = mysqli_fetch_assoc($result1)) { ?>
            <option>
                
                <?php echo $cat['name'];?>

            </option>
            
        <?php } ?>
    </select>

    <input type="submit" name="update" value="Update">
</form>

    </div>

</body>
</html>
