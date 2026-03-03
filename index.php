<?php
session_start();

include 'dbconnect.php';
if(!isset($_SESSION['CartCount'])){

    $_SESSION['CartCount']=0;
}
if(!isset($_SESSION['Cart'])){
    $_SESSION['Cart']=[];
}
//  print_r($_SESSION['Cart']);die;
if (isset($_GET['category_name'])) {
    $category_name = $_GET['category_name'];
    $sql_product_category = "SELECT * from products WHERE category_name ='$category_name' ";
    $result_product_category = mysqli_query($conn, $sql_product_category);
} else {
    $sql_product_category = "SELECT * from products ";
    $result_product_category = mysqli_query($conn, $sql_product_category);
}

$sql_category = "select * from categories";
$result_category = mysqli_query($conn, $sql_category);
$sql = "SELECT * from products";
$result = mysqli_query($conn, $sql);


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
       /* =====================
   RESET + BASE
===================== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

:root {
    --primary: #4f46e5;
    --primary-dark: #4338ca;
    --accent: #22c55e;
    --bg: #f9fafb;
    --text: #111827;
    --muted: #6b7280;
    --card: #ffffff;
    --border: #e5e7eb;
}

body {
    font-family: "Inter", Arial, sans-serif;
    background: var(--bg);
    color: var(--text);
    overflow-x: hidden;
    line-height: 1.6;
}

/* =====================
   HEADER
===================== */
.header {
    position: fixed;
    top: 0;
    width: 100%;
    background: rgba(17, 24, 39, 0.9);
    backdrop-filter: blur(10px);
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 40px;
    z-index: 1000;
}

.header > a {
    font-size: 22px;
    font-weight: 700;
    color: white;
    text-decoration: none;
}

.header ul {
    display: flex;
    align-items: center;
}

.header ul li {
    list-style: none;
    margin-left: 24px;
}

.header a {
    color: #e5e7eb;
    text-decoration: none;
    font-size: 15px;
    transition: color 0.2s ease;
}

.header a:hover {
    color: white;
}

/* =====================
   CART
===================== */
.cart-container {
    position: relative;
}

.cart-icon {
    font-size: 22px;
    color: white;
}

.cart-badge {
    position: absolute;
    top: -6px;
    right: -10px;
    background: #ef4444;
    color: white;
    font-size: 12px;
    padding: 2px 7px;
    border-radius: 50%;
    font-weight: 600;
}

/* =====================
   MAIN
===================== */
.main {
    margin-top: 120px;
    padding: 40px;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 30px;
}

/* =====================
   PRODUCT CARD
===================== */
.product {
    background: var(--card);
    border-radius: 16px;
    padding: 20px;
    border: 1px solid var(--border);
    text-align: center;
    transition: all 0.25s ease;
}

.product:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.08);
}

.product img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 12px;
    margin-bottom: 16px;
    background: #f3f4f6;
}

.product h2 {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 8px;
}

.product p {
    font-size: 14px;
    color: var(--muted);
    margin-bottom: 6px;
}

/* =====================
   BUTTONS
===================== */
.product a,
.product button {
    display: inline-block;
    width: 100%;
    margin-top: 12px;
    padding: 12px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    transition: all 0.2s ease;
}

/* Buy now */
.product a {
    background: var(--primary);
    color: white;
    text-decoration: none;
}

.product a:hover {
    background: var(--primary-dark);
}

/* Add to cart */
.product button {
    background: var(--accent);
    color: white;
}

.product button:hover {
    filter: brightness(0.95);
}

.product button:disabled {
    background: #9ca3af;
    cursor: not-allowed;
}

/* =====================
   TOASTER
===================== */
.toaster {
    position: fixed;
    top: 90px;
    right: 20px;
    background: #111827;
    color: white;
    padding: 12px 18px;
    border-radius: 10px;
    font-size: 14px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

/* =====================
   FOOTER
===================== */
.footer {
    background: #111827;
    color: #9ca3af;
    text-align: center;
    padding: 16px;
    font-size: 14px;
    margin-top: 60px;
}

/* =====================
   RESPONSIVE
===================== */
@media (max-width: 768px) {
    .header {
        flex-direction: column;
        gap: 12px;
        padding: 16px;
    }

    .main {
        padding: 20px;
    }
}
    </style>
</head>

<body>
    <header class="header">
        <a href="index.php">Shop</a>
        <ul>
            <?php while ($row_category = mysqli_fetch_assoc($result_category)) { ?>
                <li> <a href="index.php?category_name=<?php echo $row_category['name'] ?> "> <?php echo $row_category['name'] ?> </a> </li>
            <?php } ?>
        </ul>


        <nav>


            <ul><?php if (!isset($_SESSION['user_id'])) { ?>
                    <li class="cart-container">
                        <a href="cart.php" class="cart-icon">
                            🛒
                            
                               
                                <span class="cart-badge" style=<?=$_SESSION['CartCount']> 0?"":'display:none; ' ?>  >
                                      <?= $_SESSION['CartCount']; ?>
                                </span>
                            
                        </a>
                    </li>
                    <li><a href="./login.php">login</a></li>
                    <li><a href="./register.php">sign up</a></li>
                    
                <?php } else { ?>
                    <li class="cart-container">
                        <a href="cart.php" class="cart-icon">
                            🛒
                            
                               
                                <span class="cart-badge" style=<?=$_SESSION['CartCount']> 0?"":'display:none; ' ?>  >
                                      <?= $_SESSION['CartCount']; ?>
                                </span>
                            
                        </a>
                    </li>
                    <li><a href="./logout.php">logout</a></li>
                    

                <?php
                } ?>
                <?php if (isset($_SESSION['user_role'])) { ?>
                    <?php if ($_SESSION['user_role'] == 'admin') { ?>
                        <li><a href="admin/dashboard.php">dashboard</a></li>
                    <?php } else { ?>
                        <li><a href="userdashboard.php">dashboard</a></li>
                <?php }
                } ?>
            </ul>
        </nav>


    </header>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <main class="main">

        <div class="toaster" style="float:right; <?=($_SESSION['Cart'])?'': 'display:none' ?>" ></div>


        <?php if ($result_product_category) {
            while ($row_product_category = mysqli_fetch_assoc($result_product_category)) { ?>

                <div class="product">
                    <img src="img/<?php echo $row_product_category['image']; ?>" alt="">
                    <h2><?php echo $row_product_category['name']; ?></h2>
                    <p><?php echo $row_product_category['description']; ?></p>
                    <p>product quantity <?php echo $row_product_category['stock']; ?></p>
                    <p>product price <?php echo $row_product_category['price']; ?></p>
                    <?php
                    if ($row_product_category['stock'] <= 0) { ?>
                        <button type="button" disabled>Out of Stock</button>
                    <?php } else { ?>
                       
                            <!-- 
            -->
                            <a href="javascript:void(0)"
                                class="buy-now"
                                data-product-id="<?= $row_product_category['id']; ?>"
                                data-product-price="<?= $row_product_category['price']; ?>">
                                Add to Cart
                            </a>
                            <!-- <form action="add_to_cart.php" method="POST">
                                <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
                                <input type="hidden" name="product_price" value="<?= $row['price'] ?>">
                                <button type="submit">Add to Cart</button>
                            </form> -->


                       

                            


                    <?php  } ?>








                </div>

        <?php
            }
        } ?>
    </main>


    <footer class="footer">
        <p>copyright@: webtech knowledge</p>
    </footer>
    <script>
$(document).ready(function() {

    $('.buy-now').click(function(e) {
        e.preventDefault();

        let product_id = $(this).data('product-id');
        let product_price = $(this).data('product-price');

        $.ajax({
            url: 'add_to_cart_ajax.php',
            type: 'POST',
            dataType: 'json',
            data: {
                product_id: product_id,
                product_price: product_price
            },
            beforeSend: function() {
                $('.toaster').html('cart adding...');
            },
            success: function(res) {

                if (res.status === 'success' ) {
                    setTimeout(function() {
                        $('.cart-badge')
                                .text(res.cartCount)
                                .show();
                        $('.toaster')
                                .text('cart added successfully...')
                                .show();
                                
                    }, 1000);
                    location.reload();
                }

            },
            error: function(xhr, status, error) {
                console.log(xhr.responseText);
                console.log(status, error);
                $('.toaster').html('Error adding to cart');
                location.reload();
            }
        });
    });
         
});
</script>

</body>

</html>