<?php
session_start();
require 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $action   = $_POST['form_action'];

    if ($action == 'signup') {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $check = $conn->query("SELECT * FROM users WHERE email='$email'");
        if ($check->num_rows > 0) {
            $message = "Email already exists! Please sign in.";
        } else {
            $sql = "INSERT INTO users (email, password) VALUES ('$email', '$hashed_password')";
            if ($conn->query($sql) === TRUE) {
                $message = "Account created successfully! You can now sign in.";
            } else {
                $message = "Error: " . $conn->error;
            }
        }
    } elseif ($action == 'signin') {
        if ($email === 'admin@lobert.com' && $password === '1234') {
            $_SESSION['admin_logged_in'] = true;
            header("Location: admin.php");
            exit();
        } else {
            $result = $conn->query("SELECT * FROM users WHERE email='$email'");
            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
                if (password_verify($password, $user['password'])) {
                    $message = "Welcome back, " . $email . "!";
                } else {
                    $message = "Invalid password!";
                }
            } else {
                $message = "No account found with that email.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lobert Guitars | Premium String & Co</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- ================================================================
         HEADER
    ================================================================ -->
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
            <a href="cart.php"><img src="LobertImages/iconsUtility/cart.png" alt="Cart"></a>
            <img src="LobertImages/iconsUtility/map.png" alt="Map" id="map-icon" onclick="document.getElementById('showroom').scrollIntoView({behavior:'smooth'})">
            <button class="login-btn">LOGIN</button>
        </div>
    </header>

    <!-- ================================================================
         HERO SLIDER
    ================================================================ -->
    <section id="hero-slider">
        <div class="slider-wrapper">
            <div class="slide active" style="background-image: url('LobertImages/sliderImages/sliderDarkReveal.png');">
                <div class="slide-content">
                    <h2>DEFINED BY SHADOWS.</h2>
                    <p>The new SG Midnight Series. Precision engineering, refined in darkness.</p>
                    <a href="gibson-catalog.php"><button class="cta-button">EXPLORE MIDNIGHT</button></a>
                </div>
            </div>
            <div class="slide" style="background-image: url('LobertImages/sliderImages/sliderJojoCollaboration.png');">
                <div class="slide-content">
                    <h2>JOJO'S BIZARRE ADVENTURES</h2>
                    <p>Your spirit, your sound. All-new limited edition models in collaboration with Araki Hirohiko.</p>
                    <button class="cta-button" onclick="document.getElementById('brand-boxes').scrollIntoView({behavior:'smooth'})">CHOOSE YOUR STAND</button>
                </div>
            </div>
            <div class="slide" style="background-image: url('LobertImages/sliderImages/sliderNewStore.png');">
                <div class="slide-content">
                    <h2>GRAND OPENING</h2>
                    <p>Join us for the grand opening of our new showroom!</p>
                    <button class="cta-button" onclick="document.getElementById('showroom').scrollIntoView({behavior:'smooth'})">VIEW DETAILS</button>
                </div>
            </div>
            <div class="slide" style="background-image: url('LobertImages/sliderImages/sliderRefundsRepairs.webp');">
                <div class="slide-content">
                    <h2>HAVING ISSUES?</h2>
                    <p>Experienced professionals are here to assist you.</p>
                    <a href="contact.php"><button class="cta-button">CONTACT US</button></a>
                </div>
            </div>
        </div>
        <div class="slider-arrow left" onclick="moveSlide(-1)">&#10094;</div>
        <div class="slider-arrow right" onclick="moveSlide(1)">&#10095;</div>
    </section>

    <!-- ================================================================
         BRAND BOXES
    ================================================================ -->
    <section id="brand-boxes">
        <div class="guitar-box" style="background-image: url('LobertImages/guitarboxes/guitarboxGibson.jpg');">
            <div class="box-overlay">
                <img src="LobertImages/footerGuitarBrand/logoGibson.webp" alt="Gibson" class="box-logo">
                <a href="gibson-catalog.php"><button class="box-btn">EXPLORE GIBSON</button></a>
            </div>
        </div>
        <div class="guitar-box" style="background-image: url('LobertImages/guitarboxes/guitarboxFender.webp');">
            <div class="box-overlay">
                <img src="LobertImages/footerGuitarBrand/logoFender.png" alt="Fender" class="box-logo">
                <a href="fender-catalog.php"><button class="box-btn">EXPLORE FENDER</button></a>
            </div>
        </div>
        <div class="guitar-box" style="background-image: url('LobertImages/guitarboxes/guitarboxPRS.jpeg');">
            <div class="box-overlay">
                <img src="LobertImages/footerGuitarBrand/logoPrs.png" alt="PRS" class="box-logo">
                <a href="prs-catalog.php"><button class="box-btn">EXPLORE PRS</button></a>
            </div>
        </div>
    </section>

    <!-- ================================================================
         SHOWROOM SECTION (NEW)
    ================================================================ -->
    <section class="showroom-section-new" id="showroom">

        <div class="showroom-heading">
            <p class="showroom-eyebrow">FIND US</p>
            <h2>OUR SHOWROOMS</h2>
            <p class="showroom-sub">Visit us in person and play before you buy. Our staff are guitarists first.</p>
        </div>

        <div class="showroom-cards-grid">

            <!-- CARD 1: PENANG -->
            <div class="showroom-card-new">
                <div class="showroom-photo-wrap">
                    <img src="LobertImages/pictureRealStore/realstoreOne.png"
                         alt="Lobert Guitars Penang Flagship Store"
                         class="showroom-photo">
                    <span class="showroom-badge">Flagship</span>
                </div>
                <div class="showroom-card-body">
                    <h3 class="showroom-city">Penang</h3>
                    <p class="showroom-store-name">Lobert Guitars — Penang Flagship</p>

                    <div class="showroom-detail-list">
                        <div class="showroom-detail-row">
                            <span>18-G, Jalan Burmah, Georgetown,<br>10050 Penang, Malaysia</span>
                        </div>
                        <div class="showroom-detail-row">
                            <span>+60 12-478 8463</span>
                        </div>
                        <div class="showroom-detail-row">
                            <div class="hours-block">
                                <div class="hours-line">
                                    <span class="hours-day">Mon – Fri</span>
                                    <span class="hours-time">10:00 AM – 9:00 PM</span>
                                </div>
                                <div class="hours-line">
                                    <span class="hours-day">Sat – Sun</span>
                                    <span class="hours-time">11:00 AM – 7:00 PM</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <a href="https://maps.google.com/?q=18+Jalan+Burmah+Georgetown+Penang"
                       target="_blank" rel="noopener noreferrer"
                       class="showroom-directions-btn">GET DIRECTIONS</a>
                </div>
            </div>

            <!-- CARD 2: KUALA LUMPUR -->
            <div class="showroom-card-new">
                <div class="showroom-photo-wrap">
                    <img src="LobertImages/pictureRealStore/realstoreTwo.png"
                         alt="Lobert Guitars Kuala Lumpur Studio"
                         class="showroom-photo">
                    <span class="showroom-badge">Studio</span>
                </div>
                <div class="showroom-card-body">
                    <h3 class="showroom-city">Kuala Lumpur</h3>
                    <p class="showroom-store-name">Lobert Guitars — KL Studio</p>

                    <div class="showroom-detail-list">
                        <div class="showroom-detail-row">
                            <span>G-05, Bangsar Shopping Centre,<br>285, Jalan Maarof, 59000 KL, Malaysia</span>
                        </div>
                        <div class="showroom-detail-row">
                            <span>+60 12-264 3209</span>
                        </div>
                        <div class="showroom-detail-row">
                            <div class="hours-block">
                                <div class="hours-line">
                                    <span class="hours-day">Mon – Fri</span>
                                    <span class="hours-time">11:00 AM – 10:00 PM</span>
                                </div>
                                <div class="hours-line">
                                    <span class="hours-day">Sat – Sun</span>
                                    <span class="hours-time">10:00 AM – 10:00 PM</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <a href="https://maps.google.com/?q=Bangsar+Shopping+Centre+Kuala+Lumpur"
                       target="_blank" rel="noopener noreferrer"
                       class="showroom-directions-btn">GET DIRECTIONS</a>
                </div>
            </div>

        </div>
    </section>

    <!-- ================================================================
         FOOTER
    ================================================================ -->
    <footer id="main-footer">
        <div class="footer-expanded-content">
            <div class="footer-section brand-info">
                <h2 class="footer-logo">About Us</h2>
                <div class="footer-links-grid">
                    <a href="about.php">Get to Know Us</a>
                    <a href="contact.php">Contact Us</a>
                </div>
            </div>
            <div class="footer-section">
                <h4>AUTHORIZED DEALERS</h4>
                <div class="brand-logos-row">
                    <a href="https://www.gibson.com/" target="_blank" rel="noopener noreferrer">
                        <img src="LobertImages/footerGuitarBrand/logoGibson.webp" alt="Gibson">
                    </a>
                    <a href="https://www.fender.com/" target="_blank" rel="noopener noreferrer">
                        <img src="LobertImages/footerGuitarBrand/logoFender.png" alt="Fender">
                    </a>
                    <a href="https://prsguitars.com/" target="_blank" rel="noopener noreferrer">
                        <img src="LobertImages/footerGuitarBrand/logoPrs.png" alt="PRS">
                    </a>
                </div>
            </div>
            <div class="footer-section newsletter-right">
                <h4>Lobert Newsletter</h4>
                <div class="newsletter-input-container">
                    <input type="email" placeholder="Email">
                    <button class="arrow-submit">&rarr;</button>
                </div>
                <div class="social-icons-row">
                    <a href="https://www.instagram.com/lobert_guitar?igsh=MmIyYW1wbmZpMDht" target="_blank" rel="noopener noreferrer">
                        <img src="LobertImages/footerSocialMedia/instagram.png" alt="Instagram">
                    </a>
                    <img src="LobertImages/footerSocialMedia/facebook.png" alt="Facebook">
                    <img src="LobertImages/footerSocialMedia/whatsapp.png" alt="WhatsApp">
                </div>
            </div>
        </div>
        <div class="footer-bottom-line">
            <hr>
            <p>Copyright &copy; 2026, Lobert Guitars All Rights Reserved.</p>
        </div>
    </footer>

    <!-- ================================================================
         LOGIN MODAL
    ================================================================ -->
    <div id="login-modal-overlay" class="modal-overlay">
        <div class="modal-box">
            <img src="LobertImages/iconsUtility/closeX.png" class="close-btn" id="close-login" alt="Close">
            <h2 id="modal-title">SIGN IN</h2>

            <form id="login-form" method="POST" action="index.php">
                <input type="hidden" id="form-action" name="form_action" value="signin">

                <div class="input-group">
                    <input type="email" id="login-email" name="email" placeholder="Email" required>
                </div>

                <div class="input-group password-group">
                    <input type="password" id="login-password" name="password" placeholder="Password" required>
                    <img src="LobertImages/iconsUtility/eyeHidden.png" id="toggle-password-eye" class="eye-icon" alt="Show Password">
                </div>

                <button type="submit" id="submit-btn" class="cta-button full-width">SIGN IN</button>
            </form>

            <p class="toggle-text">
                <span id="toggle-msg">Don't have an account?</span>
                <a href="#" id="toggle-mode-link">Sign Up</a>
            </p>
        </div>
    </div>

    <!-- ================================================================
         SCRIPTS
    ================================================================ -->
    <script>
        // --- Header Scroll ---
        window.addEventListener('scroll', () => {
            const header = document.getElementById('main-header');
            header.className = window.scrollY > 50 ? 'minimized' : 'full-size';
        });

        // --- Hero Slider ---
        let currentSlide = 0;
        const slides = document.querySelectorAll('.slide');

        function showSlide(index) {
            slides.forEach(s => s.classList.remove('active'));
            currentSlide = (index + slides.length) % slides.length;
            slides[currentSlide].classList.add('active');
        }

        function moveSlide(step) { showSlide(currentSlide + step); }
        setInterval(() => moveSlide(1), 6000);

        // --- Login Modal ---
        const loginBtn     = document.querySelector('.login-btn');
        const modalOverlay = document.getElementById('login-modal-overlay');
        const closeBtn     = document.getElementById('close-login');

        loginBtn.addEventListener('click', () => { modalOverlay.style.display = 'flex'; });
        closeBtn.addEventListener('click', () => { modalOverlay.style.display = 'none'; });
        modalOverlay.addEventListener('click', (e) => {
            if (e.target === modalOverlay) modalOverlay.style.display = 'none';
        });

        // --- Toggle Sign In / Sign Up ---
        let isSignUpMode = false;
        const toggleModeLink = document.getElementById('toggle-mode-link');
        const modalTitle     = document.getElementById('modal-title');
        const toggleMsg      = document.getElementById('toggle-msg');
        const submitBtn      = document.getElementById('submit-btn');

        toggleModeLink.addEventListener('click', (e) => {
            e.preventDefault();
            isSignUpMode = !isSignUpMode;
            const actionInput = document.getElementById('form-action');

            if (isSignUpMode) {
                modalTitle.textContent    = 'SIGN UP';
                submitBtn.textContent     = 'CREATE ACCOUNT';
                toggleMsg.textContent     = 'Already have an account?';
                toggleModeLink.textContent = 'Sign In';
                actionInput.value         = 'signup';
            } else {
                modalTitle.textContent    = 'SIGN IN';
                submitBtn.textContent     = 'SIGN IN';
                toggleMsg.textContent     = "Don't have an account?";
                toggleModeLink.textContent = 'Sign Up';
                actionInput.value         = 'signin';
            }
        });

        // --- Hold-to-Reveal Password ---
        const passwordInput = document.getElementById('login-password');
        const eyeIcon       = document.getElementById('toggle-password-eye');

        eyeIcon.addEventListener('mousedown', () => {
            passwordInput.type = 'text';
            eyeIcon.src        = 'LobertImages/iconsUtility/eyeVisible.png';
            eyeIcon.style.opacity = '1';
        });

        const hidePassword = () => {
            passwordInput.type = 'password';
            eyeIcon.src        = 'LobertImages/iconsUtility/eyeHidden.png';
            eyeIcon.style.opacity = '0.35';
        };

        eyeIcon.addEventListener('mouseup', hidePassword);
        eyeIcon.addEventListener('mouseleave', hidePassword);
    </script>

    <?php if ($message != ""): ?>
    <script>
        alert("<?php echo addslashes($message); ?>");
        document.getElementById('login-modal-overlay').style.display = 'flex';
    </script>
    <?php endif; ?>

</body>
</html>