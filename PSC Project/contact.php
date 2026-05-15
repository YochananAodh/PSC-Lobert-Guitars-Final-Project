<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Lobert Guitars</title>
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
            <img src="LobertImages/iconsUtility/cart.png" alt="Cart">
            <img src="LobertImages/iconsUtility/map.png" alt="Map">
            <button class="login-btn">LOGIN</button>
        </div>
    </header>

    <main class="contact-page">
        <!-- HERO SECTION -->
        <section class="contact-hero">
            <h1>GET IN TOUCH</h1>
            <p>Whether it's a custom build, a repair, or a general inquiry—we're here to help.</p>
        </section>

        <!-- CONTACT FORM SECTION -->
        <section class="form-container">
            <div class="contact-card">
                <form id="contact-form" onsubmit="handleContactSubmit(event)">
                    <div class="input-row">
                        <input type="text" placeholder="First Name" required>
                        <input type="text" placeholder="Last Name" required>
                    </div>
                    <input type="email" placeholder="Email Address" required>
                    
                    <select id="inquiry-type" required onchange="toggleRepairFields()">
                        <option value="" disabled selected>Inquiry Type</option>
                        <option value="general">General Inquiry</option>
                        <option value="repair">Repair / Maintenance</option>
                        <option value="order">Order Status</option>
                    </select>

                    <!-- Hidden fields that appear only for repairs -->
                    <div id="repair-fields" style="display: none;">
                        <input type="text" placeholder="Guitar Model">
                        <textarea placeholder="Describe the issue..."></textarea>
                    </div>

                    <textarea placeholder="Your Message" rows="5" required></textarea>
                    <button type="submit" class="cta-button full-width">SEND MESSAGE</button>
                </form>
            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer id="main-footer">
        <div class="footer-bottom-line">
            <hr>
            <p>Copyright © 2026, Lobert Guitars All Rights Reserved.</p>
        </div>
    </footer>

    <!-- SUCCESS MODAL (Hidden by default) -->
    <div id="success-modal" class="modal-overlay">
        <div class="modal-box">
            <h2>MESSAGE SENT</h2>
            <p>Thank you for reaching out. Your Ticket ID is:</p>
            <h1 id="ticket-id" style="letter-spacing: 5px; margin: 20px 0; color: #fff;">#000000</h1>
            <button class="cta-button" onclick="closeSuccessModal()">BACK TO HOME</button>
        </div>
    </div>

    <script src="script.js"></script>
    <script>
        // Header Scroll Logic
        window.addEventListener('scroll', () => {
            const header = document.getElementById('main-header');
            header.className = window.scrollY > 50 ? 'minimized' : 'full-size';
        });

        // Toggle extra fields for repairs
        function toggleRepairFields() {
            const type = document.getElementById('inquiry-type').value;
            const repairDiv = document.getElementById('repair-fields');
            repairDiv.style.display = (type === 'repair') ? 'block' : 'none';
        }

        // Handle Form Submission — saves ticket to server via AJAX
        function handleContactSubmit(event) {
            event.preventDefault();
            const form = document.getElementById('contact-form');
            const inputs = form.querySelectorAll('input, select, textarea');
            const data = new FormData();
            // Pull values manually for reliability
            data.append('first_name', form.querySelector('input[placeholder="First Name"]').value.trim());
            data.append('last_name',  form.querySelector('input[placeholder="Last Name"]').value.trim());
            data.append('email',      form.querySelector('input[type="email"]').value.trim());
            data.append('inquiry',    document.getElementById('inquiry-type').value);
            // Last textarea = main message
            const textareas = form.querySelectorAll('textarea');
            data.append('message', textareas[textareas.length - 1].value.trim());

            fetch('submit_ticket.php', { method: 'POST', body: data })
            .then(r => r.text())
            .then(ticketId => {
                document.getElementById('ticket-id').textContent = ticketId;
                document.getElementById('success-modal').style.display = 'flex';
            })
            .catch(() => {
                // Fallback: show random ID if server unreachable
                const randomID = Math.floor(100000 + Math.random() * 900000);
                document.getElementById('ticket-id').textContent = "#" + randomID;
                document.getElementById('success-modal').style.display = 'flex';
            });
        }

        function closeSuccessModal() {
            window.location.href = 'index.php';
        }
    </script>
</body>
</html>