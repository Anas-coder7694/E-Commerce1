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