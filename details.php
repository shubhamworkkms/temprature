<?php
// details.php
// This file stores the specifications and descriptions for each product.
// It returns JSON data when a valid product ID is requested via GET.

header('Content-Type: application/json');

$product_details = [
    'prod-thermometer' => [
        'specifications' => [
            'Product Type' => 'Infrared Thermometer',
            'Model' => 'KMS-IR550',
            'Temperature Range' => '-50°C to 550°C (-58°F to 1022°F)',
            'Accuracy' => '±1.5% or ±1.5°C',
            'Resolution' => '0.1°C or 0.1°F',
            'Response Time' => '500ms',
            'Distance to Spot Ratio' => '12:1',
            'Emissivity' => '0.95 Preset',
            'Power Source' => '9V Battery (Included)',
            'Weight' => '170g',
            'Country of Origin' => 'India'
        ],
        'description' => '<p>The KMS Premium Infrared Thermometer is a high-precision, non-contact temperature measurement tool designed for industrial, mechanical, and HVAC applications.</p><strong>Professional Features:</strong><ul><li><strong>Instant Readings:</strong> Ultra-fast response time of 500ms for efficient workflow.</li><li><strong>Laser Guidance:</strong> Built-in laser pointer for precise targeting of measurement areas.</li><li><strong>Backlit LCD:</strong> High-contrast display ensures readability in low-light environments.</li><li><strong>Wide Range:</strong> Capable of measuring extreme temperatures from -50°C up to 550°C.</li></ul><p>Ideal for monitoring electrical panels, engine temperatures, and food storage without physical contact.</p>'
    ],
    'prod-ventilator' => [
        'specifications' => [
            'Product Type' => 'Wind Driven Roof Ventilator',
            'Material' => 'High-Grade Aluminum / Stainless Steel (SS 304)',
            'Sizes Available' => '21", 24", 28", 32"',
            'Vane Count' => '36-48 Vanes (Model Dependent)',
            'Base Material' => 'FRP / Polycarbonate matching sheet',
            'Rotation Speed' => 'High rotation at low wind speed',
            'Maintenance' => 'Zero Maintenance (Permanent Lubrication)',
            'Warranty' => '5 Years Limited Warranty',
            'Application' => 'Factories, Warehouses, Workshops'
        ],
        'description' => '<p>The KMS TURBO Roof Ventilator is an eco-friendly ventilation solution that operates entirely on wind energy. It effectively removes hot air, smoke, and pollutants from industrial interiors without consuming electricity.</p><strong>Key Benefits:</strong><ul><li><strong>Cost Saving:</strong> Zero operating cost and high return on investment.</li><li><strong>Durability:</strong> Weatherproof design ensures long-lasting performance even in coastal or high-heat areas.</li><li><strong>Health & Safety:</strong> Improves indoor air quality and worker productivity by maintaining a fresh environment.</li><li><strong>Leak-Proof:</strong> Precision-engineered base ensures 100% water-tight installation.</li></ul>'
    ],
    'prod-oximeter' => [
        'specifications' => [
            'Product Type' => 'Fingertip Pulse Oximeter',
            'Display' => 'Dual Color OLED Display',
            'SpO2 Range' => '0% - 100%',
            'SpO2 Accuracy' => '±2% (Between 70% - 100%)',
            'Pulse Rate Range' => '30 - 250 BPM',
            'Pulse Rate Accuracy' => '±2 BPM',
            'Battery Life' => 'Approx. 20 hours of continuous use',
            'Sensors' => 'Infrared sensor with high stability',
            'Weight' => '50g (including batteries)'
        ],
        'description' => '<p>Monitor your health with precision using the KMS Pulse Oximeter. Designed for fast and accurate measurement of blood oxygen levels and heart rate.</p><strong>Advanced Functionality:</strong><ul><li><strong>One-Touch Operation:</strong> Simple interface suitable for all age groups.</li><li><strong>Multi-Directional Display:</strong> Rotating screen allows you to read results from any angle.</li><li><strong>Alarm System:</strong> Visual and audible alerts for low oxygen or high/low pulse rates.</li><li><strong>Energy Efficient:</strong> Auto-shutoff feature extends battery life significantly.</li></ul>'
    ],
    'prod-mask' => [
        'specifications' => [
            'Product Type' => '3-Ply Surgical Face Mask',
            'Filtration Efficiency' => 'BFE ≥ 99% / PFE ≥ 98%',
            'Material' => 'Non-woven, Melt-blown fabric',
            'Layers' => '3 Layers (Outer, Filter, Inner)',
            'Ear Loops' => 'Soft Elastic, Latex-Free',
            'Nose Clip' => 'Adjustable internal metal strip',
            'Certification' => 'ISO, CE Certified',
            'Packaging' => 'Box of 50 Pcs / Individually wrapped'
        ],
        'description' => '<p>KMS Protect 3-Ply Masks provide superior respiratory protection for daily use. Engineered with a high-density melt-blown filter layer for maximum safety.</p><strong>Key Features:</strong><ul><li><strong>Breathable Comfort:</strong> Low breathing resistance fabric for long-term wear.</li><li><strong>Skin Friendly:</strong> Hypoallergenic inner layer prevents irritation.</li><li><strong>Fluid Resistant:</strong> Outer layer protects against splashes and droplets.</li><li><strong>Secure Fit:</strong> Form-fitting design ensures minimal leakage around the edges.</li></ul>'
    ],
    'prod-sanitizer' => [
        'specifications' => [
            'Product Type' => 'Alcohol-Based Hand Sanitizer',
            'Alcohol Content' => '75% Isopropyl Alcohol (v/v)',
            'Formulation' => 'WHO Recommended Formula',
            'Fragrance' => 'Mild Lemon / Aloe Vera',
            'Dry Time' => 'Instant Dry (10-15 seconds)',
            'Skin Care' => 'Enriched with Glycerin and Aloe Vera',
            'Sizes' => '100ml, 500ml, 5L Can',
            'Safety' => 'Non-sticky, kills 99.9% germs'
        ],
        'description' => '<p>Keep your hands clean and protected with KMS Hygiene Instant Sanitizer. Our hospital-grade formula ensures complete protection against bacteria and viruses.</p><strong>Usage Benefits:</strong><ul><li><strong>Moisturizing:</strong> Prevents skin dryness even with frequent use.</li><li><strong>Portable:</strong> Available in multiple sizes for home, office, or travel.</li><li><strong>No Rinse:</strong> Powerful disinfection without the need for water or soap.</li></ul>'
    ],
    'prod-n95' => [
        'specifications' => [
            'Product Type' => 'N95 Respirator Mask',
            'Filtration Efficiency' => '≥ 95%',
            'Material' => 'Non-woven fabric, Melt-blown filter',
            'Layers' => '5 Layers',
            'Certification' => 'NIOSH Approved / CE Certified'
        ],
        'description' => '<p>Premium N95 respirator mask offering high-level protection against airborne particles, dust, and viruses.</p>'
    ],
    'prod-kn95' => [
        'specifications' => [
            'Product Type' => 'KN95 Protective Mask',
            'Filtration Efficiency' => '≥ 95%',
            'Layers' => '4 Layers',
            'Packaging' => 'Pack of 5'
        ],
        'description' => '<p>Comfortable and breathable KN95 masks designed for daily use, providing excellent barrier protection.</p>'
    ],
    'prod-blue-mask' => [
        'specifications' => [
            'Product Type' => 'Disposable 3-Ply Blue Mask',
            'Material' => 'Spunbond and Meltblown',
            'Packaging' => 'Box of 50 Pcs'
        ],
        'description' => '<p>Standard 3-ply disposable surgical masks suitable for general hygiene and medical environments.</p>'
    ],
    'prod-kids-mask' => [
        'specifications' => [
            'Product Type' => 'Kids Face Mask',
            'Size' => 'Small (Ages 3-12)',
            'Packaging' => 'Pack of 10'
        ],
        'description' => '<p>Specially sized masks for children, featuring fun prints and soft ear loops for comfortable all-day wear.</p>'
    ],
    'prod-face-shield' => [
        'specifications' => [
            'Product Type' => 'Medical Grade Face Shield',
            'Material' => 'PET Anti-fog clear plastic',
            'Visor Thickness' => '0.3mm'
        ],
        'description' => '<p>Full-face protection shield guarding against splashes and droplets. Lightweight and comfortable with a foam headband.</p>'
    ],
    'prod-auto-dispenser' => [
        'specifications' => [
            'Product Type' => 'Automatic Hand Sanitizer Dispenser',
            'Capacity' => '1000ml',
            'Operation' => 'Infrared Sensor (Touchless)'
        ],
        'description' => '<p>Wall-mounted touchless dispenser ideal for offices, hospitals, and commercial spaces. Helps prevent cross-contamination.</p>'
    ],
    'prod-sanitizer-500' => [
        'specifications' => [
            'Product Type' => 'Gel Hand Sanitizer',
            'Volume' => '500ml with pump',
            'Alcohol Content' => '70% Ethyl Alcohol'
        ],
        'description' => '<p>Convenient pump bottle sanitizer for desks and counters. Contains moisturizers to keep hands soft.</p>'
    ],
    'prod-sanitizer-5l' => [
        'specifications' => [
            'Product Type' => 'Liquid Sanitizer Refill',
            'Volume' => '5 Liters',
            'Alcohol Content' => '80% Ethanol (WHO Formula)'
        ],
        'description' => '<p>Bulk 5L jerry can of liquid hand sanitizer. Perfect for refilling dispensers and spray bottles.</p>'
    ],
    'prod-wipes' => [
        'specifications' => [
            'Product Type' => 'Sanitizing Surface Wipes',
            'Quantity' => '100 wipes per canister',
            'Active Ingredient' => 'Benzalkonium Chloride'
        ],
        'description' => '<p>Multi-purpose disinfecting wipes for quick cleaning of hands and hard surfaces. Kills 99.9% of germs.</p>'
    ],
    'prod-hand-soap' => [
        'specifications' => [
            'Product Type' => 'Antibacterial Hand Soap',
            'Volume' => '250ml',
            'Skin Care' => 'Contains Aloe Vera and Vitamin E'
        ],
        'description' => '<p>Liquid hand wash that effectively removes dirt and bacteria while being gentle on the skin.</p>'
    ],
    'prod-digital-thermo' => [
        'specifications' => [
            'Product Type' => 'Digital Body Thermometer',
            'Measurement' => 'Oral, Axillary, Rectal',
            'Accuracy' => '±0.1°C'
        ],
        'description' => '<p>Reliable and fast digital thermometer for precise body temperature readings. Features a beeper alert and memory function.</p>'
    ],
    'prod-forehead-thermo' => [
        'specifications' => [
            'Product Type' => 'Infrared Forehead Thermometer (Pro)',
            'Measuring Distance' => '1-5 cm',
            'Response Time' => '1 second'
        ],
        'description' => '<p>Professional non-contact thermometer for fast, hygienic fever screening. Ideal for clinics, schools, and homes.</p>'
    ],
    'prod-bp-monitor' => [
        'specifications' => [
            'Product Type' => 'Automatic Blood Pressure Monitor',
            'Display' => 'Large LCD',
            'Memory' => 'Up to 90 readings'
        ],
        'description' => '<p>Upper arm blood pressure monitor providing clinically accurate readings of systolic/diastolic pressure and pulse rate.</p>'
    ],
    'prod-oxy-concentrator' => [
        'specifications' => [
            'Product Type' => 'Portable Oxygen Concentrator',
            'Flow Rate' => '1-5 Liters per minute',
            'Purity' => '93% ± 3%'
        ],
        'description' => '<p>Medical-grade oxygen concentrator for home care. Lightweight design with continuous and pulse flow modes.</p>'
    ],
    'prod-uv-sterilizer' => [
        'specifications' => [
            'Product Type' => 'UV Light Sterilizer Box',
            'Wavelength' => '253.7nm (UVC)',
            'Capacity' => 'Fits phones, keys, masks'
        ],
        'description' => '<p>Portable UVC sterilizer box that kills 99.9% of bacteria and viruses on small personal items within minutes.</p>'
    ],
    'prod-air-purifier' => [
        'specifications' => [
            'Product Type' => 'HEPA Air Purifier',
            'Filter' => 'True HEPA H13 + Active Carbon',
            'Coverage Area' => 'Up to 300 sq.ft'
        ],
        'description' => '<p>High-performance air purifier that removes 99.97% of airborne allergens, dust, smoke, and odors from indoor environments.</p>'
    ],
    'prod-exhaust-fan' => [
        'specifications' => [
            'Product Type' => 'Heavy Duty Exhaust Fan',
            'Size' => '24 inches',
            'Motor' => '100% Copper winding, high RPM'
        ],
        'description' => '<p>Industrial-grade exhaust fan designed for superior ventilation in factories, warehouses, and commercial kitchens.</p>'
    ],
    'prod-sweeper' => [
        'specifications' => [
            'Product Type' => 'Industrial Floor Sweeper',
            'Operation' => 'Manual push',
            'Sweeping Width' => '32 inches'
        ],
        'description' => '<p>Efficient walk-behind mechanical sweeper for quick cleaning of large industrial floors, parking lots, and walkways without electricity.</p>'
    ],
    'prod-goggles' => [
        'specifications' => [
            'Product Type' => 'Safety Goggles (Anti-Fog)',
            'Material' => 'Polycarbonate lens',
            'Protection' => 'Impact and splash resistant'
        ],
        'description' => '<p>Industrial safety goggles with indirect ventilation and anti-fog coating. Provides comprehensive eye protection for various tasks.</p>'
    ],
    'prod-safety-vest' => [
        'specifications' => [
            'Product Type' => 'High-Visibility Safety Vest',
            'Material' => '100% Polyester Mesh',
            'Reflective Tape' => '2-inch silver tape'
        ],
        'description' => '<p>Neon safety vest ensuring high visibility in day and night conditions. Essential for construction, traffic, and industrial safety.</p>'
    ],
    'prod-ppe' => [
        'specifications' => [
            'Product Type' => 'Full Body PPE Kit',
            'Material' => 'Non-Woven Fabric, 90 GSM',
            'Contents' => 'Coverall, Shoe Cover, Face Shield, 3-Ply Mask, Gloves, Disposal Bag',
            'Protection' => 'Fluid resistant, breathable, anti-static',
            'Color' => 'White/Blue',
            'Size' => 'Free Size'
        ],
        'description' => '<p>Comprehensive Personal Protective Equipment (PPE) kit designed for maximum safety against infectious agents. The full-body coverall provides excellent barrier protection while remaining breathable for comfort during extended wear.</p>'
    ]
];;

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    if (isset($product_details[$id])) {
        echo json_encode($product_details[$id]);
        exit;
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Product not found']);
        exit;
    }
} else {
    http_response_code(400);
    echo json_encode(['error' => 'No product ID provided']);
    exit;
}
