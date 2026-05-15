<?php
session_start();
require 'db.php';

// --- LOGIC: REMOVE ITEM FROM CART ---
if (isset($_GET['remove'])) {
    $remove_id = $_GET['remove'];
    $conn->query("DELETE FROM cart WHERE id = $remove_id");
    header("Location: cart.php"); // Refresh to update totals
    exit();
}

// --- LOGIC: FETCH ALL ITEMS ---
$cart_items = $conn->query("SELECT * FROM cart ORDER BY id DESC");
$subtotal = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart | Lobert Guitars</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- HEADER -->
    <header id="main-header" class="full-size">
        <div class="header-left">
            <a href="index.php"><img src="LobertImages/pictureBrand/brand.png" alt="Lobert Logo" class="brand-logo"></a>
        </div>
        <nav class="header-center">
            <ul>
                <li><a href="index.php">HOME</a></li>
                <li><a href="about.php">ABOUT</a></li>
                <li><a href="contact.php">CONTACT</a></li>
            </ul>
        </nav>
        <div class="header-right">
            <a href="cart.php"><img src="LobertImages/iconsUtility/cart.png" alt="Cart"></a>
            <img src="LobertImages/iconsUtility/map.png" alt="Map">
            <button class="login-btn">LOGIN</button>
        </div>
    </header>

    <main class="cart-page">
        <h1 class="page-title">YOUR CART</h1>
        
        <div class="cart-container">
            <!-- LEFT COLUMN: Dynamic Cart Items -->
            <div class="cart-items" id="cart-display-area">
                
                <?php if ($cart_items->num_rows > 0): ?>
                    <?php while($item = $cart_items->fetch_assoc()): 
                        $item_total = $item['price'] * $item['quantity'];
                        $subtotal += $item_total;
                    ?>
                        <div class="cart-item">
                            <img src="<?php echo $item['image_path']; ?>" alt="Guitar" class="item-img">
                            
                            <div class="item-details">
                                <h3><?php echo htmlspecialchars($item['product_name']); ?></h3>
                                <p><?php echo htmlspecialchars($item['variation']); ?></p>
                                <p class="item-price">RM <?php echo number_format($item['price'], 2); ?></p>
                            </div>
                            
                            <!-- Quantity Controls (Visual only for now) -->
                            <div class="item-controls">
                                <button class="qty-btn" onclick="updateQty('qty-<?php echo $item['id']; ?>', -1)">
                                    <img src="LobertImages/iconsUtility/minus-sign.png" alt="Minus">
                                </button>
                                <input type="number" id="qty-<?php echo $item['id']; ?>" value="<?php echo $item['quantity']; ?>" readonly class="qty-input">
                                <button class="qty-btn" onclick="updateQty('qty-<?php echo $item['id']; ?>', 1)">
                                    <img src="LobertImages/iconsUtility/plus-sign.png" alt="Plus">
                                </button>
                            </div>
                            
                            <!-- Remove Button (Permanent Database Removal) -->
                            <a href="cart.php?remove=<?php echo $item['id']; ?>" class="remove-btn" onclick="return confirm('Remove this item?')">
                                <img src="LobertImages/iconsUtility/bin.png" alt="Remove">
                            </a>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <!-- Empty State -->
                    <div id="empty-cart-msg" style="text-align: center; padding: 40px; background: rgba(255,255,255,0.03); border: 1px solid #333;">
                        <p style="color: #888; margin-bottom: 20px;">Your cart is currently empty.</p>
                        <a href="index.php" style="color: #fff; text-decoration: underline; letter-spacing: 1px;">RETURN TO SHOP</a>
                    </div>
                <?php endif; ?>

            </div>

            <!-- RIGHT COLUMN: Order Summary -->
            <div class="cart-summary">
                <h3>ORDER SUMMARY</h3>
                <div class="summary-line">
                    <span>Subtotal</span> 
                    <span id="cart-subtotal">RM <?php echo number_format($subtotal, 2); ?></span>
                </div>
                <div class="summary-line">
                    <span>Shipping</span> 
                    <span>RM 0.00</span>
                </div>
                <hr style="border-color: #333; margin: 20px 0;">
                <div class="summary-line total">
                    <span>TOTAL</span> 
                    <span id="cart-total">RM <?php echo number_format($subtotal, 2); ?></span>
                </div>
                
                <a href="checkout.php">
                    <button class="cta-button full-width" <?php echo ($subtotal <= 0) ? 'disabled style="opacity:0.5; cursor:not-allowed;"' : ''; ?>>
                        PROCEED TO CHECKOUT
                    </button>
                </a>
            </div>
        </div>
    </main>

    <!-- FOOTER -->
    <footer id="main-footer">
        <div class="footer-bottom-line">
            <hr>
            <p>Copyright © 2026, Lobert Guitars All Rights Reserved.</p>
        </div>
    </footer>

    <!-- SHARED JS -->
    <script src="script.js"></script>
</body>
</html>