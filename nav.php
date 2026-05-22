<!-- 1. Top Nav Contact and Email -->
<div class="top-bar">
    <div class="container">
        <div class="contact-info">
            <a href="tel:+919311719666"><span><i class="fa-solid fa-phone"></i> +91 9311719666</span></a>
            <a href="mailto:info@kmstechnologies.co.in"><span><i class="fa-solid fa-envelope"></i> info@kmstechnologies.co.in</span></a>
        </div>
        <div class="social-info">
            <span>Leading the industry in temperature precision</span>
            <a href="javascript:void(0)" class="quote-btn" onclick="openQuoteModal()">Get Quote</a>
        </div>
    </div>
</div>

<!-- 2. Navbar: Logo, Home, About, Products, Contact Us -->
<nav class="navbar">
    <div class="container">
        <a href="index.php" class="nav-logo">
            <img src="assets/logo/kms_logo.png" alt="KMS Technologies Logo">
        </a>
        <ul class="nav-links" id="navLinks">
            <li><a href="index.php">Home</a></li>
            <li><a href="about-us.php">About Us</a></li>
            <li><a href="products.php">Products</a></li>
            <li><a href="contact-us.php">Contact Us</a></li>
        </ul>
        <div class="nav-actions">
            <?php include 'mode.php'; ?>
            <div class="hamburger" id="hamburger">
                <i class="fa-solid fa-bars"></i>
            </div>
        </div>
    </div>
</nav>