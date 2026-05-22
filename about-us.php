<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us — KMS Technologies</title>
    <meta name="description" content="Learn about KMS Technologies — a premier supplier of non-contact infrared thermometers, oximeters, sanitizers and healthcare instruments in Greater Noida, India.">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Base CSS (defines CSS variables) -->
    <link rel="stylesheet" href="css/style.css">
    <!-- Navigation CSS -->
    <link rel="stylesheet" href="css/nav.css">
    <!-- Footer CSS -->
    <link rel="stylesheet" href="css/footer.css">
    <!-- Theme Mode CSS -->
    <link rel="stylesheet" href="css/mode.css">
    <!-- About CSS -->
    <link rel="stylesheet" href="css/about.css">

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

    <section class="about-hero">
        <div class="container">
            <nav class="about-breadcrumb" aria-label="breadcrumb">
                <a href="index.php"><i class="fa-solid fa-house"></i> Home</a>
                <span class="bc-sep">></span>
                <span class="bc-active">About Us</span>
            </nav>
        </div>
    </section>

    <!-- ===== ABOUT INTRO ===== -->
    <section class="about-intro-section">
        <div class="container">
            <h1 class="about-section-title"><span>KMS TECHNOLOGIES </span> &nbsp; Health & Safety Products in India</h1>

            <div class="about-intro-grid">
                <!-- Left: Text -->
                <div class="about-intro-text">
                    <p><strong>KMS Technologies</strong> began in 2020 in <strong>Greater Noida</strong> with a clear idea to make everyday safety products easy to find and simple to use. Since then, we’ve been supplying face masks, hand sanitizers, sanitizer machines, infrared and digital thermometers, and oximeters for regular use.</p>

                    <p>In daily life, people just want products that work without any confusion. That’s what we try to offer. Our items are made for normal use at home, in offices, schools, hospitals, or even small shops. You don’t need any special knowledge to use them.</p>

                    <p>We pay attention to basic things that matter good quality, simple design, and comfort. Our products are made to give correct readings and work properly over time. Whether you are checking temperature or keeping hands clean, the process stays easy.</p>

                    <p>Today, many customers across India choose KMS Technologies because they know what they are getting simple, useful, and dependable products for daily safety and hygiene.</p>

                    <a href="contact-us.php" class="about-btn-cta">GET A QUOTE</a>
                </div>

                <!-- Right: Image -->
                <div class="about-intro-img">
                    <div class="about-img-card">
                        <img src="assets/slider_img_1.png" alt="KMS Technologies Presentation">
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- ===== MISSION & VISION ===== -->
    <section class="about-mission-section">
        <div class="container">
            <h2 class="about-section-title">MISSION, VISION &amp; VALUES</h2>
            <div class="mission-grid">

                <div class="mission-card">
                    <h3>Our Mission</h3>
                    <p>Our mission is to ensure people and workplace safety, as well as environmental safety, by providing reliable products. We do this through emphasizing quality and care.</p>
                </div>

                <div class="mission-card">
                    <h3>Our Vision</h3>
                    <p>Our vision for the future involves making safety easy and dependable for all. It’s our goal to develop with integrity, continue refining our products, and contribute to a more secure workplace and a healthier environment.</p>
                </div>

                <div class="mission-card">
                    <h3>Our Core Values</h3>
                    <p>Values form the basis of our activities. Safety is our first priority; we ensure high-quality products while continuing to innovate and always keeping our customers satisfied. These values enable us to act responsibly in all projects.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- ===== WHY CHOOSE US ===== -->
    <section class="about-why-section">
        <div class="container">
            <h2 class="about-section-title">WHY CHOOSE KMS TECHNOLOGIES</h2>
            <div class="why-grid" style="margin-top: 50px;">
                <!-- Left: Text Content -->
                <div class="why-text-content">
                    <p> KMS Technologies is your partner of choice for supplying reliable safety and hygiene products for your day-to-day needs. We manufacture an extensive array of products including face masks, temperature measuring instruments, and disinfectants that are easy to use. </p>
                    <p> Quality and timely delivery of products have always been at the heart of KMS Technologies. Our products undergo rigorous testing before hitting the market. This ensures our products meet your needs and deliver accurate results where required. Our products are suitable for use in both personal and commercial settings.</p>
                    <p> Furthermore, we provide efficient and uninterrupted services to our valued customers. The safety and hygiene products supplied by KMS Technologies are guaranteed to bring positive results to your business and improve the overall safety and hygiene standards.</p>
                </div>
                <!-- Right: Narrative Animated Visual -->
                <div class="why-visual" style="box-shadow: none; background: transparent;">
                    <div class="narrative-visual">

                        <!-- Background Effects -->
                        <div class="tech-glow-orb"></div>

                        <!-- Scene 1: Mask -->
                        <div class="scene scene-1">
                            <div class="scene-anim-container scene-1-anim">
                                <i class="fa-solid fa-viruses virus virus-left"></i>
                                <div class="shield-mask">
                                    <i class="fa-solid fa-mask"></i>
                                </div>
                                <i class="fa-solid fa-viruses virus virus-right"></i>
                            </div>
                            <h4 class="scene-title">Virus Protection</h4>
                            <p class="scene-desc">Wear a mask to shield and return the virus, keeping your respiratory system safe.</p>
                        </div>

                        <!-- Scene 2: Sanitizer -->
                        <div class="scene scene-2">
                            <div class="scene-anim-container scene-2-anim">
                                <div class="hand-container">
                                    <i class="fa-solid fa-hand hand-icon"></i>
                                    <i class="fa-solid fa-bacterium germ-1"></i>
                                    <i class="fa-solid fa-bacterium germ-2"></i>
                                </div>
                                <div class="sanitizer-bottle">
                                    <i class="fa-solid fa-pump-medical"></i>
                                </div>
                            </div>
                            <h4 class="scene-title">Hand Hygiene</h4>
                            <p class="scene-desc">If attacked on hands, use sanitizer to eliminate germs and protect yourself.</p>
                        </div>

                        <!-- Scene 3: PPE -->
                        <div class="scene scene-3">
                            <div class="scene-anim-container scene-3-anim">
                                <i class="fa-solid fa-biohazard hazard-bg"></i>
                                <div class="ppe-suit">
                                    <i class="fa-solid fa-user-shield"></i>
                                    <div class="protective-bubble"></div>
                                </div>
                            </div>
                            <h4 class="scene-title">Full Body Scan Check</h4>
                            <p class="scene-desc">When going to a dirty place, wear Personal Protective Equipment (PPE) to prevent the virus.</p>
                        </div>

                        <!-- Scene 4: Thermometer -->
                        <div class="scene scene-4">
                            <div class="scene-anim-container scene-4-anim">
                                <i class="fa-solid fa-head-side-mask patient"></i>
                                <div class="thermometer-scan">
                                    <i class="fa-solid fa-temperature-half"></i>
                                    <div class="scan-beam"></div>
                                    <div class="temp-result">98.6°F</div>
                                </div>
                            </div>
                            <h4 class="scene-title">Temperature Check</h4>
                            <p class="scene-desc">Measure temperature using a non-contact infrared thermometer for fast and accurate detection.</p>
                        </div>

                        <!-- Scene 5: Oximeter -->
                        <div class="scene scene-5">
                            <div class="scene-anim-container scene-5-anim">
                                <i class="fa-solid fa-hand-pointer finger-ox"></i>
                                <div class="oximeter-device">
                                    <i class="fa-solid fa-heart-pulse"></i>
                                    <div class="spo2-result">99% SpO₂</div>
                                </div>
                            </div>
                            <h4 class="scene-title">Oxygen Level Checking</h4>
                            <p class="scene-desc">Measure the oxygen level using an oximeter to ensure your respiratory health is optimal.</p>
                        </div>

                    </div>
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
        const hamburger = document.getElementById('hamburger');
        const navLinks = document.getElementById('navLinks');
        if (hamburger && navLinks) {
            hamburger.addEventListener('click', () => navLinks.classList.toggle('active'));
        }
    </script>

</body>

</html>