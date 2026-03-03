<?php  
include 'dbconnect.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';


session_start();
$user_id =$_SESSION['user_id'];


$result=mysqli_query($conn,"SELECT * FROM users WHERE id='$user_id' ");
$row =mysqli_fetch_assoc($result);
$Total =0;

?>
<style>
    /* Google Font */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

* {
    font-family: 'Poppins', sans-serif;
}

body {
    background: linear-gradient(135deg, #f8f9fa, #eef1f5);
    color: #212529;
}

/* Container spacing */
.container {
    max-width: 1100px;
}

/* Card Styling */
.card {
    border: none;
    border-radius: 16px;
    background: #ffffff;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
}

/* User Details */
.card h4 {
    color: #0d6efd;
}

.card p {
    font-size: 15px;
    margin-bottom: 6px;
}

/* Cart Title */
.cart-title {
    font-weight: 700;
    color: #343a40;
    letter-spacing: 0.5px;
}

/* Table Styling */
.table {
    margin-bottom: 0;
    width: 100%;
}

.table thead {
    background: #0d6efd;
    color: #fff;
}

.table thead th {
    border: none;
    padding: 14px;
    font-size: 14px;
}

.table tbody tr {
    transition: background 0.2s ease;
}

.table tbody tr:hover {
    background: #f1f5ff;
}

.table td {
    padding: 14px;
    font-size: 14px;
    border-top: 1px solid #eee;
}

/* Product name */
.cart-product {
    font-weight: 600;
    color: #212529;
}

/* Price & total */
.cart-price,
.cart-total {
    font-weight: 600;
    color: #198754;
}

/* Grand Total Text */
h2 {
    font-weight: 700;
    color: #0d6efd;
    margin: 20px;
    text-align: right;
}

/* Confirm Payment Button */
input[type="submit"] {
    background: linear-gradient(135deg, #0d6efd, #6610f2);
    border: none;
    color: #fff;
    padding: 14px 30px;
    border-radius: 30px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

input[type="submit"]:hover {
    background: linear-gradient(135deg, #0b5ed7, #520dc2);
    transform: scale(1.05);
    box-shadow: 0 10px 25px rgba(13, 110, 253, 0.3);
}

/* Payment Summary */
.cart-summary {
    background: linear-gradient(135deg, #ffffff, #f8f9fa);
    border-radius: 18px;
    padding: 35px;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
}

.cart-summary h5 {
    color: #6c757d;
    font-weight: 500;
}

.cart-summary h2 {
    color: #198754;
    margin: 10px 0;
}

.cart-summary p {
    font-size: 15px;
}

/* Shop More Button */
.cart-summary .btn {
    border-radius: 30px;
    padding: 14px;
    font-weight: 600;
    background: linear-gradient(135deg, #198754, #20c997);
    border: none;
}

.cart-summary .btn:hover {
    background: linear-gradient(135deg, #157347, #198754);
    box-shadow: 0 10px 25px rgba(25, 135, 84, 0.3);
}

/* Responsive tweaks */
@media (max-width: 768px) {
    h2 {
        text-align: center;
    }

    .cart-summary {
        margin-top: 25px;
    }
}

</style>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<div class="container my-5">

    <!-- USER DETAILS -->
    <div class="card shadow-lg mb-4">
        <div class="card-body">
            <h4 class="fw-bold mb-3">👤 User Details</h4>
            <p><strong>User ID:</strong> <?= $row['id'] ?></p>
            <p><strong>Name:</strong> <?= $row['name'] ?></p>
        </div>
    </div>

    <!-- CART TITLE -->
    <h3 class="cart-title mb-3">🛒 Cart Details</h3>

    <!-- CART TABLE -->
    <div class="card shadow-lg mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead>
                        <tr>
                            <th>SN</th>
                            <th class="text-start">Product Name</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                        $serial_number = 0;
                        //for display 
                        foreach ($_SESSION['Cart'] as $item) {

                            $userid = $_SESSION['user_id'];
                            $productid = $item['product_id'];
                            $price = $item['product_price'];
                            $quantity = $item['quantity'];
                            $total = $price * $quantity;
                            $serial_number++;

                           
                        ?>
                            <tr>
                                <td><?= $serial_number ?></td>
                                <td class="cart-product text-start"><?= $item['product_name'] ?></td>
                                <td class="cart-price"><?= number_format($price) ?></td>
                                <td><?= $quantity ?></td>
                                <td class="cart-total"><?= number_format($total) ?></td>
                            </tr>
                        <?php
                            $Total += $total;
                        }

                        
                        ?>

                    </tbody>
                   
                </table>
                 <h2  >Total = <?= $Total  ?></h2>
            </div>
        </div>
    </div>






    <!-- TOTAL SUMMARY -->
    <div class="row">
        <div class="col-md-6"></div>
        <?php if(!isset($_POST['ConfirmPayment'])){ ?>
<form action="pay.php" method="post">
    <input type="submit" name="ConfirmPayment" value="ConfirmPayment">
    <?php } ?>
</form>
        <?php if(isset($_POST['ConfirmPayment']) ){
            if(empty($_SESSION['Cart']))
                {   
                   echo "
                        <script>
                            Swal.fire({
                                icon: 'warning',
                                title: 'Cart is Empty',
                                text: 'Please add some items to your cart before proceeding.',
                                confirmButtonText: 'OK'
                                
                            });
                        </script>
                        ";
                    die;
                }
                        //code for insertion in single_order table
                $uid=$_SESSION['user_id'];
                mysqli_query($conn,"INSERT INTO single_order(user_id, total_price) VALUES ('$uid','$Total')");
                $last_id= mysqli_query($conn,"SELECT max(id) as last_id FROM single_order");
                $last_id= mysqli_fetch_assoc($last_id);
                $last_id= $last_id['last_id'];

            foreach ($_SESSION['Cart'] as $item) {

                            $userid = $_SESSION['user_id'];
                            $productid = $item['product_id'];
                            $price = $item['product_price'];
                            $quantity = $item['quantity'];
                            $total = $price * $quantity;
                            $serial_number++;

                            mysqli_query(
                                $conn,
                                "INSERT INTO single_order_item(single_order_id,user_id,product_id,price,quantity,total)
                                 VALUES('$last_id','$user_id','$productid','$price','$quantity','$total')"
                            );
            }
            
            
            ?>
         
       <?php
       
    if(isset($_POST['ConfirmPayment'] ) ){ 
        
        //mailing
    $mail= new PHPMailer(true);

    $mail->isSMTP();
    $mail->SMTPAuth   = true; 
   
    $mail->Host       = 'smtp.gmail.com';
    $mail->Username   = 'muhammadanas.7694@gmail.com';
    $mail->Password   = 'xwdx swgg unqd ujjq';

    $mail->SMTPSecure = "tls";
    $mail->Port       = 587;

    $mail->setFrom('muhammadanas.7694@gmail.com',  $_SESSION['user_name']);
    $mail->addAddress($_SESSION['email']);

    $mail->isHTML(true); 
    $mail->Subject = 'Order Confirmation';

    $email_table = '
    <table border="1" cellpadding="10" cellspacing="0" width="100%" style="border-collapse:collapse;">
        <thead>
            <tr style="background:#212529;color:#fff;">
                <th>SN</th>
                <th>Product</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
    ';

    $sn = 1;
    $grandTotal = 0;

    foreach ($_SESSION['Cart'] as $item) {
        $price = $item['product_price'];
        $qty   = $item['quantity'];
        $total = $price * $qty;
        $grandTotal += $total;

        $email_table .= "
            <tr>
                <td align='center'>{$sn}</td>
                <td>{$item['product_name']}</td>
                <td align='center'>".number_format($price)."</td>
                <td align='center'>{$qty}</td>
                <td align='center'>".number_format($total)."</td>
            </tr>
        ";

        $sn++;
    }

        $email_table .= "
                
            </tbody>
        </table>
       
        ";


    $mail->Body = "
        <h2> Order Confirmed</h2>
        <p>Hi <strong>{$_SESSION['user_name']}</strong>,</p>

        <p>Thank you for your purchase! Here are your order details:</p>

        {$email_table}

        <p style='margin-top:15px;'>
            <strong>Total Amount Paid:</strong>$grandTotal
        </p>

        
    ";
    $mail->send();
    
    //unsetting 
        unset($_SESSION['Cart']);
        unset($_SESSION['CartCount']);
       } ?>
        
        
       
    </div>

</div>
<script>
Swal.fire({
    title: 'Order Successful!',
    html: `
        <p style="font-size:15px;">Thank you <strong><?= $_SESSION['user_name'] ?></strong> for your purchase.</p>
        <hr>
        <h4 style="color:#198754;">Total Paid</h4>
        <h2 style="color:#0d6efd;">Rs <?= number_format($Total) ?></h2>
        <p style="margin-top:10px;color:#28a745;font-weight:600;">
             Payment received successfully
        </p>
    `,
    icon: 'success',
    showCancelButton: false,
    confirmButtonText: 'Shop More',
    
    confirmButtonColor: '#198754',
    
    backdrop: true
}).then((result) => {
    if (result.isConfirmed) {
        window.location.href = 'index.php';
    }
});
</script>

<?php } ?>