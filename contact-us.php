<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us — KMS Technologies</title>
    <meta name="description" content="Get in touch with KMS Technologies. Visit our office in Greater Noida or fill out our contact form for inquiries about temperature instruments.">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Base CSS first (defines CSS variables) -->
    <link rel="stylesheet" href="css/style.css">
    <!-- Navigation CSS -->
    <link rel="stylesheet" href="css/nav.css">
    <!-- Footer CSS -->
    <link rel="stylesheet" href="css/footer.css">
    <!-- Theme Mode CSS -->
    <link rel="stylesheet" href="css/mode.css">
    <!-- Contact CSS -->
    <link rel="stylesheet" href="css/contact.css">

    <!-- Theme Initialization (Prevents Flashing) -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('kms_theme');
            if (savedTheme === 'dark' || (!savedTheme && window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark-mode');
            }
        })();
    </script>
</head>

<body>

    <?php include 'nav.php'; ?>

    <!-- HERO SECTION -->
    <section class="contact-hero">
        <div class="contact-hero-overlay"></div>
        <div class="container">
            <nav class="contact-breadcrumb">
                <a href="index.php"><i class="fa-solid fa-house"></i> Home</a>
                <span class="bc-sep">></span>
                <span class="bc-active">Contact Us</span>
            </nav>
            <div class="contact-hero-content">
                <h1>CONTACT <span>US</span></h1>
                <p>Have a question or need a quote? Our team is here to provide fast and accurate solutions for your projects.</p>
            </div>
        </div>

    </section>

    <!-- INTRO TEXT -->
    <section class="contact-intro">
        <div class="container">
            <p>We work with clients across India on temperature screening instruments, medical devices, and healthcare accessories.
                Whether you need a quote, have a technical question, or want to discuss a requirement, our team typically responds within
                <strong>one business day</strong>. Fill out the form below or reach us directly by phone or email.
            </p>
        </div>
    </section>

    <!-- INFO CARDS -->
    <section class="contact-cards-section">
        <div class="container">
            <div class="contact-cards">

                <div class="contact-card">
                    <div class="cc-icon">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <h3>OUR OFFICE</h3>
                    <p>Cabin No. -111, SL Tower, Commercial Belt,<br>Alpha-1, Greater Noida, Uttar Pradesh- 201310</p>
                    <p class="cc-gst"><strong>GST: 09ACNPT8056E1Z1</strong></p>
                </div>

                <div class="contact-card">
                    <div class="cc-icon">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <h3>EMAIL US</h3>
                    <p><a href="mailto:info@kmstechnologies.co.in">info@kmstechnologies.co.in</a></p>
                </div>

                <div class="contact-card">
                    <div class="cc-icon">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                    <h3>CALL US</h3>
                    <p><a href="tel:+919311719666">+91 9311719666</a></p>
                </div>

            </div>
        </div>
    </section>

    <!-- FORM + MAP -->
    <section class="contact-form-section">
        <div class="container">
            <div class="contact-form-grid">

                <!-- Left: Form -->
                <div class="contact-form-box">
                    <h2>Get in Touch</h2>
                    <p class="form-sub">Fill out the form below and we'll get back to you shortly.</p>

                    <form action="send_mail.php" method="POST" class="contact-form" id="contactForm">
                        <div class="form-row">
                            <div class="form-group">
                                <input type="text" name="name" placeholder="Your Name *" required>
                            </div>
                            <div class="form-group">
                                <input type="email" name="email" placeholder="Email Address *" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <input type="tel" name="phone" placeholder="Phone Number *" required>
                            </div>
                            <div class="form-group">
                                <input type="text" name="subject" placeholder="Subject *" required>
                            </div>
                        </div>
                        <div class="form-group full-width">
                            <textarea name="message" rows="5" placeholder="Your Message"></textarea>
                        </div>
                        <button type="submit" class="btn-send">
                            SEND MESSAGE <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </form>
                </div>

                <!-- Right: Map -->
                <div class="contact-map-box">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3504.2344019985997!2d77.30736!3d28.5534!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce5d0e8d1b1e7%3A0xb40a3de4c6b5ef6d!2sSL%20Tower%2C%20Alpha%201%2C%20Greater%20Noida%2C%20Uttar%20Pradesh%20201310!5e0!3m2!1sen!2sin!4v1617000000000!5m2!1sen!2sin"
                        width="100%"
                        height="100%"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="KMS Technologies Location">
                    </iframe>
                </div>

            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <!-- PDF Modal (needed by footer) -->
    <div id="pdfModal" class="pdf-modal">
        <span class="pdf-close-btn" onclick="closePdfModal()">&times;</span>
        <div class="pdf-modal-content">
            <iframe id="pdfModalIframe" src="" frameborder="0"></iframe>
        </div>
    </div>

    <script>
        // Hamburger Menu Logic
        const hamburger = document.getElementById('hamburger');
        const navLinks = document.getElementById('navLinks');
        if (hamburger && navLinks) {
            hamburger.addEventListener('click', () => {
                navLinks.classList.toggle('active');
            });
        }

        // Form submit feedback
        const form = document.getElementById('contactForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const btn = form.querySelector('.btn-send');
                const originalBtnHtml = btn.innerHTML;
                
                // Set loading state
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Sending...';
                btn.style.pointerEvents = 'none';
                btn.style.opacity = '0.7';

                const formData = new FormData(form);

                fetch('send_mail.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        btn.innerHTML = '<i class="fa-solid fa-circle-check"></i> ' + data.message;
                        btn.style.background = 'var(--primary-green)';
                        btn.style.opacity = '1';
                        form.reset();
                    } else {
                        btn.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i> Error';
                        btn.style.background = 'var(--accent-red, #ff4444)';
                        btn.style.opacity = '1';

                        let errorMsg = data.message || 'An error occurred. Please try again.';
                        if (data.debug) {
                            console.log('SMTP Debug info:', data.debug);
                            errorMsg += "\n\nDebug Info (see console for details):\n" + data.debug.substring(0, 300) + "...";
                        }
                        alert(errorMsg);
                    }
                    
                    setTimeout(() => {
                        btn.innerHTML = originalBtnHtml;
                        btn.style.background = '';
                        btn.style.pointerEvents = 'auto';
                        btn.style.opacity = '1';
                    }, 5000);
                })
                .catch(error => {
                    console.error('Error:', error);
                    btn.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i> Error';
                    btn.style.background = 'var(--accent-red, #ff4444)';
                    btn.style.opacity = '1';
                    alert('An error occurred while sending the message. Please check your connection.');
                    
                    setTimeout(() => {
                        btn.innerHTML = originalBtnHtml;
                        btn.style.background = '';
                        btn.style.pointerEvents = 'auto';
                        btn.style.opacity = '1';
                    }, 5000);
                });
            });
        }
    </script>

</body>

</html>