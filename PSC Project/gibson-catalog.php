<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gibson Collection | Lobert Guitars</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- HEADER (Same as Index) -->
    <header id="main-header" class="full-size">
        <div class="header-left">
            <a href="index.php">
                <img src="LobertImages/pictureBrand/brand.png" alt="Lobert Logo" class="brand-logo">
            </a>
        </div>
        
        <nav class="header-center">
            <ul>
                <li><a href="index.php">HOME</a></li>
                <li><a href="about.php">ABOUT</a></li>
                <li><a href="contact.php">CONTACT</a></li>
            </ul>
        </nav>

        <div class="header-right">
            <img src="LobertImages/iconsUtility/cart.png" alt="Cart">
            <img src="LobertImages/iconsUtility/map.png" alt="Map">
            <button class="login-btn">LOGIN</button>
        </div>
    </header>

    <main class="catalog-container">
        <header class="catalog-header">
            <h1>GIBSON COLLECTION</h1>
            <p>Handcrafted excellence since 1894. Explore our curated selection of legendary Gibson models.</p>
        </header>

        <!-- GUITAR GRID (Strict 5-column layout) -->
        <div class="guitar-grid">
            <!-- Guitar 1 -->
            <a href="sg-supreme.php" class="guitar-card">
                <div class="guitar-image">
                    <img src="LobertImages/catalogGuitars/gibson/sg-supreme.webp" alt="Gibson SG Supreme">
                </div>
                <div class="guitar-info">
                    <h3>Gibson SG Supreme</h3>
                </div>
            </a>

            <!-- Guitar 2 -->
            <a href="lp-supreme.php" class="guitar-card">
                <div class="guitar-image">
                    <img src="LobertImages/catalogGuitars/gibson/lp-supreme-ebony.webp" alt="Les Paul Supreme">
                </div>
                <div class="guitar-info">
                    <h3>Les Paul Supreme</h3>
                </div>
            </a>

            <!-- Guitar 3 (Repeat this block for more guitars) -->
            <div class="guitar-card">
                <div class="guitar-image">
                    <img src="LobertImages/catalogGuitars/gibson/placeholder.png" alt="Guitar">
                </div>
                <div class="guitar-info">
                    <h3>Coming Soon</h3>
                </div>
            </div>
            
            <!-- Repeat to fill at least 5 to see the grid in action -->
        </div>
    </main>

    <!-- FOOTER (Same as Index) -->
    <footer id="main-footer">
        <div class="footer-bottom-line">
            <hr>
            <p>Copyright © 2026, Lobert Guitars All Rights Reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>