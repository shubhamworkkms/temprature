<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KMS Technologies - Premium Temperature Instruments</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
    <!-- Navigation CSS -->
    <link rel="stylesheet" href="css/nav.css">
    <!-- Footer CSS -->
    <link rel="stylesheet" href="css/footer.css">
    <!-- Theme Mode CSS -->
    <link rel="stylesheet" href="css/mode.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css?v=1.2">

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

    <!-- 3. Animated Hero Banner -->
    <section class="hero-3d-section">
        <!-- Background Video -->
        <video autoplay loop muted playsinline class="hero-bg-video" src="assets/Untitled design (3).mp4"></video>
        <div class="hero-video-overlay"></div>

        <!-- Floating background elements -->
        <div class="hero-bg-shapes">
            <div class="shape-wave"></div>
            <div class="shape-dots"></div>
        </div>

        <div class="container hero-container">
            <!-- Left Text Content -->
            <div class="hero-text-content">
                <h1 class="hero-title">
                    <span class="text-dark">SMART. SAFE. ACCURATE.</span><br>
                    <span class="text-purple">TEMPERATURE SCREENING</span><br>
                    <span class="text-purple">MADE SIMPLE.</span>
                </h1>
                <p class="hero-subtitle">Advanced non-contact infrared thermometer for<br>fast and accurate temperature detection.</p>
                <a href="#products" class="btn-primary">Know More</a>
            </div>

            <!-- Right 3D Visual -->
            <div class="hero-3d-visual">
                <div class="product-wrapper">
                    <!-- Thermometer Image -->
                    <img src="assets/product_thermometer2.png" alt="Digital Thermometer" class="hero-product-img">

                    <!-- Floating Plus Signs -->
                    <div class="plus-icon plus-1"><i class="fa-solid fa-plus"></i></div>
                    <div class="plus-icon plus-2"><i class="fa-solid fa-plus"></i></div>

                    <!-- 3D Feature Cards -->
                    <div class="feature-card card-1">
                        <div class="card-icon"><i class="fa-solid fa-stopwatch"></i></div>
                        <div class="card-details">
                            <h4>FAST MEASUREMENT</h4>
                            <p>Results in just 1 second</p>
                        </div>
                    </div>

                    <div class="feature-card card-2">
                        <div class="card-icon"><i class="fa-solid fa-users"></i></div>
                        <div class="card-details">
                            <h4>WIDE APPLICATION</h4>
                            <p>Ideal for offices, hospitals & more</p>
                        </div>
                    </div>

                    <div class="feature-card card-3">
                        <div class="card-icon"><i class="fa-solid fa-shield-halved"></i></div>
                        <div class="card-details">
                            <h4>SAFE & RELIABLE</h4>
                            <p>Built for continuous long-term use</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Beautiful feature floating icons -->
            <div class="presentation-features">
                <div class="p-feature animate-f1">
                    <div class="pf-icon"><i class="fa-solid fa-check"></i></div>
                    <span>Normal Temp</span>
                </div>
                <div class="p-feature animate-f2">
                    <div class="pf-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
                    <span>High Temp Alert</span>
                </div>
                <div class="p-feature animate-f3">
                    <div class="pf-icon"><i class="fa-solid fa-building"></i></div>
                    <span>Wide Application</span>
                </div>
                <div class="p-feature animate-f4">
                    <div class="pf-icon"><i class="fa-solid fa-shield-heart"></i></div>
                    <span>Safe & Reliable</span>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. About KMS Technologies -->
    <section id="about" class="about-section">
        <div class="container">
            <div class="about-layout">
                <!-- Left: Text Content -->
                <div class="about-text">
                    <h2 class="section-title" style="text-align:left;">About KMS Technologies</h2>
                    <p><strong>KMS Technologies</strong>,provides simple, reliable health and safety products for everyday use. We deal in everyday safety products like masks, sanitizers, sanitizer machines, infrared thermometers, digital thermometers, and oximeters. These are the things people actually use daily to stay safe and maintain hygiene, whether at home, the office, school, or the workplace. Our focus is simple: to give good quality products that work properly and don’t cost too much.</p>
                    <p>We keep things simple for our customers, so our products are easy to use and understand. If any help is needed, our team is always ready to support. We aim to make safety simple and practical for everyone.</p>
                    <div class="about-stats">
                        <div class="stat-item">
                            <span class="stat-number">10+</span>
                            <span class="stat-label">Years Experience</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">500+</span>
                            <span class="stat-label">Products Delivered</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">4</span>
                            <span class="stat-label">Certifications</span>
                        </div>
                    </div>
                    <a href="#products" class="btn-primary" style="margin-top:30px; display:inline-block;">Our Products</a>
                </div>

                <!-- Right: Animated Product Showcase -->
                <div class="about-image">
                    <div class="scene">
                        <div class="arrow"></div>
                        <div class="carousel">
                            <div class="card"><a href="products.php"><img class="product-img" src="assets/about/Product1.png" alt="Infrared thermometer"></a></div>
                            <div class="card"><a href="products.php"><img class="product-img" src="assets/about/Product2.png" alt="Pulse oximeter"></a></div>
                            <div class="card"><a href="products.php"><img class="product-img" src="assets/about/Product3.png" alt="Digital thermometer"></a></div>
                            <div class="card"><a href="products.php"><img class="product-img" src="assets/about/Product4.png" alt="Safety mask"></a></div>
                            <div class="card"><a href="products.php"><img class="product-img" src="assets/about/Product5.png" alt="PPE safety protection"></a></div>
                            <div class="card"><a href="products.php"><img class="product-img" src="assets/about/Product6.png" alt="Hand sanitizer"></a></div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="products" class="circular-products">
        <div class="container">
            <h2 class="section-title" style="text-align:center; display:block; margin-bottom: 60px;">Applications & Products</h2>

            <div class="ap-grid">
                <!-- Row 1: Shapes Left, Text Right -->
                <div class="ap-row">
                    <div class="ap-shapes-wrapper">
                        <!-- Upward Circle (Product) -->
                        <div class="circle-card product-upward">
                            <img src="assets/product_thermometer2.png" alt="Industrial Thermometer">
                            <div class="circle-text">
                                <h3>Infrared Thermometer</h3>
                                <p>Fast and accurate temperature checking without contact, safe and easy for daily use.</p>
                            </div>
                        </div>

                        <!-- Downward Circle (Product Use) -->
                        <div class="circle-card product-downward">
                            <img src="assets/product/oximeters.png" alt="Lab Usage">
                            <div class="circle-text">
                                <h3>Oximeter Monitoring</h3>
                                <p>Quick and accurate oxygen level and pulse rate measurement with our easy-to-use digital oximeter.</p>
                            </div>
                        </div>
                    </div>

                    <div class="ap-text-box">
                        <div class="ap-text-badge">PRECISION ACCURACY</div>
                        <h3>SMART MONITORING SOLUTIONS</h3>
                        <p>Our advanced health monitoring devices provide fast and accurate readings, helping maintain safety and hygiene in everyday environments. From infrared thermometers to oximeters, our products are designed for quick, contact-free use.</p>
                        <p>Whether for homes, offices, hospitals, or public spaces, KMS Technologies offers reliable and easy-to-use solutions you can trust for daily health monitoring.</p>
                        <a href="products.php" class="ap-link">Explore Technology <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>

                <!-- Row 2: Text Left, Shapes Right (Staggered) -->
                <div class="ap-row reverse">
                    <div class="ap-shapes-wrapper">
                        <!-- Downward Circle (Product Use) -->
                        <div class="circle-card product-downward">
                            <img src="assets/product_diffuser.png" alt="Industrial Usage">
                            <div class="circle-text">
                                <h3>Sanitizer Machine</h3>
                                <p>Touch-free sanitizer dispensing for clean hands, safe, simple, and easy for daily use.</p>
                            </div>
                        </div>

                        <!-- Upward Circle (Product) -->
                        <div class="circle-card product-upward">
                            <img src="assets/product/MASK.png" alt="Sensor Probe">
                            <div class="circle-text">
                                <h3>Face Mask</h3>
                                <p>Comfortable and breathable mask for daily use, helping protect you and maintain hygiene everywhere.</p>
                            </div>
                        </div>
                    </div>

                    <div class="ap-text-box">
                        <div class="ap-text-badge">HEALTH & SAFETY SOLUTIONS</div>
                        <h3>BUILT FOR DAILY USE</h3>
                        <p>Designed for everyday safety, our products help maintain hygiene and protect people in all environments. From masks and sanitizers to thermometers and oximeters, we offer reliable solutions you can trust.</p>
                        <p>Made with quality materials and easy-to-use designs, our products ensure comfort, accuracy, and long-term use. Whether at home, office, school, or workplace, we help you stay safe without hassle.</p>
                        <a href="products.php" class="ap-link">View Full Range <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. Orbital Gallery -->
    <section class="orbit-gallery-section" style="margin-top: 50px;">
        <div class="orbit-container">
            <!-- Inner circle -->
            <div class="orbit-center">
                <img src="assets/Blue_and_White_Modern_Gas_Station_Twitter_Post__2_-removebg-preview.png" alt="Center Orbit Image">
            </div>

            <!-- Outer ringing items -->
            <div class="orbit-ring">
                <!-- Item 1 (0deg) -->
                <div class="orbit-item" style="--angle: 0deg;">
                    <div class="orbit-item-content">
                        <img src="assets/product/sanitizer.png" alt="Sprayer">
                        <span class="orbit-label">Nano Portable<br>MiniFace Mist<br>Handy Sprayer</span>
                    </div>
                </div>
                <!-- Item 2 (60deg) -->
                <div class="orbit-item" style="--angle: 60deg;">
                    <div class="orbit-item-content">
                        <img src="assets/product_thermometer2.png" alt="Forehead Thermometer">
                        <span class="orbit-label">Non-Contact<br>Forehead Infrared Digital<br>Thermometer</span>
                    </div>
                </div>
                <!-- Item 3 (120deg) -->
                <div class="orbit-item" style="--angle: 120deg;">
                    <div class="orbit-item-content">
                        <img src="assets/product_sanitizer.png" alt="Hand Sanitizer">
                        <span class="orbit-label">Touch Free<br>Hand Sanitizer</span>
                    </div>
                </div>
                <!-- Item 4 (180deg) -->
                <div class="orbit-item" style="--angle: 180deg;">
                    <div class="orbit-item-content">
                        <img src="assets/product/temp.png" alt="IR Thermometer">
                        <span class="orbit-label">non-contact infrared<br>thermometer</span>
                    </div>
                </div>
                <!-- Item 5 (240deg) -->
                <div class="orbit-item" style="--angle: 240deg;">
                    <div class="orbit-item-content">
                        <img src="assets/product_oximeter.png" alt="Oximeter">
                        <span class="orbit-label">Oximeters</span>
                    </div>
                </div>
                <!-- Item 6 (300deg) -->
                <div class="orbit-item" style="--angle: 300deg;">
                    <div class="orbit-item-content">
                        <img src="assets/product/hand-free-sanitizer.png" alt="Diffuser">
                        <span class="orbit-label">Bulb Shaped<br>Diffuser</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. Why Choose Us -->
    <section class="why-choose-us">
        <div class="container">
            <h2 class="section-title">Why Choose us</h2>
            <p class="why-subtitle">We are always available with our high quality of products, here you will find all COVID 19 medical equipment. We will make you available all your requirement as soon as possible, you can also submit your requirement and expect the delivery very soon.</p>

            <div class="why-cards">
                <!-- Card 1: Top Rated (Blue) -->
                <div class="why-card theme-blue">
                    <div class="why-icon-box">
                        <i class="fa-solid fa-award"></i>
                    </div>
                    <div class="why-content">
                        <h3>Top Rated Company</h3>
                        <p>KMS Technologies is a top rated company you can easily connect with us & can buy your required products.</p>
                        <a href="about-us.php" class="btn-read-more">Read More</a>
                    </div>
                </div>

                <!-- Card 2: Superior Quality (Cyan) -->
                <div class="why-card theme-cyan">
                    <div class="why-icon-box">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div class="why-content">
                        <h3>Superior Quality</h3>
                        <p>We at KMS Technologies offer superior quality of products, offering quality products is our main motive.</p>
                        <a href="about-us.php" class="btn-read-more">Read More</a>
                    </div>
                </div>

                <!-- Card 3: Cost-Effective (Green) -->
                <div class="why-card theme-green">
                    <div class="why-icon-box">
                        <i class="fa-solid fa-leaf"></i>
                    </div>
                    <div class="why-content">
                        <h3>Cost-Effective</h3>
                        <p>We offer cost effective products, We offer doorstep delivery to our valuable clients.</p>
                        <a href="about-us.php" class="btn-read-more">Read More</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. Certifications Gallery -->
    <section class="certifications-gallery">
        <div class="container">
            <span class="badge" style="display:inline-block; padding:8px 20px; background:rgba(76, 175, 80, 0.2); color:#4CAF50; border-radius:30px; font-weight:600; font-size:0.9rem; margin-bottom:20px; border:1px solid rgba(76, 175, 80, 0.4);"><i class="fa-solid fa-shield-halved"></i> Trust & Assurance</span>
            <h2 class="section-title">All our products are CE and ISO certified, ROHS compliant and FDA approved.</h2>

            <div class="cert-pdf-grid">
                <div class="cert-pdf" onclick="openPdfModal('assets/pdf/pdf1.pdf')">
                    <div class="pdf-click-overlay"></div>
                    <iframe src="assets/pdf/pdf1.pdf#toolbar=0&navpanes=0&scrollbar=0" title="CE Certificate"></iframe>
                </div>
                <div class="cert-pdf" onclick="openPdfModal('assets/pdf/pdf2.pdf')">
                    <div class="pdf-click-overlay"></div>
                    <iframe src="assets/pdf/pdf2.pdf#toolbar=0&navpanes=0&scrollbar=0" title="ISO Certificate"></iframe>
                </div>
                <div class="cert-pdf" onclick="openPdfModal('assets/pdf/pdf3.pdf')">
                    <div class="pdf-click-overlay"></div>
                    <iframe src="assets/pdf/pdf3.pdf#toolbar=0&navpanes=0&scrollbar=0" title="ROHS Certificate"></iframe>
                </div>
                <div class="cert-pdf" onclick="openPdfModal('assets/pdf/pdf4.pdf')">
                    <div class="pdf-click-overlay"></div>
                    <iframe src="assets/pdf/pdf4.pdf#toolbar=0&navpanes=0&scrollbar=0" title="FDA Certificate"></iframe>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>




    <!-- PDF Modal -->
    <div id="pdfModal" class="pdf-modal">
        <span class="pdf-close-btn" onclick="closePdfModal()">&times;</span>
        <div class="pdf-modal-content">
            <iframe id="pdfModalIframe" src="" frameborder="0"></iframe>
        </div>
    </div>

    <script>
        function openPdfModal(pdfUrl) {
            document.getElementById('pdfModalIframe').src = pdfUrl + '#toolbar=0&navpanes=0&scrollbar=0';
            document.getElementById('pdfModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closePdfModal() {
            document.getElementById('pdfModal').classList.remove('active');
            setTimeout(() => {
                document.getElementById('pdfModalIframe').src = '';
            }, 300);
            document.body.style.overflow = 'auto';
        }

        document.getElementById('pdfModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closePdfModal();
            }
        });

        // Hamburger Menu Logic
        const hamburger = document.getElementById('hamburger');
        const navLinks = document.getElementById('navLinks');
        if (hamburger && navLinks) {
            hamburger.addEventListener('click', () => {
                navLinks.classList.toggle('active');
            });
        }
    </script>
</body>

</html>