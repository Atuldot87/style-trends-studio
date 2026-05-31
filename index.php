<?php
require_once 'includes/db.php';

// Fetch approved reviews
$db = getDB();
$reviews_result = $db->query("SELECT * FROM reviews WHERE is_approved = 1 ORDER BY is_featured DESC, created_at DESC LIMIT 9");
$reviews = [];
while ($row = $reviews_result->fetch_assoc()) $reviews[] = $row;

// Schema.org & SEO meta
$page_title = "Style Trends Studio | Best Unisex Salon in Saharsa, Bihar | Hair, Beauty, Makeup, Skin";
$meta_desc = "Style Trends Studio – Premium Unisex Salon in Saharsa, Bihar. Expert Hair, Bridal Makeup, Skin Care, Spa & Beauty Services. Book online appointment. Call 9709864233.";
$schema = json_encode([
  "@context" => "https://schema.org",
  "@type" => "BeautySalon",
  "name" => "Style Trends Studio",
  "description" => "Premium unisex salon offering expert hair, bridal makeup, skin care, spa and beauty services in Saharsa, Bihar.",
  "url" => SITE_URL,
  "telephone" => "+919709864233",
  "address" => [
    "@type" => "PostalAddress",
    "streetAddress" => "Hatiya Gachhi, Above Killer Showroom",
    "addressLocality" => "Saharsa",
    "addressRegion" => "Bihar",
    "postalCode" => "852201",
    "addressCountry" => "IN"
  ],
  "openingHours" => ["Mo-Su 09:00-20:00"],
  "priceRange" => "₹₹",
  "image" => SITE_URL . "/assets/images/logo.png",
  "hasMap" => "https://maps.google.com/?q=Hatiya+Gachhi+Saharsa+Bihar",
  "aggregateRating" => ["@type" => "AggregateRating", "ratingValue" => "4.9", "reviewCount" => count($reviews)]
]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $page_title ?></title>
  <meta name="description" content="<?= $meta_desc ?>">
  <meta name="keywords" content="salon saharsa, unisex salon saharsa, best salon bihar, hair spa saharsa, bridal makeup saharsa, style trends studio, STS salon, beauty parlour saharsa, hair colour saharsa, keratin treatment saharsa, facial saharsa, makeup artist saharsa bihar">
  <meta name="robots" content="index, follow">
  <meta name="author" content="Style Trends Studio">
  <link rel="canonical" href="<?= SITE_URL ?>">
  <!-- Open Graph -->
  <meta property="og:title" content="Style Trends Studio – Best Unisex Salon in Saharsa">
  <meta property="og:description" content="Expert Hair, Bridal Makeup, Skin Care, Spa & Beauty Services. Book your appointment today!">
  <meta property="og:image" content="<?= SITE_URL ?>/assets/images/logo.png">
  <meta property="og:url" content="<?= SITE_URL ?>">
  <meta property="og:type" content="business.business">
  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Style Trends Studio – Unisex Salon Saharsa">
  <meta name="twitter:description" content="Premium salon services in Saharsa, Bihar. Book online!">
  <!-- Favicon -->
  <link rel="icon" href="assets/images/favicon.ico" type="image/x-icon">
  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,900;1,400;1,600&family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,400&family=Josefin+Sans:wght@200;300;400;600;700&display=swap" rel="stylesheet">
  <!-- CSS -->
  <link rel="stylesheet" href="assets/css/style.css">
  <!-- Schema.org -->
  <script type="application/ld+json"><?= $schema ?></script>
</head>
<body>

<!-- Announcement Bar -->
<div class="announcement">
  ✦ FREE AI Hair Health Checkup on any service above ₹3000/- &nbsp;|&nbsp; 
  Now Book Online! &nbsp;|&nbsp; 
  Call: <a href="tel:9709864233">9709864233</a> ✦
</div>

<!-- Navigation -->
<nav class="navbar" id="main-nav">
  <div class="nav-inner">
    <a href="index.php" class="nav-logo">
      <img src="assets/images/logo-clean.png" alt="Style Trends Studio Logo">
      <div class="nav-logo-text">
        <span class="brand">Style Trends Studio</span>
        <span class="tagline">✦ Unisex Salon ✦ Saharsa</span>
      </div>
    </a>
    <ul class="nav-links">
      <li><a href="#home">Home</a></li>
      <li><a href="#about">About</a></li>
      <li><a href="#services">Services</a></li>
      <li><a href="#gallery">Gallery</a></li>
      <li><a href="#pricing">Menu</a></li>
      <li><a href="#reviews">Reviews</a></li>
      <li><a href="#contact">Contact</a></li>
      <li><a href="#booking" class="nav-cta">Book Now</a></li>
      <li><a href="admin/login.php" style="color:#666;font-size:0.65rem">Admin</a></li>
    </ul>
    <div class="hamburger">
      <span></span><span></span><span></span>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero" id="home">
  <div class="hero-bg-pattern"></div>
  <div class="hero-lines"></div>
  <div class="hero-content">
    <div class="hero-text">
      <div class="hero-badge"><span>Saharsa's Finest Salon</span></div>
      <p class="hero-subtitle">✦ Established in Style ✦</p>
      <h1 class="hero-title">Where Beauty<br><em>Meets Artistry</em></h1>
      <p class="hero-desc">Step into Saharsa's most prestigious unisex salon. From transformative hair treatments to breathtaking bridal looks — we craft experiences that make you unforgettable.</p>
      <div class="hero-actions">
        <a href="#booking" class="btn-primary">✦ Book Appointment</a>
        <a href="#services" class="btn-outline">Our Services</a>
      </div>
      <div class="hero-stats">
        <div class="stat"><div class="stat-num">5000+</div><div class="stat-label">Happy Clients</div></div>
        <div class="stat"><div class="stat-num">7+</div><div class="stat-label">Service Types</div></div>
        <div class="stat"><div class="stat-num">4.9★</div><div class="stat-label">Rating</div></div>
      </div>
    </div>
    <div class="hero-visual">
      <div class="hero-logo-wrap">
        <div class="hero-logo-ring"></div>
        <img src="assets/images/logo-clean.png" alt="STS Unisex Salon" class="hero-logo-img">
        <div class="hero-floating hero-floating-1">
          <div class="floating-title">Services</div>
          <div class="floating-value">80+</div>
        </div>
        <div class="hero-floating hero-floating-2">
          <div class="floating-title">Experts</div>
          <div class="floating-value">4 ★</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TRUST BAR -->
<div class="trust-bar">
  <div class="trust-track" id="trust-track">
    <?php $items = ['Expert Stylists','Bridal Makeup Specialists','Premium Products Only','Hygienic Certified','Free AI Hair Checkup','Unisex Services','Online Booking','All Payments Accepted','Satisfaction Guaranteed','Saharsa\'s Top Salon'];
    for ($i = 0; $i < 3; $i++): foreach ($items as $item): ?>
    <div class="trust-item"><span class="trust-item-icon">✦</span><span class="trust-item-text"><?= $item ?></span></div>
    <?php endforeach; endfor; ?>
  </div>
</div>

<!-- ABOUT -->
<section class="section" id="about">
  <div class="section-inner">
    <div class="about-grid">
      <div class="about-images">
        <div class="about-img-main">
          <img src="assets/images/salon-gallery-01.jpg" alt="Style Trends Studio Interior" loading="lazy">
        </div>
        <div class="about-img-sm">
          <img src="assets/images/salon-gallery-02.jpg" alt="Bridal Makeup Saharsa" loading="lazy">
        </div>
        <div class="about-img-sm">
          <img src="assets/images/salon-gallery-03.jpg" alt="Hair Treatment Saharsa" loading="lazy">
        </div>
        <div class="about-badge-float">
          <strong>No.1</strong>
          <span>Salon in Saharsa</span>
        </div>
      </div>
      <div class="about-content">
        <span class="section-tag">✦ Our Story</span>
        <h2>Saharsa's Most Trusted Beauty Destination</h2>
        <p>Welcome to <strong style="color:var(--gold)">Style Trends Studio</strong> — where every visit is a luxury experience designed just for you. Nestled in the heart of Saharsa, Bihar, we are the city's premier unisex salon delivering world-class beauty, hair, and wellness services.</p>
        <p>Our highly trained team of expert stylists, makeup artists, and skin care specialists use only the finest professional-grade products. We believe beauty isn't just about looking good — it's about feeling extraordinary.</p>
        <ul class="about-features">
          <li>Certified professional stylists & makeup artists</li>
          <li>Premium international-grade products (L'Oréal, Wella & more)</li>
          <li>Hygienic, sanitized tools for every service</li>
          <li>Specialising in bridal, groom & party looks</li>
          <li>Free AI Hair Health Checkup on services above ₹3000</li>
          <li>Comfortable, air-conditioned, luxury ambiance</li>
        </ul>
        <a href="#booking" class="btn-primary" style="display:inline-flex">✦ Book Your Session</a>
      </div>
    </div>
  </div>
</section>

<!-- SERVICES OVERVIEW -->
<section class="section section-alt" id="services">
  <div class="section-inner">
    <div class="section-header">
      <span class="section-tag">✦ What We Offer</span>
      <h2 class="section-title">Our Premium Services</h2>
      <div class="section-divider"></div>
      <p class="section-desc">From everyday grooming to spectacular bridal transformations — we offer over 80 expert services tailored for every occasion.</p>
    </div>
    <div class="services-grid">
      <div class="service-card">
        <span class="service-icon">✂</span>
        <h3>Hair Styling & Cuts</h3>
        <p>Precision cuts, expert styling, and professional blowouts that perfectly frame your face and express your personality.</p>
        <span class="service-price">From ₹70 onwards</span>
      </div>
      <div class="service-card">
        <span class="service-icon">💛</span>
        <h3>Hair Colour & Highlights</h3>
        <p>Global colour, balayage, ombré, highlights and more — our colourists create breathtaking, head-turning transformations.</p>
        <span class="service-price">From ₹200 onwards</span>
      </div>
      <div class="service-card">
        <span class="service-icon">💆</span>
        <h3>Hair Spa & Treatments</h3>
        <p>Nourishing hair spa treatments including moisturising, repair, dandruff control, and protein spa for lustrous, healthy hair.</p>
        <span class="service-price">From ₹900 onwards</span>
      </div>
      <div class="service-card">
        <span class="service-icon">🌿</span>
        <h3>Texture & Straightening</h3>
        <p>Keratin, rebonding, smoothening, Bio Plasta, and Naino Plastia treatments for silky, frizz-free, manageable hair.</p>
        <span class="service-price">From ₹2000 onwards</span>
      </div>
      <div class="service-card">
        <span class="service-icon">👰</span>
        <h3>Bridal Makeup</h3>
        <p>Exquisite bridal and groom packages crafted to make your most special day absolutely picture-perfect and unforgettable.</p>
        <span class="service-price">From ₹5500 onwards</span>
      </div>
      <div class="service-card">
        <span class="service-icon">✨</span>
        <h3>Skin Care & Facials</h3>
        <p>Gold, Diamond, O3+, anti-ageing, whitening facials and skin treatments for radiant, youthful, glowing skin.</p>
        <span class="service-price">From ₹1000 onwards</span>
      </div>
      <div class="service-card">
        <span class="service-icon">🌸</span>
        <h3>Waxing & Hair Removal</h3>
        <p>Smooth, silky skin with our range of waxing and threading services. Quick, gentle, and effective results every time.</p>
        <span class="service-price">From ₹30 onwards</span>
      </div>
      <div class="service-card">
        <span class="service-icon">💅</span>
        <h3>Nail Care & Mehandi</h3>
        <p>Manicure, pedicure, nail art, extensions and beautiful mehandi designs by our expert artists for every occasion.</p>
        <span class="service-price">From ₹400 onwards</span>
      </div>
    </div>
    <div style="text-align:center;margin-top:50px">
      <a href="#pricing" class="btn-outline">View Full Price Menu ↓</a>
    </div>
  </div>
</section>

<!-- GALLERY -->
<section class="section" id="gallery">
  <div class="section-inner">
    <div class="section-header">
      <span class="section-tag">✦ Our Work</span>
      <h2 class="section-title">Style Gallery</h2>
      <div class="section-divider"></div>
      <p class="section-desc">A glimpse into the transformations we craft every day at Style Trends Studio.</p>
    </div>
    <div class="gallery-grid">
      <?php
      $gallery_imgs = [
        ['salon-gallery-01.jpg', 'Bridal Transformation'],
        ['salon-gallery-02.jpg', 'Hair Colour & Style'],
        ['salon-gallery-03.jpg', 'Skin Treatment'],
        ['salon-gallery-04.jpg', 'Hair Styling'],
        ['salon-gallery-05.jpg', 'Bridal Makeup'],
        ['salon-gallery-06.jpg', 'Beauty Treatment'],
        ['salon-gallery-07.jpg', 'Hair Spa'],
        ['salon-gallery-08.jpg', 'Makeup Artistry'],
        ['salon-interior-01.jpg', 'Salon Interior'],
        ['salon-interior-02.jpg', 'Premium Ambiance'],
        ['salon-interior-03.jpg', 'Our Team at Work'],
        ['salon-service-01.jpg', 'Expert Services'],
      ];
      foreach ($gallery_imgs as $img): ?>
      <div class="gallery-item">
        <img src="assets/images/<?= $img[0] ?>" alt="<?= $img[1] ?> - Style Trends Studio Saharsa" loading="lazy">
        <div class="gallery-overlay"><span><?= $img[1] ?></span></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- PRICING MENU -->
<section class="section section-alt" id="pricing">
  <div class="section-inner">
    <div class="section-header">
      <span class="section-tag">✦ Our Price Menu</span>
      <h2 class="section-title">Transparent Pricing</h2>
      <div class="section-divider"></div>
      <p class="section-desc">Fair, transparent pricing with no hidden charges. Quality you can trust, value you'll love.</p>
    </div>
    <div class="price-tabs">
      <button class="price-tab active" data-tab="tab-gents" onclick="switchTab('tab-gents','price-tab','price-panel')">Gents Services</button>
      <button class="price-tab" data-tab="tab-ladies" onclick="switchTab('tab-ladies','price-tab','price-panel')">Ladies Services</button>
      <button class="price-tab" data-tab="tab-bridal" onclick="switchTab('tab-bridal','price-tab','price-panel')">Bridal Packages</button>
      <button class="price-tab" data-tab="tab-skin" onclick="switchTab('tab-skin','price-tab','price-panel')">Skin & Waxing</button>
    </div>
    
    <!-- GENTS -->
    <div class="price-panel active" id="tab-gents">
      <div class="price-grid">
        <div class="price-card">
          <div class="price-card-header"><span class="price-card-icon">✂</span><h3>Hair Cut Style</h3></div>
          <table class="price-table">
            <tr><td>Baby Hair Cut (Below 10 Yrs)</td><td>₹130</td></tr>
            <tr><td>Normal Hair Cut</td><td>₹150</td></tr>
            <tr><td>Stylist Hair Cut</td><td>₹200</td></tr>
            <tr><td>Normal Shave</td><td>₹100</td></tr>
            <tr><td>Power Shave</td><td>₹150</td></tr>
          </table>
        </div>
        <div class="price-card">
          <div class="price-card-header"><span class="price-card-icon">💛</span><h3>Hair Colour</h3></div>
          <table class="price-table">
            <tr><td>Fashion Hair Colour</td><td>₹1000</td></tr>
            <tr><td>Global Colour</td><td>₹700</td></tr>
            <tr><td>Full Highlights</td><td>₹1500</td></tr>
            <tr><td>Par Stricks</td><td>₹200</td></tr>
          </table>
        </div>
        <div class="price-card">
          <div class="price-card-header"><span class="price-card-icon">💆</span><h3>Spa Treatment</h3></div>
          <table class="price-table">
            <tr><td>Normal Hair Spa</td><td>₹900</td></tr>
            <tr><td>Moisturizing Hair Spa</td><td>₹1100</td></tr>
            <tr><td>Colour Hair Spa</td><td>₹1000</td></tr>
            <tr><td>Frizzy Hair Spa</td><td>₹1100</td></tr>
            <tr><td>Repair Hair Spa</td><td>₹1200</td></tr>
            <tr><td>Dandruff Hair Spa</td><td>₹1400</td></tr>
            <tr><td>Hair Fall Spa Treatment</td><td>₹1700</td></tr>
            <tr><td>Protein Treatment Spa</td><td>₹1700</td></tr>
          </table>
        </div>
        <div class="price-card">
          <div class="price-card-header"><span class="price-card-icon">🌿</span><h3>Texture</h3></div>
          <table class="price-table">
            <tr><td>Hair Straightening</td><td>₹2500</td></tr>
            <tr><td>Rebonding</td><td>₹3000</td></tr>
            <tr><td>Smoothening</td><td>₹2000</td></tr>
            <tr><td>Keratin Treatment</td><td>₹3000</td></tr>
            <tr><td>Bio Plasta Treatment</td><td>₹3500</td></tr>
          </table>
        </div>
        <div class="price-card">
          <div class="price-card-header"><span class="price-card-icon">✨</span><h3>Facial</h3></div>
          <table class="price-table">
            <tr><td>Basic Facial</td><td>₹1000</td></tr>
            <tr><td>Whitening Brightening Facial</td><td>₹2000</td></tr>
            <tr><td>Anti Ageing Facial</td><td>₹2000</td></tr>
            <tr><td>Gold Facial</td><td>₹2000</td></tr>
            <tr><td>Diamond Facial</td><td>₹2500</td></tr>
            <tr><td>O3+ Bridal Facial</td><td>₹3500</td></tr>
            <tr><td>O3+ Facial</td><td>₹2000</td></tr>
          </table>
        </div>
        <div class="price-card">
          <div class="price-card-header"><span class="price-card-icon">🎭</span><h3>Makeup (Gents)</h3></div>
          <table class="price-table">
            <tr><td>Pre-Groom Packages</td><td>₹9000</td></tr>
            <tr><td>Groom Makeup</td><td>₹5500</td></tr>
            <tr><td>Reception Makeup</td><td>₹3000</td></tr>
            <tr><td>Party Makeup</td><td>₹2000</td></tr>
          </table>
        </div>
      </div>
    </div>

    <!-- LADIES -->
    <div class="price-panel" id="tab-ladies">
      <div class="price-grid">
        <div class="price-card">
          <div class="price-card-header"><span class="price-card-icon">✂</span><h3>Hair Cut</h3></div>
          <table class="price-table">
            <tr><td>Baby Hair Cut</td><td>₹200</td></tr>
            <tr><td>Basic Hair Cut</td><td>₹300</td></tr>
            <tr><td>Advance Hair Cut</td><td>₹500</td></tr>
          </table>
        </div>
        <div class="price-card">
          <div class="price-card-header"><span class="price-card-icon">💁</span><h3>Hair Style</h3></div>
          <table class="price-table">
            <tr><td>Shampoo Conditioning Ironing</td><td>₹600</td></tr>
            <tr><td>Only Ironing</td><td>₹400</td></tr>
            <tr><td>Blow Dry W/ Shampoo & Cond.</td><td>₹400</td></tr>
            <tr><td>Normal Hair Du</td><td>₹400</td></tr>
            <tr><td>Advance Hair Du</td><td>₹600</td></tr>
            <tr><td>Tonging</td><td>₹600</td></tr>
          </table>
        </div>
        <div class="price-card">
          <div class="price-card-header"><span class="price-card-icon">💛</span><h3>Hair Colour (Ladies)</h3></div>
          <table class="price-table">
            <tr><td>Root Touch Up</td><td>₹700</td></tr>
            <tr><td>Global Colour</td><td>₹3000</td></tr>
            <tr><td>Global Highlights</td><td>₹4500</td></tr>
            <tr><td>Par Stricks</td><td>₹300</td></tr>
            <tr><td>Balayage Hair Colour</td><td>₹4000</td></tr>
            <tr><td>Ombre Hair Colour</td><td>₹4000</td></tr>
          </table>
        </div>
        <div class="price-card">
          <div class="price-card-header"><span class="price-card-icon">🌿</span><h3>Texture (Ladies)</h3></div>
          <table class="price-table">
            <tr><td>Hair Straightening</td><td>₹5000+</td></tr>
            <tr><td>Rebonding</td><td>₹6000+</td></tr>
            <tr><td>Smoothening</td><td>₹5000+</td></tr>
            <tr><td>Keratin Treatment</td><td>₹6000+</td></tr>
            <tr><td>Bio Plasta Treatment</td><td>₹8000+</td></tr>
            <tr><td>Naino Plastia Treatment</td><td>₹6000+</td></tr>
          </table>
        </div>
        <div class="price-card">
          <div class="price-card-header"><span class="price-card-icon">💅</span><h3>Nail Care</h3></div>
          <table class="price-table">
            <tr><td>Normal Pedicure</td><td>₹500</td></tr>
            <tr><td>Normal Manicure</td><td>₹400</td></tr>
            <tr><td>French Pedicure</td><td>₹700</td></tr>
            <tr><td>French Manicure</td><td>₹600</td></tr>
            <tr><td>Advance Pedicure / Manicure</td><td>₹800–1000</td></tr>
          </table>
        </div>
        <div class="price-card">
          <div class="price-card-header"><span class="price-card-icon">🌺</span><h3>Mehandi</h3></div>
          <table class="price-table">
            <tr><td>Simple Mehandi</td><td>₹500</td></tr>
            <tr><td>Party Mehandi</td><td>₹1000+</td></tr>
            <tr><td>Bridal Mehandi</td><td>₹3000+</td></tr>
          </table>
        </div>
      </div>
    </div>

    <!-- BRIDAL -->
    <div class="price-panel" id="tab-bridal">
      <div class="price-grid">
        <div class="price-card">
          <div class="price-card-header"><span class="price-card-icon">👰</span><h3>Bridal Makeup (Ladies)</h3></div>
          <table class="price-table">
            <tr><td>Pre-Bridal Packages</td><td>₹12000</td></tr>
            <tr><td>Bridal Makeup (HD / Airbrush)</td><td>₹10000–15000</td></tr>
            <tr><td>Engagement / Reception Makeup</td><td>₹5500</td></tr>
            <tr><td>Party Makeup</td><td>₹3000</td></tr>
            <tr><td>Eyebrow</td><td>₹50</td></tr>
          </table>
        </div>
        <div class="price-card">
          <div class="price-card-header"><span class="price-card-icon">🤵</span><h3>Groom Packages</h3></div>
          <table class="price-table">
            <tr><td>Pre-Groom Packages</td><td>₹9000</td></tr>
            <tr><td>Groom Makeup</td><td>₹5500</td></tr>
            <tr><td>Reception / Party Makeup</td><td>₹3000</td></tr>
          </table>
        </div>
        <div class="price-card">
          <div class="price-card-header"><span class="price-card-icon">✨</span><h3>O3+ Facials (Bridal)</h3></div>
          <table class="price-table">
            <tr><td>O3+ Bridal Facial</td><td>₹3500</td></tr>
            <tr><td>O3+ Facial</td><td>₹2000</td></tr>
            <tr><td>Diamond Facial</td><td>₹2500</td></tr>
            <tr><td>Gold Facial</td><td>₹2000</td></tr>
            <tr><td>Anti Ageing Facial</td><td>₹2000</td></tr>
            <tr><td>Whitening Brightening Facial</td><td>₹2000</td></tr>
            <tr><td>Pigmentation Facial</td><td>₹2500</td></tr>
          </table>
        </div>
      </div>
      <div style="background:rgba(212,168,67,0.08);border:1px solid rgba(212,168,67,0.3);border-radius:12px;padding:24px;margin-top:24px;text-align:center">
        <h3 style="color:var(--gold);margin-bottom:10px">🎁 FREE AI Hair Health Checkup</h3>
        <p style="color:#bbb">Complimentary AI Hair Health Checkup included with any service above <strong style="color:var(--gold)">₹3000/-</strong></p>
        <a href="tel:9709864233" class="btn-primary" style="display:inline-flex;margin-top:16px">📞 Call for Bridal Package</a>
      </div>
    </div>

    <!-- SKIN & WAXING -->
    <div class="price-panel" id="tab-skin">
      <div class="price-grid">
        <div class="price-card">
          <div class="price-card-header"><span class="price-card-icon">🌟</span><h3>Skin Care / D-Tan & Bleach (Ladies)</h3></div>
          <table class="price-table">
            <tr><td>Only Face</td><td>₹400–700</td></tr>
            <tr><td>Under Arms</td><td>₹200</td></tr>
            <tr><td>Full Hand</td><td>₹700</td></tr>
            <tr><td>Half Hand</td><td>₹400</td></tr>
            <tr><td>Full Legs</td><td>₹1000</td></tr>
            <tr><td>Half Legs</td><td>₹600</td></tr>
            <tr><td>Neck</td><td>₹200</td></tr>
            <tr><td>Feet</td><td>₹500</td></tr>
            <tr><td>Front & Back</td><td>₹800</td></tr>
            <tr><td>Full Body</td><td>₹3000</td></tr>
          </table>
        </div>
        <div class="price-card">
          <div class="price-card-header"><span class="price-card-icon">🌸</span><h3>Waxing (Ladies)</h3></div>
          <table class="price-table">
            <tr><td>Upper Lips</td><td>₹100</td></tr>
            <tr><td>Chin</td><td>₹100</td></tr>
            <tr><td>Forehead</td><td>₹110</td></tr>
            <tr><td>Under Arms</td><td>₹120</td></tr>
            <tr><td>Upper Lips & Chin</td><td>₹150</td></tr>
            <tr><td>Half Arms</td><td>₹300</td></tr>
            <tr><td>Full Arms</td><td>₹600</td></tr>
            <tr><td>Half Legs</td><td>₹600</td></tr>
            <tr><td>Full Legs</td><td>₹800</td></tr>
            <tr><td>Full Face</td><td>₹400</td></tr>
            <tr><td>Full Body</td><td>₹3000</td></tr>
            <tr><td>Body Polishing</td><td>₹3000</td></tr>
          </table>
        </div>
        <div class="price-card">
          <div class="price-card-header"><span class="price-card-icon">👁</span><h3>Hair Removal (Ladies)</h3></div>
          <table class="price-table">
            <tr><td>Eyebrow Shape</td><td>₹50</td></tr>
            <tr><td>Chin</td><td>₹50</td></tr>
            <tr><td>Forehead</td><td>₹50</td></tr>
            <tr><td>Upper Lips</td><td>₹50</td></tr>
            <tr><td>Full Face</td><td>₹140</td></tr>
          </table>
        </div>
        <div class="price-card">
          <div class="price-card-header"><span class="price-card-icon">💆</span><h3>Massage & Face Clean Up</h3></div>
          <table class="price-table">
            <tr><td>Head Massage + Hair Wash</td><td>₹500</td></tr>
            <tr><td>Oil Massage with Steam</td><td>₹300</td></tr>
            <tr><td>Deep Conditioning</td><td>₹400</td></tr>
            <tr><td>Normal Clean Up</td><td>₹700</td></tr>
            <tr><td>Deep Clean Up</td><td>₹900</td></tr>
            <tr><td>O3+ Clean Up</td><td>₹1000</td></tr>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- BOOKING SECTION -->
<section class="section" id="booking">
  <div class="section-inner">
    <div class="section-header">
      <span class="section-tag">✦ Book Online</span>
      <h2 class="section-title">Reserve Your Appointment</h2>
      <div class="section-divider"></div>
      <p class="section-desc">Skip the wait — book your preferred time slot online in just a few steps.</p>
    </div>
    <div class="booking-container">
      <div class="booking-info">
        <h3>Why Book Online?</h3>
        <p>Reserve your slot in seconds and arrive with confidence knowing your stylist is ready for you.</p>
        <ul class="booking-info-list">
          <li><span class="info-icon">⏰</span><div class="info-text"><strong>Salon Hours</strong><span>Monday – Sunday: 9:00 AM – 8:00 PM</span></div></li>
          <li><span class="info-icon">📍</span><div class="info-text"><strong>Location</strong><span>Hatiya Gachhi, Above Killer Showroom, Saharsa – 852201</span></div></li>
          <li><span class="info-icon">📞</span><div class="info-text"><strong>Phone</strong><span><a href="tel:9709864233" style="color:var(--gold);text-decoration:none">+91 9709864233</a></span></div></li>
          <li><span class="info-icon">✅</span><div class="info-text"><strong>Instant Confirmation</strong><span>Booking confirmed via SMS & email instantly</span></div></li>
          <li><span class="info-icon">❌</span><div class="info-text"><strong>Cancellation Policy</strong><span>Free cancellation up to 2 hours before appointment</span></div></li>
          <li><span class="info-icon">💳</span><div class="info-text"><strong>Payment</strong><span>Pay on arrival or pay online — all methods accepted</span></div></li>
        </ul>
        
        <!-- CANCEL FORM -->
        <div style="margin-top:40px;padding:24px;background:var(--black-card);border:1px solid rgba(212,168,67,0.15);border-radius:12px">
          <h4 style="font-size:1.1rem;margin-bottom:16px;color:var(--gold)">Cancel a Booking</h4>
          <form id="cancel-form">
            <div class="form-group">
              <label>Booking Reference</label>
              <input type="text" id="cancel-ref" placeholder="e.g. STS12ABC4" required>
            </div>
            <div class="form-group">
              <label>Registered Phone Number</label>
              <input type="tel" id="cancel-phone" placeholder="10-digit phone" required>
            </div>
            <button type="submit" class="btn-outline" style="width:100%;padding:13px">Cancel Booking</button>
          </form>
        </div>
      </div>

      <!-- BOOKING FORM -->
      <div class="booking-form-wrap">
        <h3 class="form-title">✦ Book Your Appointment</h3>
        <form id="booking-form">
          <div class="form-row">
            <div class="form-group">
              <label>Full Name *</label>
              <input type="text" id="cust-name" placeholder="Your Name" required>
            </div>
            <div class="form-group">
              <label>Phone Number *</label>
              <input type="tel" id="cust-phone" placeholder="10-digit number" maxlength="10" required>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Email (for confirmation)</label>
              <input type="email" id="cust-email" placeholder="your@email.com">
            </div>
            <div class="form-group">
              <label>Service For *</label>
              <select id="cust-gender">
                <option value="unisex">All Services</option>
                <option value="male">Gents Services</option>
                <option value="female">Ladies Services</option>
              </select>
            </div>
          </div>

          <!-- Calendar -->
          <div class="form-group calendar-wrap">
            <label>Select Date *</label>
            <div style="background:var(--black-soft);border:1px solid rgba(212,168,67,0.2);border-radius:8px;padding:16px">
              <div class="cal-header">
                <button type="button" class="cal-nav" onclick="prevMonth()">‹</button>
                <span class="cal-month" id="cal-month-label"></span>
                <button type="button" class="cal-nav" onclick="nextMonth()">›</button>
              </div>
              <div class="cal-grid" id="booking-calendar"></div>
            </div>
            <div id="selected-date-display" style="margin-top:8px;font-size:0.85rem;color:var(--gold);font-family:'Josefin Sans',sans-serif;letter-spacing:1px"></div>
          </div>

          <!-- Time Slots -->
          <div class="form-group">
            <label>Select Time Slot * <span style="color:#666;font-size:0.7rem;letter-spacing:0;text-transform:none">(Select date first)</span></label>
            <div id="slots-container" style="color:#777;font-size:0.9rem;padding:12px 0">Please select a date to see available slots.</div>
          </div>

          <!-- Services -->
          <div class="form-group">
            <label>Select Services *</label>
            <div class="services-selector" id="services-selector">
              <p style="color:#777;font-size:0.9rem">Loading services...</p>
            </div>
          </div>

          <!-- Booking Summary -->
          <div class="booking-summary" id="booking-summary">
            <div id="summary-content"></div>
          </div>
          <input type="hidden" id="booking-total" value="0">

          <!-- Payment Mode -->
          <div class="form-group">
            <label>Payment Mode *</label>
            <div class="payment-opts">
              <div class="pay-opt">
                <input type="radio" name="payment_mode" id="pay-arrival" value="pay_on_arrival" checked>
                <label for="pay-arrival"><span class="pay-icon">🏪</span>Pay on Arrival</label>
              </div>
              <div class="pay-opt">
                <input type="radio" name="payment_mode" id="pay-upi" value="upi">
                <label for="pay-upi"><span class="pay-icon">📱</span>UPI / GPay / PhonePe</label>
              </div>
              <div class="pay-opt">
                <input type="radio" name="payment_mode" id="pay-card" value="card">
                <label for="pay-card"><span class="pay-icon">💳</span>Debit / Credit Card</label>
              </div>
              <div class="pay-opt">
                <input type="radio" name="payment_mode" id="pay-net" value="netbanking">
                <label for="pay-net"><span class="pay-icon">🏦</span>Net Banking</label>
              </div>
            </div>
          </div>

          <div class="form-group">
            <label>Special Notes (Optional)</label>
            <textarea id="booking-notes" placeholder="Any special requests or notes for our team..."></textarea>
          </div>

          <button type="submit" class="btn-primary" style="width:100%;justify-content:center;font-size:0.85rem">✦ Confirm Booking</button>
          <p style="text-align:center;font-size:0.8rem;color:#666;margin-top:12px">You will receive confirmation details on your phone/email</p>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- REVIEWS -->
<section class="section section-alt" id="reviews">
  <div class="section-inner">
    <div class="section-header">
      <span class="section-tag">✦ Client Stories</span>
      <h2 class="section-title">What Our Clients Say</h2>
      <div class="section-divider"></div>
      <p class="section-desc">Real experiences from our valued clients. We're proud to make Saharsa beautiful, one visit at a time.</p>
    </div>
    
    <?php if (!empty($reviews)): ?>
    <div class="reviews-grid" itemscope itemtype="https://schema.org/LocalBusiness">
      <?php foreach ($reviews as $review): ?>
      <div class="review-card" itemprop="review" itemscope itemtype="https://schema.org/Review">
        <div class="review-stars"><?= str_repeat('★', $review['rating']) . str_repeat('☆', 5 - $review['rating']) ?></div>
        <p class="review-text" itemprop="reviewBody"><?= htmlspecialchars($review['review_text']) ?></p>
        <div class="reviewer">
          <div class="reviewer-avatar"><?= strtoupper(substr($review['customer_name'], 0, 1)) ?></div>
          <div>
            <div class="reviewer-name" itemprop="author"><?= htmlspecialchars($review['customer_name']) ?></div>
            <?php if ($review['service_taken']): ?>
            <div class="reviewer-service">Service: <?= htmlspecialchars($review['service_taken']) ?></div>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <p style="text-align:center;color:#777">Be the first to share your experience!</p>
    <?php endif; ?>

    <!-- Review Form -->
    <div class="review-form-wrap">
      <h3>Share Your Experience</h3>
      <p style="text-align:center;color:#888;margin-bottom:28px;font-size:0.95rem">Your review helps others discover great beauty services in Saharsa!</p>
      <form id="review-form">
        <div class="form-row">
          <div class="form-group">
            <label>Your Name *</label>
            <input type="text" id="rev-name" placeholder="Full name" required>
          </div>
          <div class="form-group">
            <label>Phone Number</label>
            <input type="tel" id="rev-phone" placeholder="Optional" maxlength="10">
          </div>
        </div>
        <div class="form-group">
          <label>Service Taken</label>
          <input type="text" id="rev-service" placeholder="e.g. Bridal Makeup, Hair Spa, Keratin...">
        </div>
        <div class="form-group">
          <label>Your Rating *</label>
          <div class="star-selector" id="star-selector">
            <?php for ($i = 1; $i <= 5; $i++): ?>
            <button type="button" class="star-btn active" onclick="setRating(<?= $i ?>)" data-rating="<?= $i ?>">★</button>
            <?php endfor; ?>
          </div>
          <input type="hidden" id="review-rating" value="5">
        </div>
        <div class="form-group">
          <label>Your Review *</label>
          <textarea id="rev-text" rows="4" placeholder="Tell us about your experience at Style Trends Studio..." required></textarea>
        </div>
        <button type="submit" class="btn-primary" style="width:100%;justify-content:center">Submit Review</button>
      </form>
    </div>
  </div>
</section>

<!-- CONTACT & MAP -->
<section class="section" id="contact">
  <div class="section-inner">
    <div class="section-header">
      <span class="section-tag">✦ Find Us</span>
      <h2 class="section-title">Visit Style Trends Studio</h2>
      <div class="section-divider"></div>
    </div>
    <div class="contact-grid">
      <div class="contact-info">
        <h3>We're Here For You</h3>
        <div class="contact-detail">
          <div class="contact-icon">📍</div>
          <div class="contact-text">
            <strong>Our Address</strong>
            <span>Hatiya Gachhi, Above Killer Showroom,<br>Saharsa – 852201, Bihar, India</span>
          </div>
        </div>
        <div class="contact-detail">
          <div class="contact-icon">📞</div>
          <div class="contact-text">
            <strong>Call / WhatsApp</strong>
            <span><a href="tel:9709864233" style="color:var(--gold-pale);text-decoration:none;font-size:1.2rem;font-family:'Playfair Display',serif">+91 9709864233</a></span>
          </div>
        </div>
        <div class="contact-detail">
          <div class="contact-icon">🕐</div>
          <div class="contact-text">
            <strong>Working Hours</strong>
            <span>Monday – Sunday: 9:00 AM – 8:00 PM<br><em style="color:#666">Open all days including holidays</em></span>
          </div>
        </div>
        <div class="contact-detail">
          <div class="contact-icon">✉</div>
          <div class="contact-text">
            <strong>Email</strong>
            <span>styletrendstudio@gmail.com</span>
          </div>
        </div>
        <a href="https://wa.me/919709864233?text=Hello,%20I%20want%20to%20book%20an%20appointment%20at%20Style%20Trends%20Studio" target="_blank" class="whatsapp-btn">
          💬 Chat on WhatsApp
        </a>
        <a href="https://maps.google.com/?q=Hatiya+Gachhi+Above+Killer+Showroom+Saharsa+Bihar+852201" target="_blank" class="btn-outline" style="display:inline-flex;align-items:center;gap:8px;margin-top:12px;margin-left:12px">
          🗺 Get Directions
        </a>
      </div>
      <div>
        <div class="map-embed">
          <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d57616.15!2d86.5965!3d25.8851!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39f0ffe4e3b9f91f%3A0x8e6e2e4e3b9f91f0!2sSaharsa%2C%20Bihar%20852201!5e0!3m2!1sen!2sin!4v1640000000000!5m2!1sen!2sin"
            allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
            title="Style Trends Studio Location - Saharsa Bihar">
          </iframe>
        </div>
        <div style="background:var(--black-card);border:1px solid rgba(212,168,67,0.15);border-radius:12px;padding:20px;margin-top:16px">
          <h4 style="color:var(--gold);font-size:0.9rem;margin-bottom:12px;font-family:'Josefin Sans',sans-serif;letter-spacing:2px">HOW TO FIND US</h4>
          <p style="color:#888;font-size:0.9rem;line-height:1.8">Located on the main road in Hatiya Gachhi area, Saharsa. We are situated <strong style="color:#c0b090">above the Killer Showroom</strong>, easily visible from the road. Ample parking available nearby.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="footer-grid">
    <div class="footer-brand">
      <div class="footer-logo">
        <img src="assets/images/logo-clean.png" alt="Style Trends Studio">
        <div class="footer-logo-text">
          <div class="brand">Style Trends Studio</div>
          <div class="tagline">✦ Unisex Salon ✦</div>
        </div>
      </div>
      <p>Saharsa's premier destination for hair, beauty, makeup, skin care, and wellness. We're dedicated to making every client feel extraordinary.</p>
      <div class="social-links">
        <a href="https://www.facebook.com" target="_blank" class="social-link" title="Facebook">f</a>
        <a href="https://www.instagram.com" target="_blank" class="social-link" title="Instagram">in</a>
        <a href="https://wa.me/919709864233" target="_blank" class="social-link" title="WhatsApp">W</a>
        <a href="https://www.youtube.com" target="_blank" class="social-link" title="YouTube">▶</a>
      </div>
    </div>
    <div class="footer-col">
      <h4>Quick Links</h4>
      <ul class="footer-links">
        <li><a href="#home">Home</a></li>
        <li><a href="#about">About Us</a></li>
        <li><a href="#services">Services</a></li>
        <li><a href="#gallery">Gallery</a></li>
        <li><a href="#pricing">Price Menu</a></li>
        <li><a href="#booking">Book Appointment</a></li>
        <li><a href="#reviews">Reviews</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Services</h4>
      <ul class="footer-links">
        <li><a href="#services">Hair Styling & Cuts</a></li>
        <li><a href="#services">Hair Colour & Highlights</a></li>
        <li><a href="#services">Hair Spa & Treatments</a></li>
        <li><a href="#services">Bridal Makeup</a></li>
        <li><a href="#services">Skin Care & Facials</a></li>
        <li><a href="#services">Waxing & Threading</a></li>
        <li><a href="#services">Nail Care</a></li>
        <li><a href="#services">Mehandi</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Working Hours</h4>
      <div class="footer-hours">
        <div class="hours-row"><span>Monday</span><span>9AM – 8PM</span></div>
        <div class="hours-row"><span>Tuesday</span><span>9AM – 8PM</span></div>
        <div class="hours-row"><span>Wednesday</span><span>9AM – 8PM</span></div>
        <div class="hours-row"><span>Thursday</span><span>9AM – 8PM</span></div>
        <div class="hours-row"><span>Friday</span><span>9AM – 8PM</span></div>
        <div class="hours-row"><span>Saturday</span><span>9AM – 8PM</span></div>
        <div class="hours-row"><span>Sunday</span><span>9AM – 6PM</span></div>
      </div>
      <div style="margin-top:16px;font-size:0.82rem;color:#666">
        📞 <a href="tel:9709864233" style="color:var(--gold-dark);text-decoration:none">9709864233</a>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <p>© <?= date('Y') ?> Style Trends Studio | All Rights Reserved | Saharsa, Bihar – 852201</p>
    <p>Designed with ♥ | <a href="admin/login.php">Admin</a></p>
  </div>
</footer>

<!-- Booking Success Modal -->
<div class="modal-overlay" id="booking-modal">
  <div class="modal-box">
    <button class="modal-close" onclick="document.getElementById('booking-modal').classList.remove('active')">✕</button>
    <div class="modal-icon">✅</div>
    <h3>Booking Confirmed!</h3>
    <p>Your appointment has been successfully reserved.</p>
    <div class="modal-ref" id="modal-ref">STS000000</div>
    <p style="font-size:0.85rem;color:#888">Please save this reference number</p>
    <div class="modal-details" id="modal-details"></div>
    <p style="font-size:0.82rem;color:#888;margin-top:12px">Confirmation details sent to your email/phone</p>
    <a href="tel:9709864233" class="whatsapp-btn" style="margin-top:16px;display:inline-flex">📞 Call Salon</a>
  </div>
</div>

<!-- Toast Container -->
<div id="toast-container"></div>

<script src="assets/js/main.js"></script>
</body>
</html>
