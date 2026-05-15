<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Checkout | Lobert Guitars</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="checkout-body">

    <header class="checkout-header">
        <a href="index.php"><img src="LobertImages/pictureBrand/brand.png" alt="Lobert Logo" class="brand-logo"></a>
    </header>

    <main class="checkout-layout">
        
        <div class="checkout-main">
            
            <div class="express-checkout">
                <p>Express checkout</p>
                <div class="express-buttons">
                    <button class="btn-shop">Shop Pay</button>
                    <button class="btn-paypal">PayPal</button>
                    <button class="btn-gpay">G Pay</button>
                </div>
                <div class="divider"><span>OR</span></div>
            </div>

            <form id="checkout-form" onsubmit="processPayment(event)">
                
                <section class="checkout-section">
                    <div class="section-header">
                        <h2>Contact</h2>
                        <a href="#" class="login-link">Sign in</a>
                    </div>
                    <input type="email" id="chk-email" class="chk-input full" placeholder="Email" required>
                    <label class="chk-checkbox">
                        <input type="checkbox"> Email me with news and offers
                    </label>
                </section>

                <section class="checkout-section">
                    <h2>Delivery</h2>
                    <select class="chk-input full">
                        <option>Malaysia</option>
                        <option>Singapore</option>
                        <option>United States</option>
                    </select>
                    <div class="chk-row">
                        <input type="text" id="chk-firstname" class="chk-input half" placeholder="First name" required>
                        <input type="text" id="chk-lastname" class="chk-input half" placeholder="Last name" required>
                    </div>
                    <input type="text" class="chk-input full" placeholder="Address" required>
                    <input type="text" class="chk-input full" placeholder="Apartment, suite, etc. (optional)">
                    <div class="chk-row-3">
                        <input type="text" class="chk-input third" placeholder="City" required>
                        <select class="chk-input third" required>
                            <option value="" disabled selected>State</option>
                            <option>Penang</option>
                            <option>Kuala Lumpur</option>
                            <option>Selangor</option>
                        </select>
                        <input type="text" class="chk-input third" placeholder="Postcode" required>
                    </div>
                    <input type="tel" class="chk-input full" placeholder="Phone" required>
                </section>

                <section class="checkout-section">
                    <h2>Payment</h2>
                    <p class="sub-text">All transactions are secure and encrypted.</p>
                    
                    <div class="payment-accordion">
                        
                        <!-- CREDIT CARD -->
                        <div class="pay-option">
                            <input type="radio" name="payment_method" id="pay-card" class="pay-radio" value="card" checked>
                            <label for="pay-card" class="pay-label">
                                <span>Credit card</span>
                                <div class="card-icons">
                                    <span class="icon-visa">VISA</span>
                                    <span class="icon-mc">MC</span>
                                </div>
                            </label>
                            <!-- FIX: No 'required' on these inputs; JS validates contextually -->
                            <div class="pay-details" id="card-details">
                                <input type="text" id="card-number" class="chk-input full" placeholder="Card number">
                                <div class="chk-row">
                                    <input type="text" id="card-expiry" class="chk-input half" placeholder="Expiration date (MM / YY)">
                                    <input type="text" id="card-cvv" class="chk-input half" placeholder="Security code">
                                </div>
                                <input type="text" id="card-name" class="chk-input full" placeholder="Name on card">
                            </div>
                        </div>

                        <!-- FPX -->
                        <div class="pay-option">
                            <input type="radio" name="payment_method" id="pay-fpx" class="pay-radio" value="fpx">
                            <label for="pay-fpx" class="pay-label">
                                <span>FPX Online Banking</span>
                            </label>
                            <div class="pay-details" id="fpx-details" style="display:none;">
                                <p style="font-size: 0.85rem; color: #888; margin-bottom: 10px;">You will be redirected to your bank to complete the purchase.</p>
                                <select id="fpx-bank" class="chk-input full">
                                    <option value="" disabled selected>Select your Bank</option>
                                    <option>Maybank2U</option>
                                    <option>CIMB Clicks</option>
                                    <option>Public Bank</option>
                                    <option>RHB Now</option>
                                </select>
                            </div>
                        </div>

                        <!-- TNG eWallet -->
                        <div class="pay-option">
                            <input type="radio" name="payment_method" id="pay-ewallet" class="pay-radio" value="ewallet">
                            <label for="pay-ewallet" class="pay-label">
                                <span>Touch 'n Go eWallet</span>
                            </label>
                            <div class="pay-details" id="ewallet-details" style="display:none;">
                                <p style="font-size: 0.85rem; color: #888; margin-bottom: 10px;">Enter your mobile number linked to your TNG eWallet.</p>
                                <input type="tel" id="ewallet-phone" class="chk-input full" placeholder="+60 Phone Number">
                            </div>
                        </div>

                    </div>
                </section>

                <p id="checkout-status" style="display:none; color:#aaa; font-size:0.9rem; margin-bottom:10px;"></p>

                <button type="submit" class="pay-now-btn" id="pay-now-btn">Pay now</button>
            </form>
        </div>

        <aside class="checkout-sidebar">
            <div class="summary-items" id="sidebar-items">
                <?php
                require 'db.php';
                $cart_items = $conn->query("SELECT * FROM cart ORDER BY id DESC");
                $sidebar_total = 0;
                if ($cart_items && $cart_items->num_rows > 0):
                    while ($item = $cart_items->fetch_assoc()):
                        $sidebar_total += $item['price'] * $item['quantity'];
                ?>
                <div class="summary-item">
                    <div class="item-img-wrapper">
                        <img src="<?php echo htmlspecialchars($item['image_path']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>">
                        <span class="item-badge"><?php echo $item['quantity']; ?></span>
                    </div>
                    <div class="item-info">
                        <h4><?php echo htmlspecialchars($item['product_name']); ?></h4>
                        <p><?php echo htmlspecialchars($item['variation']); ?></p>
                    </div>
                    <div class="item-price">RM <?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
                </div>
                <?php
                    endwhile;
                else:
                ?>
                <p style="color:#888; font-size:0.9rem;">Your cart is empty.</p>
                <?php endif; ?>
            </div>

            <div class="discount-section">
                <input type="text" class="chk-input" placeholder="Discount code or gift card">
                <button class="apply-btn">Apply</button>
            </div>

            <div class="totals-section">
                <div class="totals-row">
                    <span>Subtotal</span>
                    <span>RM <?php echo number_format($sidebar_total, 2); ?></span>
                </div>
                <div class="totals-row">
                    <span>Shipping</span>
                    <span style="color: #888; font-size: 0.85rem;">Free Insured Shipping</span>
                </div>
                <div class="totals-row grand-total">
                    <span>Total</span>
                    <span><span class="currency">MYR</span> RM <?php echo number_format($sidebar_total, 2); ?></span>
                </div>
            </div>
        </aside>

    </main>

    <!-- SUCCESS MODAL -->
    <div id="payment-success-modal" class="modal-overlay" style="display: none;">
        <div class="modal-box success-box">
            <div class="check-circle">&#10004;</div>
            <h2>PAYMENT SUCCESSFUL</h2>
            <p>Your masterpiece is being prepared.</p>
            <p class="order-ref">Order Reference: <span id="final-order-id">#000000</span></p>
            <button class="pay-now-btn" style="margin-top:20px;" onclick="window.location.href='index.php'">Return to Home</button>
        </div>
    </div>

    <script>
        /* --- Show/hide payment detail panels when switching methods --- */
        const radios = document.querySelectorAll('.pay-radio');
        const panels = {
            card:    document.getElementById('card-details'),
            fpx:     document.getElementById('fpx-details'),
            ewallet: document.getElementById('ewallet-details'),
        };

        function updatePaymentPanels() {
            const selected = document.querySelector('.pay-radio:checked').value;
            Object.entries(panels).forEach(([key, el]) => {
                if (el) el.style.display = (key === selected) ? 'block' : 'none';
            });
        }

        radios.forEach(r => r.addEventListener('change', updatePaymentPanels));
        updatePaymentPanels(); // run once on load

        /* --- Validate only the active payment method's fields --- */
        function validatePaymentFields() {
            const method = document.querySelector('.pay-radio:checked').value;

            if (method === 'card') {
                const num  = document.getElementById('card-number').value.trim();
                const exp  = document.getElementById('card-expiry').value.trim();
                const cvv  = document.getElementById('card-cvv').value.trim();
                const name = document.getElementById('card-name').value.trim();
                if (!num || !exp || !cvv || !name) {
                    alert('Please fill in all credit card details.');
                    return false;
                }
            } else if (method === 'fpx') {
                const bank = document.getElementById('fpx-bank').value;
                if (!bank) {
                    alert('Please select your bank for FPX payment.');
                    return false;
                }
            } else if (method === 'ewallet') {
                const phone = document.getElementById('ewallet-phone').value.trim();
                if (!phone) {
                    alert('Please enter your Touch\'n Go registered phone number.');
                    return false;
                }
            }
            return true;
        }

        /* --- Main checkout handler --- */
        function processPayment(event) {
            event.preventDefault();

            const firstName = document.getElementById('chk-firstname').value.trim();
            const lastName  = document.getElementById('chk-lastname').value.trim();
            const fullName  = (firstName + ' ' + lastName).trim();
            const statusEl  = document.getElementById('checkout-status');
            const payBtn    = document.getElementById('pay-now-btn');

            if (!fullName) {
                alert('Please enter your name.');
                return;
            }

            // Validate whichever payment method is selected
            if (!validatePaymentFields()) return;

            payBtn.disabled = true;
            payBtn.textContent = 'Processing...';
            statusEl.style.display = 'block';
            statusEl.textContent = 'Placing your order, please wait...';

            const formData = new FormData();
            formData.append('full_name', fullName);

            fetch('place_order.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.text())
            .then(response => {
                const trimmed = response.trim();
                if (trimmed.startsWith('LBT-')) {
                    document.getElementById('final-order-id').textContent = trimmed;
                    document.getElementById('payment-success-modal').style.display = 'flex';
                } else {
                    alert('Order failed: ' + trimmed);
                    payBtn.disabled = false;
                    payBtn.textContent = 'Pay now';
                    statusEl.style.display = 'none';
                }
            })
            .catch(err => {
                alert('Network error: ' + err);
                payBtn.disabled = false;
                payBtn.textContent = 'Pay now';
                statusEl.style.display = 'none';
            });
        }
    </script>
</body>
</html>