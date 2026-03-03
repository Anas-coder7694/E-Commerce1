<style>
    body {
        background: #f8f9fa;
    }
    table th, table td {
        vertical-align: middle;
    }
    .btn-sm {
        min-width: 34px;
    }
</style>

<?php
session_start();
include 'dbconnect.php';
$total = 0;

$var = 1;


if(!isset($_SESSION['Cart'])){
    $_SESSION['Cart']=[];
}
if (isset($_GET['product_id'], $_GET['product_price'])) {
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        $username = mysqli_fetch_assoc(mysqli_query($conn, "SELECT name FROM users WHERE id='$user_id'"));
        $username = $username['name'];
    } else {
        $user_id = 'logged out';
    }


    $product_id = $_GET['product_id'];
    $product_price = $_GET['product_price'];


    //Updating stock after purchase
    $update_query = "UPDATE products SET stock=stock-1 WHERE id='$product_id'";
    mysqli_query($conn, $update_query);



    $product_name_query = "SELECT name FROM products WHERE id='$product_id' ";
    $product_name = mysqli_query($conn, $product_name_query);
    $product_name = mysqli_fetch_assoc($product_name);
    $product_name = $product_name['name'];
    $new_item = ['user_id' => $user_id, 'product_name' => $product_name, 'product_id' => $product_id, 'product_price' => $product_price, 'quantity' => 1];
    $quantity = 0;



    if (!isset($_SESSION['Cart'])) {
        $_SESSION['Cart'] = [];
    }

    $found = false; //flag

    foreach ($_SESSION['Cart'] as $key => $value) {
        //is_array($value) &&
        if ($value['product_id'] == $product_id) {
            $_SESSION['Cart'][$key]['quantity'] += 1;
            $found = true;
            break;
        }
    }
    if (!$found) {
        $_SESSION['Cart'][] = $new_item;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container my-5">

        <!-- User Details -->
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">User Details</h4>
            </div>
            <div class="card-body">
                <?php if (!isset($_SESSION['user_id'])) { ?>
                    <p><strong>User ID:</strong> <?php echo "GUEST" ?></p>
                <?php } else { ?>
                    <p><strong>User ID:</strong> <?php echo $_SESSION['user_id'] ?></p>
                    <p><strong>User Name:</strong> <?php echo $_SESSION['user_name'] ?></p>
                    <p><strong>Email:</strong> <?php echo $_SESSION['email'] ?></p>
                    <p><strong>Phone:</strong> <?php echo $_SESSION['phone'] ?></p>
                    <p><strong>Address:</strong> <?php echo $_SESSION['address'] ?></p>
                <?php } ?>
            </div>
        </div>

        <!-- Cart Table -->
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h4 class="mb-0">Cart Items</h4>
            </div>
            <div class="card-body">



                <div class="table-responsive">
    <table class="table table-bordered align-middle text-center">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Product</th>
                <th>Price </th>
                <th>Quantity</th>
                <th>Total </th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($_SESSION['Cart'] as $key => $item) { ?>
                <tr>
                    <td><?= $var ?></td>

                    <td class="fw-semibold">
                        <?= $item['product_name'] ?>
                    </td>

                    <td><?= number_format($item['product_price']) ?></td>

                    <td>
                        <div class="d-flex justify-content-center align-items-center gap-2">
                            <a href="increase.php?product_id=<?= $item['product_id'] ?>&action=minus"
                               class="btn btn-outline-secondary btn-sm">−</a>

                            <span class="px-2 fw-bold"><?= $item['quantity'] ?></span>

                            <a href="increase.php?product_id=<?= $item['product_id'] ?>&action=plus"
                               class="btn btn-outline-secondary btn-sm">+</a>
                        </div>
                    </td>

                    <td class="fw-bold text-success">
                        <?= $item['quantity'] * $item['product_price'] ?>
                    </td>

                    <td>
                        <a href="deletefromcart.php?product_id=<?= $item['product_id'] ?>"
                           class="btn btn-danger btn-sm">
                            Remove
                        </a>
                    </td>
                </tr>
            <?php
                $total += $item['quantity'] * $item['product_price'];
                $var++;
            } ?>
        </tbody>
    </table>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <a href="index.php" class="btn btn-outline-primary">
            ← Continue Shopping
        </a>
    </div>

    <div class="col-md-6 text-end">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="mb-3">Cart Summary</h5>
                <h4 class="fw-bold text-success">
                    Grand Total: <?= number_format($total) ?>
                </h4>

                <?php if (isset($_SESSION['user_id'])) { ?>
                    <a href="pay.php" class="btn btn-success w-100 mt-3">
                        Proceed to Pay
                    </a>
                <?php } else { ?>
                    <a href="login.php" class="btn btn-warning w-100 mt-3">
                        Login to Pay
                    </a>
                <?php } ?>
            </div>
        </div>
    </div>
</div>


</body>

</html>