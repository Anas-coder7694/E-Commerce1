<?php 
session_start();
include '../dbconnect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    die('You are not authorized to this page');
}

/* Fetch categories */
$sql1 = "SELECT * FROM categories";
$result1 = mysqli_query($conn, $sql1);

/* Handle form submit */
if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category_name = $_POST['category_name'];

    $image = $_FILES['image']['name'];
    $temp_location = $_FILES['image']['tmp_name'];
    $upload_location = "../img/";

    $sql = "INSERT INTO products (name, description, price, stock, image, category_name)
            VALUES ('$name', '$description', '$price', '$stock', '$image', '$category_name')";

    if (mysqli_query($conn, $sql)) {
        move_uploaded_file($temp_location, $upload_location . $image);
        $_SESSION['product_added'] = true;
        header("Location: addproduct.php");
        exit();
    } else {
        $_SESSION['product_error'] = $conn->error;
        header("Location: addproduct.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SweetAlert -->
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #ecf0f1;
        }

        .dashboard_main {
            padding: 30px;
            min-height: 100vh;
            box-sizing: border-box;
        }

        .dashboard_main form {
            background: white;
            padding: 20px;
            width: 60%;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            margin: 20px auto;
        }

        .dashboard_main input,
        .dashboard_main select,
        .dashboard_main textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        textarea {
            height: 120px;
            resize: none;
        }

        input[type="submit"] {
            background: #1abc9c;
            border: none;
            padding: 12px;
            color: white;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background: #17a387;
        }
    </style>
</head>

<body>

<div class="dashboard_main">
    <form action="addproduct.php" method="post" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Enter Product Name" required>
        <textarea name="description" placeholder="Enter Product Description" required></textarea>
        <input type="number" name="price" placeholder="Enter Price" required>
        <input type="number" name="stock" placeholder="Enter Stock" required>
        <input type="file" name="image" required>

        <select name="category_name" required>
            <?php while ($row = mysqli_fetch_assoc($result1)) { ?>
                <option value="<?php echo $row['name']; ?>">
                    <?php echo $row['name']; ?>
                </option>
            <?php } ?>
        </select>

        <input type="submit" name="submit" value="ADD Product">
    </form>
</div>

<?php if (isset($_SESSION['product_added'])) { ?>
<script>
    swal({
        title: "Success!",
        text: "Product added successfully",
        icon: "success",
        button: "OK"
    });
</script>
<?php unset($_SESSION['product_added']); } ?>

<?php if (isset($_SESSION['product_error'])) { ?>
<script>
    swal({
        title: "Error!",
        text: "<?php echo $_SESSION['product_error']; ?>",
        icon: "error",
        button: "OK"
    });
</script>
<?php unset($_SESSION['product_error']); } ?>

</body>
</html>
