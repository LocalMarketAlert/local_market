<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Market Pro - Products</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

  <!-- Progress Bar -->
  <div class="progress-bar" id="progressBar"></div>

  <div id="productsPage" class="page-container active">
    <div class="top-bar"></div>

    <div class="layout">
      <aside class="sidebar">
        <div class="logo">
          <span class="dots">•••</span>
          <span class="red">Market</span>
          <span>Pro</span>
        </div>

        <div class="menu-title">Home</div>
        <div>
          <div class="menu-item" onclick="window.location.href='{{ route('dashboard') }}'">
            <div class="icon-box"></div>
            <span>Dashboard</span>
          </div>
          <div class="menu-item active" id="menuProducts">
            <div class="icon-box"></div>
            <span>Products</span>
          </div>
          <div class="menu-item" onclick="window.location.href='home.html'">
            <div class="icon-box"></div>
            <span>Commoditis</span>
          </div>
          <div class="menu-item" onclick="window.location.href='vendors.html'">
            <div class="icon-box"></div>
            <span>Vendors</span>
          </div>
          <div class="menu-item" id="menuFavorites">
            <div class="icon-box"></div>
            <span>Favorites</span>
          </div>
        </div>
      </aside>

      <main class="main">
        <div class="top-row">
          <div class="search-area">
            <div class="search-box">
              <div class="search-icon"></div>
              <input type="text" class="search-input" id="searchInput" placeholder="Search Best Prices" />
            </div>
            
            <!-- 🔔 Price Alerts Button -->
            <button class="alarm-btn" id="alarmBtn" onclick="openAlarmModal()">
              <span class="alarm-icon">🔔</span>
              <span class="alarm-text">Price Alerts</span>
              <span class="alarm-badge" id="alarmBadge" style="display:none;">0</span>
            </button>
          </div>

          <div class="user-card">
            <div class="user-header">
              <div class="user-info">
                <div class="avatar" id="userAvatar">J</div>
                <div class="user-text">
                  <div class="name" id="userName">Jane Doe</div>
                  <div class="email" id="userEmail">jane@marketpro.com</div>
                </div>
              </div>
              <div class="arrow"></div>
            </div>

            <div class="user-links">
              <div class="user-link" id="myProfileBtn">
                <div class="user-link-icon"></div>
                <span>My Profile</span>
              </div>
              <div class="user-link" onclick="toggleDarkMode()">
                <div class="user-link-icon">🌙</div>
                <span>Dark Mode</span>
              </div>
              <div class="user-link" id="logoutBtn">
                <div class="user-link-icon"></div>
                <span>Logout</span>
              </div>
            </div>
          </div>
        </div>

        <!-- عنوان + فلتر الأقسام -->
        <div class="products-header">
          <div class="section-title">Products</div>

          <div style="display:flex; align-items:center; gap:10px; position:relative;">
            <select id="sortSelect" class="sort-select" aria-label="Sort products">
              <option value="relevance">Sort: Relevance</option>
              <option value="price_asc">Lowest price</option>
              <option value="price_desc">Highest price</option>
              <option value="newest">Newest</option>
              <option value="rating">Top rated</option>
            </select>

            <button class="add-product-btn small-category-btn" id="categoryFilterBtn">
              All categories ▼
            </button>

            <!-- القائمة المنسدلة -->
            <div class="category-dropdown" id="categoryDropdown">
              <div class="category-option" onclick="window.location.href='{{ route('products') }}'">All categories</div>
              @foreach($categories as $category)
                <div class="category-option" onclick="window.location.href='{{ route('products', ['category' => $category->category_id]) }}'">
                  {{ $category->category_name }}
                </div>
              @endforeach
            </div>

            <button class="add-product-btn" id="addCategoryBtn" onclick="openAddCategoryModal()" style="margin-right: 5px; background-color: #2ecc71;">
              <span>+</span> Add Category
            </button>
            <button class="add-product-btn" id="addProductBtn" onclick="openAddProductModal()">
              <span>+</span> Add Product
            </button>
          </div>
        </div>

        <div class="products-grid" id="productsContainer">
          @forelse($products as $product)
            <div class="product-card">
              <div class="product-img-box">
                <div class="product-img" style="background:#ecf0f1; display:flex; align-items:center; justify-content:center; color:#95a5a6; font-size:40px;">📦</div>
                <!-- Favorites logic is simplified for now as it relies on JS/LocalStorage in the original implementation.
                     For full functionality, this would need a backend favorites table. -->
                <button class="fav-btn">🤍</button>
              </div>
              <div class="product-info">
                 <!-- Logic to get the latest price if available -->
                 @php
                    $latestPrice = $product->prices->sortByDesc('date')->first();
                    $priceAmount = $latestPrice ? $latestPrice->price : 'N/A';
                    $marketName = $latestPrice && $latestPrice->market ? $latestPrice->market->market_name : 'Unknown Market';
                 @endphp
                <div class="product-price">{{ $priceAmount }} EGP</div>
                <div class="product-name">{{ $product->commodity_name }}</div>
                <div class="product-meta">
                  <span>📍 {{ $marketName }}</span>
                  <span>DATA: {{ $product->category->category_name ?? '' }}</span>
                </div>
                <!-- Cart logic placeholder -->
                <button class="add-cart-btn">Add to Cart</button>
              </div>
            </div>
          @empty
             <div style="grid-column:1/-1; text-align:center; padding:40px; color:#7f8c8d;">
               <div style="font-size:40px; margin-bottom:10px;">🔍</div>
               <p>No products found matching your criteria.</p>
             </div>
          @endforelse
        </div>
      </main>
    </div>
  </div>

  <!-- Scroll to Top Button -->
  <div class="scroll-top" onclick="scrollToTop()">
    ⬆️
  </div>

  <!-- FAB للـ Vendors -->
  <div class="fab" onclick="window.location.href='vendors.html'" title="Compare Vendors">
    👥
  </div>

  <!-- Add Category Modal -->
  <div id="addCategoryOverlay" class="modal-overlay">
    <div class="modal">
      <div class="modal-header">
        <div class="modal-title">Add New Category</div>
        <button class="modal-close" onclick="closeAddCategoryModal()">×</button>
      </div>
      <div class="modal-body">
        <form action="{{ route('categories.store') }}" method="POST">
          @csrf
          <label>Category Name (English/Arabic)</label>
          <input type="text" name="category_name" placeholder="e.g. Fruits (الفواكه)" required />
          
          <div class="modal-actions" style="margin-top:20px;">
            <button type="button" class="modal-btn secondary" onclick="closeAddCategoryModal()">Cancel</button>
            <button type="submit" class="modal-btn primary">Save Category</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Add Product Modal -->
  <div id="addProductOverlay" class="modal-overlay">
    <div class="modal modal-large">
      <div class="modal-header">
        <div class="modal-title" id="addProductModalTitle">Add New Product</div>
        <button class="modal-close" onclick="closeAddProductModal()">×</button>
      </div>
      <div class="modal-body">
        <form action="{{ route('products.store') }}" method="POST" id="addProductForm">
           @csrf
          <input type="hidden" id="editProductId" value="" />
          <label>Product Name</label>
          <input type="text" name="productName" id="productName" placeholder="e.g. Rice 1kg" required />

          <label>Location</label>
          <input type="text" name="location" id="productLocation" placeholder="e.g. Cairo, Nasr City" required />

          <label>Price (EGP)</label>
          <input type="number" name="productPrice" id="productPrice" placeholder="e.g. 50" required />

          <label>Category</label>
          <select name="category" id="productCategory" required>
            <option value="">Choose category</option>
            @foreach($categories as $category)
                <option value="{{ $category->category_id }}">{{ $category->category_name }}</option>
            @endforeach
          </select>

          <label>
            Product Image <span id="productImageRequiredStar" style="color:#e74c3c;">*</span>
             <!-- Image upload not fully implemented in controller yet, keeping placeholder logic for now -->
          </label>
            <!-- Disabled required for now as controller doesn't handle image file yet -->
          <input type="file" id="productImage" accept="image/*" />

          <div class="modal-actions" style="margin-top:20px;">
            <button type="button" class="modal-btn secondary" onclick="closeAddProductModal()">Cancel</button>
            <button type="submit" class="modal-btn primary" id="addProductSubmitBtn">Add Product</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Vendor Profile Modal -->
  <div id="vendorProfileOverlay" class="modal-overlay">
    <div class="modal modal-large">
      <div class="modal-header">
        <div class="modal-title">Complete Your Vendor Profile</div>
        <button class="modal-close" onclick="closeVendorProfileModal()">×</button>
      </div>
      <div class="modal-body">
        <form id="vendorProfileForm">
          <label>Market/Business Name</label>
          <input type="text" id="marketName" placeholder="e.g. Market Pro Services" required />

          <label>Business Address</label>
          <input type="text" id="businessAddress" placeholder="e.g. 123 Main St, Cairo" required />

          <label>Phone Number</label>
          <input type="tel" id="businessPhone" placeholder="e.g. +20 123 456 7890" required />

          <label>Description (Optional)</label>
          <textarea id="businessDescription" placeholder="Tell us about your market..." rows="4"></textarea>

          <div class="modal-actions" style="margin-top:20px;">
            <button type="button" class="modal-btn secondary" onclick="closeVendorProfileModal()">Skip for now</button>
            <button type="submit" class="modal-btn primary">Save Profile</button>
          </div>
        </form>
      </div>
    </div>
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

  <!-- 🔔 Price Alert Modal -->
  <div id="alarmOverlay" class="modal-overlay">
    <div class="modal modal-large">
      <div class="modal-header">
        <div class="modal-title">🔔 Price Alerts</div>
        <button class="modal-close" onclick="closeAlarmModal()">×</button>
      </div>
      <div class="modal-body">
        <p style="color:#7f8c8d; margin-bottom:15px;">
          Get notified when product prices drop to your target price!
        </p>
        
        <div id="alarmList" class="alarm-list"></div>
        
        <div class="add-alarm-form">
          <h4 style="margin-bottom:10px; color:#2c3e50;">Add New Alert</h4>
          <select id="alarmProductSelect">
            <option value="">Select a product...</option>
          </select>
          <input type="number" id="alarmTargetPrice" placeholder="Target price (EGP)" min="1" />
          <button class="modal-btn primary" onclick="addPriceAlert()">
            Add Alert
          </button>
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('js/main.js') }}"></script>
  <script>
    function openAddProductModal() {
      document.getElementById('addProductOverlay').classList.add('show');
    }

    function closeAddProductModal() {
      document.getElementById('addProductOverlay').classList.remove('show');
    }

    function openAddCategoryModal() {
      document.getElementById('addCategoryOverlay').classList.add('show');
    }

    function closeAddCategoryModal() {
      document.getElementById('addCategoryOverlay').classList.remove('show');
    }

    function closeVendorProfileModal() {
      document.getElementById('vendorProfileOverlay').classList.remove('show');
    }

    function closeProfileModal() {
      document.getElementById('profileOverlay').classList.remove('show');
    }

    function openAlarmModal() {
      document.getElementById('alarmOverlay').classList.add('show');
    }

    function closeAlarmModal() {
      document.getElementById('alarmOverlay').classList.remove('show');
    }

    // Toggle Category Dropdown
    const categoryBtn = document.getElementById('categoryFilterBtn');
    const categoryDropdown = document.getElementById('categoryDropdown');
    
    if (categoryBtn && categoryDropdown) {
      categoryBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        categoryDropdown.classList.toggle('show');
      });

      window.addEventListener('click', () => {
        categoryDropdown.classList.remove('show');
      });
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
      if (event.target.classList.contains('modal-overlay')) {
        event.target.classList.remove('show');
      }
    }
  </script>
</body>
</html>
