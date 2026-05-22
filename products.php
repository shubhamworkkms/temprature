<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Products — KMS Technologies</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Base CSS -->
    <link rel="stylesheet" href="css/style.css">
    <!-- Navigation CSS -->
    <link rel="stylesheet" href="css/nav.css">
    <!-- Footer CSS -->
    <link rel="stylesheet" href="css/footer.css">
    <!-- Theme Mode CSS -->
    <link rel="stylesheet" href="css/mode.css">
    <!-- Products CSS -->
    <link rel="stylesheet" href="css/products.css">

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

    <!-- HERO SECTION (Based on Projects Image) -->
    <section class="products-hero">
        <div class="products-hero-overlay"></div>
        <div class="container">
            <nav class="products-breadcrumb">
                <a href="index.php">Home</a>
                <span class="bc-sep">></span>
                <span class="bc-active">Products</span>
            </nav>
            <div class="products-hero-content">
                <h1>OUR <span>PRODUCTS</span></h1>
                <p>Showcase of Our Premium Range of Safety and Hygiene Solutions Across India.</p>
            </div>
        </div>
        <!-- Stats Bar below Hero -->
        <div class="products-stats-bar">
            <div class="container">
                <div class="p-stats-grid">
                    <div class="p-stat-item">
                        <span class="p-stat-num">999+</span>
                        <span class="p-stat-label">PRODUCTS DELIVERED</span>
                    </div>
                    <div class="p-stat-divider"></div>
                    <div class="p-stat-item">
                        <span class="p-stat-num">10+</span>
                        <span class="p-stat-label">YEARS EXPERIENCE</span>
                    </div>
                    <div class="p-stat-divider"></div>
                    <div class="p-stat-item">
                        <span class="p-stat-num">999+</span>
                        <span class="p-stat-label">HAPPY CLIENTS</span>
                    </div>
                    <div class="p-stat-divider"></div>
                    <div class="p-stat-item">
                        <span class="p-stat-num">20+</span>
                        <span class="p-stat-label">STATES COVERED</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PRODUCT CONTROLS (Search & Filter) -->
    <section class="product-controls-section">
        <div class="container">
            <div class="product-controls-wrapper">
                <div class="filter-group">
                    <div class="category-filters">
                        <button class="cat-btn active" data-category="all">All</button>
                        <button class="cat-btn" data-category="electronics">Electronics</button>
                        <button class="cat-btn" data-category="mask">Mask</button>
                        <button class="cat-btn" data-category="sanitizers">Sanitizers</button>
                        <button class="cat-btn" data-category="ppe">PPE</button>
                    </div>
                    <div class="sort-wrapper">
                        <i class="fa-solid fa-arrow-up-wide-short"></i>
                        <select id="priceSort" class="control-select">
                            <option value="default" selected>Sort by Price</option>
                            <option value="low-high">Price: Low to High</option>
                            <option value="high-low">Price: High to Low</option>
                        </select>
                    </div>
                </div>
                <div class="search-group">
                    <div class="search-wrapper">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="productSearch" placeholder="Search products..." class="control-input">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PRODUCT LIST SECTION -->
    <section class="products-list-section">
        <div class="container">
            <div class="products-grid">

                <!-- Product Card 1 -->
                <div class="product-card" data-category="electronics">
                    <div class="pc-image" id="gallery-1">
                        <div class="pc-main-gallery">
                            <img src="assets/slider_img_1.png" alt="Steel Structure" style="cursor: zoom-in;" onclick="openZoomModal(this.src)">
                            <div class="pc-gallery-dots">
                                <span class="pc-dot active" onclick="changeProductGallery(1, 'assets/slider_img_1.png', 0)"></span>
                                <span class="pc-dot" onclick="changeProductGallery(1, 'assets/slider_img_1.png', 1)"></span>
                                <span class="pc-dot" onclick="changeProductGallery(1, 'assets/slider_img_1.png', 2)"></span>
                                <span class="pc-dot" onclick="changeProductGallery(1, 'assets/slider_img_1.png', 3)"></span>
                                <span class="pc-dot" onclick="changeProductGallery(1, 'assets/slider_img_1.png', 4)"></span>
                            </div>
                        </div>
                        <div class="pc-gallery-thumbs">
                            <div class="pc-thumb active" onclick="changeProductGallery(1, 'assets/slider_img_1.png', 0)"><img src="assets/slider_img_1.png"></div>
                            <div class="pc-thumb" onclick="changeProductGallery(1, 'assets/slider_img_1.png', 1)"><img src="assets/slider_img_1.png"></div>
                            <div class="pc-thumb" onclick="changeProductGallery(1, 'assets/slider_img_1.png', 2)"><img src="assets/slider_img_1.png"></div>
                            <div class="pc-thumb" onclick="changeProductGallery(1, 'assets/slider_img_1.png', 3)"><img src="assets/slider_img_1.png"></div>
                            <div class="pc-thumb" onclick="changeProductGallery(1, 'assets/slider_img_1.png', 4)"><img src="assets/slider_img_1.png"></div>
                        </div>
                    </div>
                    <div class="pc-details">
                        <span class="pc-category-tag">Electronics</span>
                        <h2 class="pc-brand">KMS PREMIUM</h2>
                        <h3 class="pc-name">Industrial Shed</h3>
                        <div class="pc-info-section">
                            <h4>PRODUCT DETAILS</h4>
                            <p>High-tensile steel structure with multi-layer coating for maximum durability and corrosion resistance in industrial environments.</p>
                        </div>

                        <div class="pc-footer">
                            <div class="pc-price">
                                <span class="pc-currency">Rs.</span>
                                <span class="pc-amount">15,000</span>
                            </div>
                            <div class="pc-action-buttons" style="display:flex; flex-direction:column; gap:10px; align-items:flex-end;">
                                <button class="pc-details-btn" onclick="openDetailsModal('prod-thermometer')">DETAILS</button>
                                <a href="javascript:void(0)" class="pc-buy-btn" onclick="openQuoteModal('Industrial Shed')">ENQUIRE NOW</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Card 2 -->
                <div class="product-card" data-category="electronics">
                    <div class="pc-image" id="gallery-2">
                        <div class="pc-main-gallery">
                            <img src="assets/product_diffuser.png" alt="Air Diffuser" style="cursor: zoom-in;" onclick="openZoomModal(this.src)">
                            <div class="pc-gallery-dots">
                                <span class="pc-dot active" onclick="changeProductGallery(2, 'assets/product_diffuser.png', 0)"></span>
                                <span class="pc-dot" onclick="changeProductGallery(2, 'assets/product_diffuser.png', 1)"></span>
                                <span class="pc-dot" onclick="changeProductGallery(2, 'assets/product_diffuser.png', 2)"></span>
                                <span class="pc-dot" onclick="changeProductGallery(2, 'assets/product_diffuser.png', 3)"></span>
                                <span class="pc-dot" onclick="changeProductGallery(2, 'assets/product_diffuser.png', 4)"></span>
                            </div>
                        </div>
                        <div class="pc-gallery-thumbs">
                            <div class="pc-thumb active" onclick="changeProductGallery(2, 'assets/product_diffuser.png', 0)"><img src="assets/product_diffuser.png"></div>
                            <div class="pc-thumb" onclick="changeProductGallery(2, 'assets/product_diffuser.png', 1)"><img src="assets/product_diffuser.png"></div>
                            <div class="pc-thumb" onclick="changeProductGallery(2, 'assets/product_diffuser.png', 2)"><img src="assets/product_diffuser.png"></div>
                            <div class="pc-thumb" onclick="changeProductGallery(2, 'assets/product_diffuser.png', 3)"><img src="assets/product_diffuser.png"></div>
                            <div class="pc-thumb" onclick="changeProductGallery(2, 'assets/product_diffuser.png', 4)"><img src="assets/product_diffuser.png"></div>
                        </div>
                    </div>
                    <div class="pc-details">
                        <span class="pc-category-tag">Electronics</span>
                        <h2 class="pc-brand">KMS TURBO</h2>
                        <h3 class="pc-name">Roof Ventilator</h3>
                        <div class="pc-info-section">
                            <h4>PRODUCT DETAILS</h4>
                            <p>Ultra-efficient natural air ventilation system designed for warehouses and factories to maintain optimal temperature levels.</p>
                        </div>

                        <div class="pc-footer">
                            <div class="pc-price">
                                <span class="pc-currency">Rs.</span>
                                <span class="pc-amount">4,500</span>
                            </div>
                            <div class="pc-action-buttons" style="display:flex; flex-direction:column; gap:10px; align-items:flex-end;">
                                <button class="pc-details-btn" onclick="openDetailsModal('prod-ventilator')">DETAILS</button>
                                <a href="javascript:void(0)" class="pc-buy-btn" onclick="openQuoteModal('Roof Ventilator')">ENQUIRE NOW</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Card 3 -->
                <div class="product-card" data-category="electronics">
                    <div class="pc-image" id="gallery-3">
                        <div class="pc-main-gallery">
                            <img src="assets/product_oximeter.png" alt="Steel Structure" style="cursor: zoom-in;" onclick="openZoomModal(this.src)">
                            <div class="pc-gallery-dots">
                                <span class="pc-dot active" onclick="changeProductGallery(3, 'assets/product_oximeter.png', 0)"></span>
                                <span class="pc-dot" onclick="changeProductGallery(3, 'assets/product/oximeter3.png', 1)"></span>
                                <span class="pc-dot" onclick="changeProductGallery(3, 'assets/product/oximeter_warrenty.png', 2)"></span>
                                <span class="pc-dot" onclick="changeProductGallery(3, 'assets/product/oximeter_price.png', 3)"></span>
                                <span class="pc-dot" onclick="changeProductGallery(3, 'assets/product/oximeter2.png', 4)"></span>
                                <span class="pc-dot" onclick="changeProductGallery(3, 'assets/product/oximeter1.png', 5)"></span>
                            </div>
                        </div>
                        <div class="pc-gallery-thumbs">
                            <div class="pc-thumb active" onclick="changeProductGallery(3, 'assets/product_oximeter.png', 0)"><img src="assets/product_oximeter.png"></div>
                            <div class="pc-thumb" onclick="changeProductGallery(3, 'assets/product/oximeter3.png', 1)"><img src="assets/product/oximeter3.png"></div>
                            <div class="pc-thumb" onclick="changeProductGallery(3, 'assets/product/oximeter_warrenty.png', 2)"><img src="assets/product/oximeter_warrenty.png"></div>
                            <div class="pc-thumb" onclick="changeProductGallery(3, 'assets/product/oximeter_price.png', 3)"><img src="assets/product/oximeter_price.png"></div>
                            <div class="pc-thumb" onclick="changeProductGallery(3, 'assets/product/oximeter2.png', 4)"><img src="assets/product/oximeter2.png"></div>
                            <div class="pc-thumb" onclick="changeProductGallery(3, 'assets/product/oximeter1.png', 5)"><img src="assets/product/oximeter1.png"></div>
                        </div>
                    </div>
                    <div class="pc-details">
                        <span class="pc-category-tag">Electronics</span>
                        <h2 class="pc-brand">PULSE OXIMETER</h2>
                        <h3 class="pc-name">Oximeter</h3>
                        <div class="pc-info-section">
                            <h4>PRODUCT DETAILS</h4>
                            <p>Pulse Oximeter is a non-invasive, lightweight medical device used to monitor the oxygen saturation level of your blood and pulse rate.</p>
                        </div>

                        <div class="pc-feature-icons">
                            <div class="pc-feature-item">
                                <div class="pc-feature-icon-wrapper">
                                    <i class="fa-solid fa-heart"></i>
                                </div>
                                <span>PR&SPO2</span>
                            </div>
                            <div class="pc-feature-item">
                                <div class="pc-feature-icon-wrapper">
                                    <i class="fa-solid fa-power-off"></i>
                                </div>
                                <span>Auto Power off</span>
                            </div>
                            <div class="pc-feature-item">
                                <div class="pc-feature-icon-wrapper">
                                    <i class="fa-solid fa-battery-half"></i>
                                </div>
                                <span>Low Battery indication</span>
                            </div>
                            <div class="pc-feature-item">
                                <div class="pc-feature-icon-wrapper">
                                    <div class="feature-cert-stack">
                                        <i class="fa-solid fa-certificate"></i>
                                        <i class="fa-solid fa-check feature-check-overlay"></i>
                                    </div>
                                </div>
                                <span>Quality Guarantee</span>
                            </div>
                        </div>

                        <div class="pc-footer">
                            <div class="pc-price">
                                <span class="pc-currency">Rs.</span>
                                <span class="pc-amount">2,999</span>

                            </div>
                            <div class="pc-action-buttons" style="display:flex; flex-direction:column; gap:10px; align-items:flex-end;">
                                <button class="pc-details-btn" onclick="openDetailsModal('prod-oximeter')">DETAILS</button>
                                <a href="javascript:void(0)" class="pc-buy-btn" onclick="openQuoteModal('Pulse Oximeter')">ENQUIRE NOW</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Card 4: Mask -->
                <div class="product-card" data-category="mask">
                    <div class="pc-image" id="gallery-4">
                        <div class="pc-main-gallery">
                            <img src="assets/product/MASK.png" alt="Face Mask" style="cursor: zoom-in;" onclick="openZoomModal(this.src)">
                        </div>
                    </div>
                    <div class="pc-details">
                        <span class="pc-category-tag">Mask</span>
                        <h2 class="pc-brand">KMS PROTECT</h2>
                        <h3 class="pc-name">3-Ply Premium Mask</h3>
                        <div class="pc-info-section">
                            <h4>PRODUCT DETAILS</h4>
                            <p>High-quality 3-layer protection mask with soft ear loops and breathable fabric for long-term comfort and safety.</p>
                        </div>
                        <div class="pc-footer">
                            <div class="pc-price">
                                <span class="pc-currency">Rs.</span>
                                <span class="pc-amount">150</span>
                            </div>
                            <div class="pc-action-buttons" style="display:flex; flex-direction:column; gap:10px; align-items:flex-end;">
                                <button class="pc-details-btn" onclick="openDetailsModal('prod-mask')">DETAILS</button>
                                <a href="javascript:void(0)" class="pc-buy-btn" onclick="openQuoteModal('3-Ply Premium Mask')">ENQUIRE NOW</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Card 5: Sanitizer -->
                <div class="product-card" data-category="sanitizers">
                    <div class="pc-image" id="gallery-5">
                        <div class="pc-main-gallery">
                            <img src="assets/product/sanitizer.png" alt="Hand Sanitizer" style="cursor: zoom-in;" onclick="openZoomModal(this.src)">
                        </div>
                    </div>
                    <div class="pc-details">
                        <span class="pc-category-tag">Sanitizers</span>
                        <h2 class="pc-brand">KMS HYGIENE</h2>
                        <h3 class="pc-name">Instant Hand Sanitizer</h3>
                        <div class="pc-info-section">
                            <h4>PRODUCT DETAILS</h4>
                            <p>75% Alcohol-based instant hand sanitizer with moisturizing aloe vera. Kills 99.9% of germs without water.</p>
                        </div>
                        <div class="pc-footer">
                            <div class="pc-price">
                                <span class="pc-currency">Rs.</span>
                                <span class="pc-amount">250</span>
                            </div>
                            <div class="pc-action-buttons" style="display:flex; flex-direction:column; gap:10px; align-items:flex-end;">
                                <button class="pc-details-btn" onclick="openDetailsModal('prod-sanitizer')">DETAILS</button>
                                <a href="javascript:void(0)" class="pc-buy-btn" onclick="openQuoteModal('Instant Hand Sanitizer')">ENQUIRE NOW</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Card 6: PPE Kit -->
                <div class="product-card" data-category="ppe">
                    <div class="pc-image" id="gallery-6">
                        <div class="pc-main-gallery">
                            <img src="assets/product/ppe/full-body.jfif" alt="PPE Kit" style="cursor: zoom-in;" onclick="openZoomModal(this.src)">
                            <div class="pc-gallery-dots">
                                <span class="pc-dot active" onclick="changeProductGallery(6, 'assets/product/ppe/full-body.jfif', 0)"></span>
                                <span class="pc-dot" onclick="changeProductGallery(6, 'assets/product/ppe/all-cloths.png', 1)"></span>
                                <span class="pc-dot" onclick="changeProductGallery(6, 'assets/product/ppe/color.jfif', 2)"></span>
                                <span class="pc-dot" onclick="changeProductGallery(6, 'assets/product/ppe/foot.jfif', 3)"></span>
                                <span class="pc-dot" onclick="changeProductGallery(6, 'assets/product/ppe/gloves.png', 4)"></span>
                            </div>
                        </div>
                        <div class="pc-gallery-thumbs">
                            <div class="pc-thumb active" onclick="changeProductGallery(6, 'assets/product/ppe/full-body.jfif', 0)"><img src="assets/product/ppe/full-body.jfif"></div>
                            <div class="pc-thumb" onclick="changeProductGallery(6, 'assets/product/ppe/all-cloths.png', 1)"><img src="assets/product/ppe/all-cloths.png"></div>
                            <div class="pc-thumb" onclick="changeProductGallery(6, 'assets/product/ppe/color.jfif', 2)"><img src="assets/product/ppe/color.jfif"></div>
                            <div class="pc-thumb" onclick="changeProductGallery(6, 'assets/product/ppe/foot.jfif', 3)"><img src="assets/product/ppe/foot.jfif"></div>
                            <div class="pc-thumb" onclick="changeProductGallery(6, 'assets/product/ppe/gloves.png', 4)"><img src="assets/product/ppe/gloves.png"></div>
                        </div>
                    </div>
                    <div class="pc-details">
                        <span class="pc-category-tag">PPE</span>
                        <h2 class="pc-brand">KMS PROTECT</h2>
                        <h3 class="pc-name">PPE KIT with Full Body Coverall</h3>
                        <div class="pc-info-section">
                            <h4>PRODUCT DETAILS</h4>
                            <p>Complete protective equipment kit designed to safeguard against health risks. Includes full-body coverall, gloves, shoe covers, and more.</p>
                        </div>
                        <div class="pc-footer">
                            <div class="pc-price">
                                <span class="pc-currency">Rs.</span>
                                <span class="pc-amount">500</span>
                            </div>
                            <div class="pc-action-buttons" style="display:flex; flex-direction:column; gap:10px; align-items:flex-end;">
                                <button class="pc-details-btn" onclick="openDetailsModal('prod-ppe')">DETAILS</button>
                                <a href="javascript:void(0)" class="pc-buy-btn" onclick="openQuoteModal('PPE KIT with Full Body Coverall')">ENQUIRE NOW</a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>



    <!-- Zoom Modal -->
    <div id="zoomModal" class="zoom-modal" onclick="if(event.target === this || event.target.className === 'zoom-close') closeZoomModal()">
        <span class="zoom-close">&times;</span>
        <img class="zoom-modal-content" id="zoomedImg">
    </div>

    <!-- Details Modal -->
    <div id="detailsModal" class="details-modal" onclick="if(event.target === this || event.target.className === 'details-close') closeDetailsModal()">
        <div class="details-modal-content">
            <span class="details-close" onclick="closeDetailsModal()">&times;</span>
            <div class="details-tabs">
                <button class="details-tab-btn active" id="tabBtnSpecs" onclick="switchTab('specs')">SPECIFICATIONS</button>
                <button class="details-tab-btn" id="tabBtnDesc" onclick="switchTab('desc')">DESCRIPTION</button>
            </div>
            <div class="details-tab-body">
                <div class="details-tab-content active" id="tab-specs">
                    <table class="specs-table">
                        <tbody id="specsTableBody">
                            <!-- Injected via JS -->
                        </tbody>
                    </table>
                </div>
                <div class="details-tab-content" id="tab-desc">
                    <div id="descBody" class="desc-content">
                        <!-- Injected via JS -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const hamburger = document.getElementById('hamburger');
        const navLinks = document.getElementById('navLinks');
        if (hamburger && navLinks) {
            hamburger.addEventListener('click', () => navLinks.classList.toggle('active'));
        }

        function changeProductGallery(galleryId, newSrc, index) {
            const gallery = document.getElementById('gallery-' + galleryId);
            if (!gallery) return;

            // Fade effect for main image
            const mainImg = gallery.querySelector('.pc-main-gallery img');
            mainImg.style.opacity = 0;
            setTimeout(() => {
                mainImg.src = newSrc;
                mainImg.style.opacity = 1;
            }, 150);

            // Update active dot
            const dots = gallery.querySelectorAll('.pc-dot');
            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === index);
            });

            // Update active thumb
            const thumbs = gallery.querySelectorAll('.pc-thumb');
            thumbs.forEach((thumb, i) => {
                thumb.classList.toggle('active', i === index);
            });
        }

        // Zoom Modal Logic
        const zoomModal = document.getElementById('zoomModal');
        const zoomModalImg = document.getElementById('zoomedImg');

        function openZoomModal(src) {
            zoomModalImg.src = src;
            zoomModal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeZoomModal() {
            zoomModal.classList.remove('active');
            document.body.style.overflow = '';
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                if (zoomModal && zoomModal.classList.contains('active')) closeZoomModal();
                if (detailsModal && detailsModal.classList.contains('active')) closeDetailsModal();
            }
        });

        // Details Modal Logic
        const detailsModal = document.getElementById('detailsModal');
        const specsTableBody = document.getElementById('specsTableBody');
        const descBody = document.getElementById('descBody');

        function openDetailsModal(productId) {
            if (!detailsModal || !specsTableBody || !descBody) return;

            // Show loading state
            specsTableBody.innerHTML = '<tr><td>Loading...</td></tr>';
            descBody.innerHTML = '<p>Loading...</p>';
            detailsModal.classList.add('active');
            document.body.style.overflow = 'hidden';

            // Switch to specs tab by default
            switchTab('specs');

            // Fetch data
            fetch(`details.php?id=${productId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        specsTableBody.innerHTML = `<tr><td>Error: ${data.error}</td></tr>`;
                        descBody.innerHTML = `<p>Error: ${data.error}</p>`;
                        return;
                    }

                    // Populate Specifications Table
                    let specsHtml = '';
                    for (const [key, value] of Object.entries(data.specifications)) {
                        specsHtml += `<tr><td>${key}</td><td>${value}</td></tr>`;
                    }
                    specsTableBody.innerHTML = specsHtml;

                    // Populate Description
                    descBody.innerHTML = data.description;
                })
                .catch(err => {
                    console.error('Error fetching details:', err);
                    specsTableBody.innerHTML = `<tr><td>Failed to load data.</td></tr>`;
                    descBody.innerHTML = `<p>Failed to load data.</p>`;
                });
        }

        function closeDetailsModal() {
            if (detailsModal) {
                detailsModal.classList.remove('active');
                document.body.style.overflow = '';
            }
        }

        function switchTab(tabId) {
            document.querySelectorAll('.details-tab-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.details-tab-content').forEach(content => content.classList.remove('active'));

            if (tabId === 'specs') {
                const btn = document.getElementById('tabBtnSpecs');
                const content = document.getElementById('tab-specs');
                if (btn) btn.classList.add('active');
                if (content) content.classList.add('active');
            } else {
                const btn = document.getElementById('tabBtnDesc');
                const content = document.getElementById('tab-desc');
                if (btn) btn.classList.add('active');
                if (content) content.classList.add('active');
            }
        }

        // SEARCH & SORT & CATEGORY LOGIC
        const productSearch = document.getElementById('productSearch');
        const priceSort = document.getElementById('priceSort');
        const catBtns = document.querySelectorAll('.cat-btn');
        const productGrid = document.querySelector('.products-grid');
        const initialCards = Array.from(document.querySelectorAll('.product-card'));
        let activeCategory = 'all';

        // Category filter functionality
        catBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                catBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                activeCategory = btn.getAttribute('data-category');
                filterAndSortProducts();
            });
        });

        // Search functionality
        productSearch.addEventListener('input', filterAndSortProducts);

        // Sort functionality
        priceSort.addEventListener('change', filterAndSortProducts);

        function filterAndSortProducts() {
            const searchTerm = productSearch.value.toLowerCase();
            const sortType = priceSort.value;

            // 1. Filter
            let filteredCards = initialCards.filter(card => {
                const name = card.querySelector('.pc-name').textContent.toLowerCase();
                const brand = card.querySelector('.pc-brand').textContent.toLowerCase();
                const description = card.querySelector('.pc-info-section p').textContent.toLowerCase();
                const category = card.getAttribute('data-category');

                const matchesSearch = name.includes(searchTerm) ||
                    brand.includes(searchTerm) ||
                    description.includes(searchTerm);

                const matchesCategory = activeCategory === 'all' || category === activeCategory;

                const isVisible = matchesSearch && matchesCategory;

                if (isVisible) {
                    card.style.display = 'grid';
                } else {
                    card.style.display = 'none';
                }

                return isVisible;
            });

            // 2. Sort
            if (sortType === 'low-high') {
                filteredCards.sort((a, b) => getPrice(a) - getPrice(b));
            } else if (sortType === 'high-low') {
                filteredCards.sort((a, b) => getPrice(b) - getPrice(a));
            }

            // 3. Re-append
            productGrid.innerHTML = '';
            filteredCards.forEach(card => productGrid.appendChild(card));

            // Re-show message if no results
            if (filteredCards.length === 0) {
                productGrid.innerHTML = '<div class="no-results" style="text-align:center; padding: 40px; color: #666; font-size: 1.1rem; width: 100%;">No products found matching your criteria.</div>';
            }
        }

        function getPrice(card) {
            const priceText = card.querySelector('.pc-amount').textContent.replace(/,/g, '');
            return parseFloat(priceText);
        }
    </script>
</body>

</html>