<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Market Pro - Local Market Price Monitor</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

  <div id="landingPage" class="page-container active">
    <!-- Header -->
    <header class="landing-header">
      <div class="container">
        <div class="logo logo-img">
          <!-- Ensure logo exists or user needs to provide one. Using placeholder or asset if exists -->
           <!-- Ideally we check if images/logo.jpg exists, but user provided this path. wrapping in asset. -->
          <img src="{{ asset('images/logo.jpg') }}" alt="Market Pro Logo" class="site-logo" />
          <span class="logo-text-main">Market Pro</span>
        </div>
        <nav class="nav">
          <a href="#about">About Us</a>
          <a href="#features">Features</a>
          <a href="#subscribe" class="nav-subscribe">Subscribe</a>
          <a href="#contact">Contact</a>
          <a href="{{ route('login') }}" class="login-btn">
            <span>👤</span> Login
          </a>
        </nav>
      </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
      <div class="container">
        <div class="hero-content">
          <h1 class="hero-title">Track prices. Compare vendors. Buy smarter.</h1>
          <p class="hero-subtitle">
            Market Pro helps you monitor local market prices for commodities like vegetables, grains, and poultry.
            Compare vendor offers, save favorites, and set price alerts — all in one place.
          </p>
          <div class="hero-buttons">
            <a href="{{ route('signup') }}" class="btn-primary">Get Started</a>
            <a href="{{ route('login') }}" class="btn-secondary">Sign In</a>
            <!-- Assuming 'home.html' leads to dashboard or main verified area. 
                 If user is not logged in, this might redirect to login, which is fine. 
                 Using route('dashboard') as it's the standard authenticated home. -->
            @auth
              <a href="{{ route('dashboard') }}" class="btn-tertiary">Explore Commodities →</a>
            @else
              <a href="{{ route('login') }}" class="btn-tertiary">Explore Commodities →</a>
            @endauth
          </div>

          <div class="live-prices" aria-label="Market snapshot">
            <div class="live-pill">
              <span class="lp-dot" aria-hidden="true"></span>
              Tomatoes <span class="lp-price" id="priceTomato">—</span>
            </div>
            <div class="live-pill">
              <span class="lp-dot" aria-hidden="true"></span>
              Rice 1kg <span class="lp-price" id="priceRice">—</span>
            </div>
            <div class="live-pill">
              <span class="lp-dot" aria-hidden="true"></span>
              Chicken <span class="lp-price" id="priceChicken">—</span>
            </div>
            <div class="live-note" id="snapshotNote">Averages are calculated from vendor offers in this browser.</div>
          </div>
<div class="hero-trust">
            <div class="trust-item"><span class="dot"></span> Transparent vendor pricing</div>
            <div class="trust-item"><span class="dot"></span> Favorites & price alerts</div>
            <div class="trust-item"><span class="dot"></span> Category-based commodities</div>
          </div>
        </div>
        <div class="hero-image">
          <div class="hero-visual" aria-label="Market Pro dashboard illustration">
            <svg class="hero-svg" viewBox="0 0 720 520" role="img" aria-hidden="true">
              <defs>
                <linearGradient id="mpRed" x1="0" x2="1" y1="0" y2="1">
                  <stop offset="0" stop-color="#e74c3c"/>
                  <stop offset="1" stop-color="#c0392b"/>
                </linearGradient>
                <filter id="softShadow" x="-20%" y="-20%" width="140%" height="140%">
                  <feDropShadow dx="0" dy="10" stdDeviation="14" flood-color="#000" flood-opacity="0.18"/>
                </filter>
              </defs>

              <!-- Card background -->
              <rect x="24" y="24" width="672" height="472" rx="26" fill="#ffffff" opacity="0.94" filter="url(#softShadow)"/>
              <rect x="24" y="24" width="672" height="472" rx="26" fill="none" stroke="#ffffff" opacity="0.35"/>

              <!-- Top tabs -->
              <g transform="translate(60 60)">
                <rect x="0" y="0" width="160" height="44" rx="22" fill="#fff" stroke="rgba(192,57,43,0.18)"/>
                <text x="80" y="28" text-anchor="middle" font-size="14" font-weight="800" fill="#c0392b">Commodities</text>

                <rect x="176" y="0" width="120" height="44" rx="22" fill="#fff" stroke="rgba(0,0,0,0.08)"/>
                <text x="236" y="28" text-anchor="middle" font-size="14" font-weight="800" fill="#2c3e50">Vendors</text>

                <rect x="308" y="0" width="120" height="44" rx="22" fill="#fff" stroke="rgba(0,0,0,0.08)"/>
                <text x="368" y="28" text-anchor="middle" font-size="14" font-weight="800" fill="#2c3e50">Products</text>
              </g>

              <!-- Chart area -->
              <g transform="translate(60 132)">
                <text x="0" y="0" font-size="16" font-weight="900" fill="#2c3e50">Price trend (avg)</text>
                <text x="0" y="22" font-size="12" font-weight="700" fill="#7f8c8d">Vegetables • Grains • Poultry</text>

                <rect x="0" y="40" width="420" height="220" rx="18" fill="#f8f9fa" stroke="rgba(0,0,0,0.06)"/>

                <!-- grid lines -->
                <g opacity="0.18" stroke="#2c3e50" stroke-width="1">
                  <line x1="28" y1="84" x2="392" y2="84"/>
                  <line x1="28" y1="132" x2="392" y2="132"/>
                  <line x1="28" y1="180" x2="392" y2="180"/>
                  <line x1="28" y1="228" x2="392" y2="228"/>
                </g>

                <!-- bars -->
                <g transform="translate(28 70)">
                  <rect x="0" y="108" width="34" height="70" rx="10" fill="url(#mpRed)" opacity="0.45"/>
                  <rect x="54" y="82" width="34" height="96" rx="10" fill="url(#mpRed)" opacity="0.62"/>
                  <rect x="108" y="98" width="34" height="80" rx="10" fill="url(#mpRed)" opacity="0.52"/>
                  <rect x="162" y="60" width="34" height="118" rx="10" fill="url(#mpRed)" opacity="0.82"/>
                  <rect x="216" y="74" width="34" height="104" rx="10" fill="url(#mpRed)" opacity="0.68"/>
                  <rect x="270" y="92" width="34" height="86" rx="10" fill="url(#mpRed)" opacity="0.56"/>
                  <rect x="324" y="66" width="34" height="112" rx="10" fill="url(#mpRed)" opacity="0.76"/>
                </g>

                <!-- trend line -->
                <path d="M 28 220
                         C 86 206, 110 160, 162 168
                         C 214 176, 238 118, 270 134
                         C 302 150, 332 116, 392 96"
                      fill="none" stroke="url(#mpRed)" stroke-width="6" stroke-linecap="round"/>

                <!-- points -->
                <g fill="#ffffff" stroke="url(#mpRed)" stroke-width="4">
                  <circle cx="28" cy="220" r="8"/>
                  <circle cx="162" cy="168" r="8"/>
                  <circle cx="270" cy="134" r="8"/>
                  <circle cx="392" cy="96" r="8"/>
                </g>
              </g>

              <!-- Vendor cards -->
              <g transform="translate(510 150)">
                <text x="0" y="-18" font-size="16" font-weight="900" fill="#2c3e50">Best offers</text>

                <g>
                  <rect x="0" y="0" width="170" height="96" rx="18" fill="#ffffff" stroke="rgba(0,0,0,0.06)" filter="url(#softShadow)"/>
                  <circle cx="28" cy="34" r="16" fill="url(#mpRed)" opacity="0.9"/>
                  <text x="54" y="32" font-size="14" font-weight="900" fill="#2c3e50">Vendor A</text>
                  <text x="54" y="54" font-size="12" font-weight="700" fill="#7f8c8d">Tomatoes</text>
                  <rect x="18" y="62" width="120" height="26" rx="13" fill="rgba(231,76,60,0.12)"/>
                  <text id="svgOfferTomato" x="78" y="80" text-anchor="middle" font-size="12" font-weight="900" fill="#c0392b">—</text>
                </g>

                <g transform="translate(0 114)">
                  <rect x="0" y="0" width="170" height="96" rx="18" fill="#ffffff" stroke="rgba(0,0,0,0.06)" filter="url(#softShadow)"/>
                  <circle cx="28" cy="34" r="16" fill="url(#mpRed)" opacity="0.75"/>
                  <text x="54" y="32" font-size="14" font-weight="900" fill="#2c3e50">Vendor B</text>
                  <text x="54" y="54" font-size="12" font-weight="700" fill="#7f8c8d">Rice 1kg</text>
                  <rect x="18" y="62" width="120" height="26" rx="13" fill="rgba(231,76,60,0.12)"/>
                  <text id="svgOfferRice" x="78" y="80" text-anchor="middle" font-size="12" font-weight="900" fill="#c0392b">—</text>
                </g>
              </g>

              <!-- Alert bubble -->
              <g transform="translate(510 386)">
                <rect x="0" y="0" width="170" height="90" rx="18" fill="#f8f9fa" stroke="rgba(0,0,0,0.06)"/>
                <g transform="translate(18 20)">
                  <path d="M18 30c6 0 10-4 10-10 0-5-2-9-6-11V7c0-2-2-4-4-4s-4 2-4 4v2C10 11 8 15 8 20c0 6 4 10 10 10z"
                        fill="url(#mpRed)" opacity="0.95"/>
                  <circle cx="18" cy="34" r="4" fill="#c0392b"/>
                </g>
                <text x="62" y="34" font-size="14" font-weight="900" fill="#2c3e50">Price Alerts</text>
                <text x="62" y="54" font-size="12" font-weight="700" fill="#7f8c8d">Notify when prices drop</text>

                <!-- mini sparkline -->
                <path d="M18 74 C 38 60, 60 86, 82 70 S 128 68, 152 58"
                      fill="none" stroke="url(#mpRed)" stroke-width="4" stroke-linecap="round" opacity="0.9"/>
              </g>

              <!-- category chips -->
              <g transform="translate(70 418)" opacity="0.92" font-family="system-ui, -apple-system, Segoe UI, Roboto, Arial">
                <rect x="0" y="-18" width="120" height="36" rx="18" fill="rgba(231,76,60,0.12)"/>
                <text x="60" y="6" text-anchor="middle" font-size="12" font-weight="800" fill="#c0392b">Vegetables</text>

                <rect x="132" y="-18" width="92" height="36" rx="18" fill="rgba(231,76,60,0.12)"/>
                <text x="178" y="6" text-anchor="middle" font-size="12" font-weight="800" fill="#c0392b">Grains</text>

                <rect x="236" y="-18" width="92" height="36" rx="18" fill="rgba(231,76,60,0.12)"/>
                <text x="282" y="6" text-anchor="middle" font-size="12" font-weight="800" fill="#c0392b">Poultry</text>
              </g>
            </svg>

            <div class="hero-visual-caption">
              Real-time averages, vendor offers, and alerts — built for vegetables, grains, and poultry.
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- About Us Section (new text) -->
    <section id="about" class="about-section">
      <div class="container">
        <h2 class="section-heading">About Us</h2>
        <div class="about-content">
          <div class="about-text">
            <h3>Local Market Price Monitor</h3>
            <p>
              Market Pro is a platform that helps users track and compare local market prices easily.
            </p>
            <p>
              It supports consumers in finding the best prices and enables vendors to share prices transparently,
              promoting a fair and reliable market.
            </p>
          </div>
          <div class="about-stats">
            <div class="stat-card">
              <div class="stat-number" id="statVendors">0</div>
              <div class="stat-label">Vendors</div>
            </div>
            <div class="stat-card">
              <div class="stat-number" id="statProducts">0</div>
              <div class="stat-label">Products listed</div>
            </div>
            <div class="stat-card">
              <div class="stat-number" id="statCategories">3</div>
              <div class="stat-label">Categories</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Features Section (لسه زي ما هو) -->
    <section id="features" class="features-section">
      <div class="container">
        <h2 class="section-heading">Why Choose Market Pro?</h2>
        <div class="features-grid">
          <div class="feature-card">
            <div class="feature-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
            </div>
            <h3>Smart Search</h3>
            <p>Search products and vendor offers fast, and filter by category (vegetables, grains, poultry).</p>
          </div>
          <div class="feature-card">
            <div class="feature-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 1v22"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7H14a3.5 3.5 0 0 1 0 7H6"/></svg>
            </div>
            <h3>Compare Prices</h3>
            <p>See multiple vendor prices side-by-side and pick the best deal near you.</p>
          </div>
          <div class="feature-card">
            <div class="feature-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/></svg>
            </div>
            <h3>Favorites</h3>
            <p>Save the products you care about and access them quickly from your favorites page.</p>
          </div>
          <div class="feature-card">
            <div class="feature-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 10-12 0c0 7-3 7-3 7h18s-3 0-3-7"/><path d="M13.73 21a2 2 0 01-3.46 0"/></svg>
            </div>
            <h3>Price Alerts</h3>
            <p>Set a target price and get alerts when the market price drops (demo alerts supported).</p>
          </div>
        </div>
      </div>
    </section>

    
    <!-- Testimonials -->
    <section class="testimonials" id="testimonials">
      <div class="container">
        <h2 class="section-heading">What users say</h2>
        <p class="section-subheading">Real feedback from customers and vendors using Market Pro.</p>

        <div class="testimonials-grid">
          <div class="testimonial-card">
            <div class="testimonial-stars">★★★★★</div>
            <p class="testimonial-text">“I finally know the average price before I buy. Favorites + alerts saved me money.”</p>
            <div class="testimonial-person">
              <div class="tp-avatar">A</div>
              <div>
                <div class="tp-name">Ahmed</div>
                <div class="tp-role">Customer</div>
              </div>
            </div>
          </div>

          <div class="testimonial-card">
            <div class="testimonial-stars">★★★★★</div>
            <p class="testimonial-text">“Listing my offers is easy, and customers can compare fairly. More visibility for my shop.”</p>
            <div class="testimonial-person">
              <div class="tp-avatar">S</div>
              <div>
                <div class="tp-name">Sara</div>
                <div class="tp-role">Vendor</div>
              </div>
            </div>
          </div>

          <div class="testimonial-card">
            <div class="testimonial-stars">★★★★★</div>
            <p class="testimonial-text">“The category view (vegetables / grains / poultry) makes it super fast to find what I need.”</p>
            <div class="testimonial-person">
              <div class="tp-avatar">M</div>
              <div>
                <div class="tp-name">Mahmoud</div>
                <div class="tp-role">Shopper</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Subscribe Section (Demo - saved to LocalStorage) -->
    <section id="subscribe" class="subscribe-section">
      <div class="container">
        <div class="subscribe-card">
          <div class="subscribe-text">
            <h2 class="section-heading">Subscribe for market updates</h2>
            <p class="section-subheading">
              Get notified about market news, new vendor offers, and price drops — demo subscription is saved in this browser.
            </p>

            <ul class="subscribe-bullets">
              <li>Choose what you want: news, offers, or alerts</li>
              <li>Select categories: vegetables, grains, poultry</li>
              <li>Manage anytime from your profile</li>
            </ul>
          </div>

          <div class="subscribe-form">
            <form id="subscribeForm">
              <label class="sub-label">Email</label>
              <input class="input" type="email" id="subscribeEmail" placeholder="you@example.com" required />

              <div class="sub-grid">
                <div>
                  <div class="sub-label" style="margin-top:10px;">Update types</div>
                  <label class="sub-check"><input type="checkbox" id="subTypeNews" /> Market news</label>
                  <label class="sub-check"><input type="checkbox" id="subTypeOffers" /> New vendor offers</label>
                  <label class="sub-check"><input type="checkbox" id="subTypeAlerts" /> Price drops</label>
                </div>
                <div>
                  <div class="sub-label" style="margin-top:10px;">Categories</div>
                  <label class="sub-check"><input type="checkbox" name="subCats" value="vegetables" checked /> Vegetables</label>
                  <label class="sub-check"><input type="checkbox" name="subCats" value="grains" checked /> Grains</label>
                  <label class="sub-check"><input type="checkbox" name="subCats" value="poultry" checked /> Poultry</label>
                </div>
              </div>

              <button class="btn-primary" type="submit" style="margin-top:14px; width:100%; text-align:center;">Subscribe</button>
              <div class="sub-note">Demo only — your subscription is stored in LocalStorage on this device.</div>
            </form>

            <div id="subscribeStatus" style="margin-top:12px;"></div>
          </div>
        </div>
      </div>
    </section>

<!-- Footer -->
    <footer id="contact" class="landing-footer">
      <div class="container">
        <div class="footer-content">
          <div class="footer-col">
            <div class="logo logo-img">
              <img src="{{ asset('images/logo.jpg') }}" alt="Market Pro Logo" class="site-logo" />
              <span class="logo-text-main">Market Pro</span>
            </div>
            <p>Your trusted local market price monitor</p>
          </div>
          <div class="footer-col">
            <h4>Quick Links</h4>
            <ul>
              <li><a href="#about">About Us</a></li>
              <li><a href="#features">Features</a></li>
              <li><a href="{{ route('login') }}">Login</a></li>
              <li><a href="{{ route('signup') }}">Sign Up</a></li>
            </ul>
          </div>
          <div class="footer-col">
            <h4>Contact Us</h4>
            <ul>
              <li>📧 info@marketpro.com</li>
              <li>📱 +20 123 456 7890</li>
              <li>📍 Cairo, Egypt</li>
            </ul>
          </div>
          <div class="footer-col">
            <h4>Follow Us</h4>
            <div class="social-links">
              <a href="#" class="social-icon">📘</a>
              <a href="#" class="social-icon">📷</a>
              <a href="#" class="social-icon">🐦</a>
            </div>
          </div>
        </div>
        <div class="footer-bottom">
          <p>&copy; 2025 Market Pro. All rights reserved.</p>
        </div>
      </div>
    </footer>
  </div>


  <!-- Profile Modal -->
  <div id="profileOverlay" class="modal-overlay">
    <div class="modal">
      <div class="modal-header">
        <div class="modal-title">My profile</div>
        <button class="modal-close" onclick="closeProfileModal()">×</button>
      </div>

      <div class="modal-body">
        <div style="display:flex; align-items:center; gap:10px; margin-bottom:12px;">
          <div class="avatar" id="profileAvatar">U</div>
          <div style="flex:1;">
            <div style="display:flex; align-items:center; justify-content:space-between; gap:10px;">
              <div>
                <div style="font-weight:600; color:#2c3e50;" id="profileName">User name</div>
                <div style="font-size:12px; color:#7f8c8d;" id="profileEmail">user@mail.com</div>
              </div>
              <button class="modal-btn" id="profileEditBtn" onclick="enterProfileEditMode()" style="padding:8px 12px; border-radius:999px;">✏️ Edit</button>
            </div>
          </div>
        </div>

        <div id="profileRoleBadge" style="display:none; margin-left:46px; margin-top:-4px; width:fit-content; font-size:11px; padding:4px 10px; border-radius:999px; background:#f1f2f6; color:#2c3e50; font-weight:700; letter-spacing:.5px;"></div>

        <!-- View mode info -->
        <div id="profileInfo" style="margin-top:12px; font-size:13px;"></div>

        <!-- Edit mode form -->
        <div id="profileEditForm" style="display:none; margin-top:12px;">
          <div class="form-grid" style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
            <div>
              <label style="font-size:12px; color:#7f8c8d;">Phone</label>
              <input class="input" id="profilePhone" placeholder="e.g. 01000000000" />
            </div>
            <div>
              <label style="font-size:12px; color:#7f8c8d;">Company</label>
              <input class="input" id="profileCompany" placeholder="e.g. King Foods" />
            </div>
          </div>

          <div style="margin-top:10px;">
            <label style="font-size:12px; color:#7f8c8d;">Address</label>
            <input class="input" id="profileAddress" placeholder="e.g. Cairo, Egypt" />
          </div>

          <div style="margin-top:10px;">
            <label style="font-size:12px; color:#7f8c8d;">Bio</label>
            <textarea class="input" id="profileBio" rows="3" placeholder="Tell people about you..."></textarea>
          </div>

          <div style="margin-top:10px;">
            <label style="font-size:12px; color:#7f8c8d;">Profile image</label>
            <input class="input" type="file" id="profileAvatarInput" accept="image/*" />
            <div style="font-size:12px; color:#95a5a6; margin-top:6px;">Optional — choose an image to replace the avatar.</div>
          </div>
        </div>

        <!-- Stats -->
        <div id="profileDetails" style="margin-top:12px; font-size:13px;"></div>
      </div>

      <div class="modal-actions">
        <button class="modal-btn" id="profileCancelBtn" onclick="cancelProfileEdit()" style="display:none;">Cancel</button>
        <button class="modal-btn primary" id="profileSaveBtn" onclick="saveProfileEdits()" style="display:none;">Save</button>
        <button class="modal-btn primary" id="profileOkBtn" onclick="closeProfileModal()">OK</button>
      </div>
    </div>
  </div>


  <script src="{{ asset('js/main.js') }}"></script>

  <script>
    (function(){
      // Make the landing page reflect the REAL demo data (LocalStorage)
      // so it looks believable (no random numbers / fake counters).

      function safeParse(json, fallback){
        try { return JSON.parse(json); } catch { return fallback; }
      }

      const products = safeParse(localStorage.getItem('products'), []);
      const users = safeParse(localStorage.getItem('users'), []);

      const productCount = Array.isArray(products) ? products.length : 0;
      const vendorCount = Array.isArray(users)
        ? users.filter(u => String(u?.role || '').toLowerCase() === 'vendor').length
        : 0;

      const statVendors = document.getElementById('statVendors');
      const statProducts = document.getElementById('statProducts');
      const statCategories = document.getElementById('statCategories');
      if (statVendors) statVendors.textContent = String(vendorCount);
      if (statProducts) statProducts.textContent = String(productCount);
      if (statCategories) statCategories.textContent = '3';

      // Helper: format price
      function fmtEGP(n){
        const num = Number(n);
        if (!Number.isFinite(num)) return '—';
        return num.toFixed(0) + ' EGP';
      }

      // Compute realistic averages from existing offers
      function avgFor(nameIncludes){
        const list = (Array.isArray(products) ? products : []).filter(p => {
          const n = String(p?.name || '').toLowerCase();
          return nameIncludes.some(k => n.includes(k));
        });
        const prices = list.map(p => Number(p?.price)).filter(Number.isFinite);
        if (!prices.length) return null;
        const avg = prices.reduce((a,c)=>a+c,0) / prices.length;
        return Math.round(avg);
      }

      const tomatoAvg = avgFor(['tomato', 'tomatoes', 'طماطم']);
      const riceAvg = avgFor(['rice', 'رز']);
      const chickenAvg = avgFor(['chicken', 'دجاج', 'فراخ']);

      function minFor(nameIncludes){
        const list = (Array.isArray(products) ? products : []).filter(p => {
          const n = String(p?.name || '').toLowerCase();
          return nameIncludes.some(k => n.includes(k));
        });
        const prices = list.map(p => Number(p?.price)).filter(Number.isFinite);
        if (!prices.length) return null;
        return Math.round(Math.min(...prices));
      }

      const tomatoMin = minFor(['tomato', 'tomatoes', 'طماطم']);
      const riceMin = minFor(['rice', 'رز']);

      const priceTomato = document.getElementById('priceTomato');
      const priceRice = document.getElementById('priceRice');
      const priceChicken = document.getElementById('priceChicken');
      if (priceTomato) priceTomato.textContent = fmtEGP(tomatoAvg);
      if (priceRice) priceRice.textContent = fmtEGP(riceAvg);
      if (priceChicken) priceChicken.textContent = fmtEGP(chickenAvg);

      // Update SVG "best offers" if present
      const svgOfferTomato = document.getElementById('svgOfferTomato');
      const svgOfferRice = document.getElementById('svgOfferRice');
      if (svgOfferTomato) svgOfferTomato.textContent = tomatoMin ? (`from ${fmtEGP(tomatoMin)}/kg`) : '—';
      if (svgOfferRice) svgOfferRice.textContent = riceMin ? (`from ${fmtEGP(riceMin)}`) : '—';

      const note = document.getElementById('snapshotNote');
      if (note) {
        if (productCount === 0) {
          note.textContent = 'Add vendor products to see real averages here (Products page).';
        } else {
          note.textContent = 'Averages are calculated from your saved vendor offers in this browser.';
        }
      }
    })();
  </script>
</body>
</html>
