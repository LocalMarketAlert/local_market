<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Market Pro - Products</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <script>
      const USER_ID = {{ Auth::id() ?? 'null' }};
      const IS_VENDOR = {{ Auth::user()->type === 'vendor' ? 'true' : 'false' }};
      const PRODUCTS_ROUTE = "{{ route('products') }}";
      const FAVORITES_TOGGLE_ROUTE = "{{ route('favorites.toggle') }}";
      const ASSET_URL = "{{ asset('storage') }}";
  </script>
</head>
<body>

  <!-- Progress Bar -->
  <div class="progress-bar" id="progressBar"></div>

  <div id="productsPage" class="page-container active">
    <!-- Inline logout form -->
    <form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display: none;">
      @csrf
    </form>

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
          <div class="menu-item active" id="menuProducts" onclick="window.location.href='{{ route('products') }}'">
            <div class="icon-box">
               <svg class="icon" viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
            </div>
            <span>Products</span>
          </div>
          <div class="menu-item" onclick="window.location.href='{{ route('dashboard') }}'">
             <div class="icon-box">
               <svg class="icon" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
            </div>
            <span>Dashboard</span>
          </div>
          <div class="menu-item" onclick="window.location.href='{{ route('commodities') }}'">
            <div class="icon-box">
                <svg class="icon" viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
            </div>
            <span>Commodities</span>
          </div>
          <div class="menu-item" onclick="window.location.href='{{ route('vendors') }}'">
            <div class="icon-box">
                <svg class="icon" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            </div>
            <span>Vendors</span>
          </div>
          <div class="menu-item" id="menuFavorites" onclick="window.location.href='{{ route('favorites') }}'">
            <div class="icon-box">
                <svg class="icon" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
            </div>
            <span>Favorites</span>
          </div>
        </div>
      </aside>

      <main class="main">
        <div class="top-row">
          <div class="search-area">
            <div class="search-box">
              <div class="icon-box js-search-icon" style="border:none; width:auto;">
                 <svg class="icon" viewBox="0 0 24 24" style="width:16px; height:16px; color:#95a5a6;"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
              </div>
              <input type="text" class="search-input" id="searchInput" placeholder="Search Best Prices" />
            </div>
            
            <!-- ðŸ”” Price Alerts Button -->
            @if(Auth::user()->type !== 'vendor')
            <button class="alarm-btn" id="alarmBtn" onclick="openAlarmModal()">
              <span class="alarm-icon">🔔</span>
              <span class="alarm-text">Price Alerts</span>
              <span class="alarm-badge" id="alarmBadge" style="display:none;">0</span>
            </button>
            @endif
          </div>

          @if(Auth::user()->type !== 'vendor')
          <div class="notification-area" onclick="toggleNotifications(event)">
            <div class="notification-bell">
               <svg class="icon" viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
               <div class="notification-badge" id="notificationBadge" style="display:none;">0</div>
            </div>
            <div class="notification-dropdown" id="notificationDropdown" onclick="event.stopPropagation()">
               <div class="notification-header">
                  <span>Notifications ðŸ””</span>
               </div>
               <div class="notification-list" id="notificationList">
                  <div style="text-align:center; padding:20px; color:#95a5a6;">No new notifications</div>
               </div>
            </div>
          </div>
          @endif

          <div class="user-card">
            <div class="user-header">
              <div class="user-info">
                  @if(Auth::user()->avatar)
                    <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="avatar" style="object-fit:cover;" id="userAvatar">
                  @else
                    <div class="avatar" id="userAvatar">{{ substr(Auth::user()->name ?? 'U', 0, 1) }}</div>
                  @endif
                <div class="user-text">
                  <div class="name" id="userName">{{ Auth::user()->name }}</div>
                  <div class="email" id="userEmail">{{ Auth::user()->email }}</div>
                </div>
              </div>
              <div class="arrow"></div>
            </div>

             <div class="user-links">
                <div class="user-link" id="myProfileBtn" onclick="openGlobalProfileModal()">
                 <div class="icon-box" style="width:20px; height:20px; border:none; margin-right:5px;">
                   <svg class="icon" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                </div>
                <span>My Profile</span>
              </div>
              <div class="user-link" onclick="toggleDarkMode()">
                 <div class="icon-box" style="width:20px; height:20px; border:none; margin-right:5px;">
                   <svg class="icon" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
                 </div>
                <span>Dark Mode</span>
              </div>
              <div class="user-link" id="logoutBtn" onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">
                 <div class="icon-box" style="width:20px; height:20px; border:none; margin-right:5px;">
                   <svg class="icon" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                 </div>
                <span>Logout</span>
              </div>
            </div>
          </div>
        </div>

        @if(Auth::user()->type === 'vendor' && !Auth::user()->is_active)
        <!-- Persistent Restriction Banner -->
        <div id="restrictionBanner" style="background:#fdedec; border:1px solid #e74c3c; color:#c0392b; padding:15px; border-radius:12px; margin-bottom:20px; display:flex; align-items:center; gap:12px; animation: slideDown 0.5s ease;">
            <div style="background:#e74c3c; color:white; width:30px; height:30px; border-radius:50%; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                <svg class="icon" viewBox="0 0 24 24" style="width:18px; height:18px;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
            </div>
            <div>
                <strong style="display:block; margin-bottom:2px;">Account Inactive</strong>
                <span style="font-size:14px;">Your vendor account is currently inactive. You can browse products, but adding, editing, or deleting is restricted until your account is approved.</span>
            </div>
        </div>
        <style>
            @keyframes slideDown {
                from { opacity: 0; transform: translateY(-10px); }
                to { opacity: 1; transform: translateY(0); }
            }
        </style>
        @endif

        <!-- Header + Filters -->
        <div class="products-header">
          <div class="section-title">Products</div>

          <div style="display:flex; align-items:center; gap:10px; position:relative;">
            <select id="sortSelect" class="sort-select" aria-label="Sort products" onchange="fetchProducts()">
              <option value="relevance">Sort: Relevance</option>
              <option value="price_asc">Lowest price</option>
              <option value="price_desc">Highest price</option>
              <option value="newest">Newest</option>
            </select>

            <!-- Custom Category Dropdown -->
            <div style="position:relative; display:inline-block;">
                <button class="add-product-btn small-category-btn" id="categoryFilterBtn" onclick="toggleCategoryDropdown()" style="background:#e74c3c; color:white; border:none; padding:10px 20px; border-radius:30px; font-weight:700; cursor:pointer; display:flex; align-items:center; gap:5px;">
                  <span id="categoryBtnText">All categories</span>
                  <span style="font-size:10px;">&#9660;</span>
                </button>
                <div id="categoryDropdown" style="display:none; position:absolute; top:110%; right:0; background:white; border:1px solid #eee; border-radius:10px; box-shadow:0 10px 30px rgba(0,0,0,0.1); width:200px; z-index:100; overflow:hidden;">
                    <div class="category-option" onclick="selectCategory('', 'All categories')" style="padding:10px 15px; cursor:pointer; hover:bg-gray-100;">All categories</div>
                    @foreach($categories as $category)
                        <div class="category-option" onclick="selectCategory('{{ $category->category_id }}', '{{ addslashes($category->category_name) }}')" style="padding:10px 15px; cursor:pointer;">{{ $category->category_name }}</div>
                    @endforeach
                </div>
            </div>

            @if(Auth::user()->type === 'vendor')
            <div style="display:flex; gap:10px;">
                <button class="add-product-btn" id="addCategoryBtn" onclick="openAddCategoryModal()" style="background:#3498db; color:white; border:none; padding:10px 20px; border-radius:30px; font-weight:700; cursor:pointer; display:flex; align-items:center; gap:5px;">
                  <span>+</span> Add Category
                </button>
                <a href="{{ route('prices.create') }}" class="add-product-btn" id="addPriceBtn" style="background:#f39c12; color:white; border:none; padding:10px 20px; border-radius:30px; font-weight:700; cursor:pointer; display:flex; align-items:center; gap:5px; text-decoration:none;">
                  <span>+</span> Add Price
                </a>
                <button class="add-product-btn" id="addProductBtn" onclick="openAddProductModal()" style="background:#e74c3c; color:white; border:none; padding:10px 20px; border-radius:30px; font-weight:700; cursor:pointer; display:flex; align-items:center; gap:5px;">
                  <span>+</span> Add New Product
                </button>
            </div>
            @endif
          </div>
        </div>

        <div class="products-grid" id="productsContainer">
           <div class="skeleton-card skeleton"></div>
           <div class="skeleton-card skeleton"></div>
           <div class="skeleton-card skeleton"></div>
        </div>
      </main>
    </div>
  </div>

  <!-- Scroll to Top -->
  <div class="scroll-top" onclick="window.scrollTo({top:0, behavior:'smooth'})" style="cursor:pointer;">
    â¬†ï¸
  </div>

  <!-- Vendors FAB -->
  <div class="fab" onclick="window.location.href='{{ route('vendors') }}'" title="Compare Vendors" style="cursor:pointer;">
    ðŸ‘¥
  </div>




  <!-- ðŸ”” Price Alert Modal (Stubbed for now) -->
  <!-- Add/Edit Product Modal -->
  <div id="addProductOverlay" class="modal-overlay">
    <div class="modal">
      <div class="modal-header">
        <div class="modal-title" id="addProductModalTitle">Add New Product</div>
        <button class="modal-close" onclick="closeAddProductModal()">x</button>
      </div>
      <div class="modal-body">
        <form id="addProductForm" onsubmit="handleProductSubmit(event)">
          <input type="hidden" id="editProductId">
          
          <div class="form-group" style="margin-bottom:15px;">
            <label class="form-label" style="display:block; margin-bottom:5px; color:#2c3e50; font-size:14px; font-weight:600;">Product Name</label>
            <input type="text" id="productName" class="input" required placeholder="e.g. Rice, Tomatoes..." style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;">
          </div>

          <div class="form-grid" style="display:grid; grid-template-columns:1fr 1fr; gap:15px; margin-bottom:15px;">
             <div class="form-group">
                <label class="form-label" style="display:block; margin-bottom:5px; color:#2c3e50; font-size:14px; font-weight:600;">Category</label>
                <select id="productCategory" class="input" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;">
                   <option value="" disabled selected>Select Category</option>
                   @foreach($categories as $category)
                      <option value="{{ $category->category_id }}">{{ $category->category_name }}</option>
                   @endforeach
                </select>
             </div>
             <div class="form-group">
                <label class="form-label" style="display:block; margin-bottom:5px; color:#2c3e50; font-size:14px; font-weight:600;">Price (EGP)</label>
                <input type="number" id="productPrice" class="input" required min="0" step="0.01" placeholder="0.00" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;">
             </div>
          </div>

          <div class="form-group" style="margin-bottom:15px;">
            <label class="form-label" style="display:block; margin-bottom:5px; color:#2c3e50; font-size:14px; font-weight:600;">Location</label>
            <input type="text" id="productLocation" class="input" required placeholder="e.g. Cairo, Main Market" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;">
          </div>

          <div class="form-group" style="margin-bottom:20px;">
             <label class="form-label" style="display:block; margin-bottom:5px; color:#2c3e50; font-size:14px; font-weight:600;">Product Image</label>
             <input type="file" id="productImage" class="input" accept="image/*" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;" onchange="previewImage(this)">
             
             <!-- Image Preview -->
             <div id="imagePreviewWrapper" class="image-preview-wrapper" style="margin-top: 10px;">
                <div class="image-preview-container">
                    <img id="imagePreview" src="" alt="Image Preview">
                </div>
                <div style="text-align: center; margin-top: 5px;">
                    <button type="button" onclick="clearImagePreview()" style="font-size: 12px; color: #e74c3c; background: none; border: none; cursor: pointer; font-weight: 600;">Remove Image</button>
                </div>
             </div>
          </div>

          <div class="modal-actions" style="display:flex; justify-content:flex-end; gap:10px;">
            <button type="button" class="modal-btn" onclick="closeAddProductModal()" style="padding:10px 20px; border:1px solid #ddd; background:white; border-radius:8px; cursor:pointer;">Cancel</button>
            <button type="submit" class="modal-btn primary" style="padding:10px 20px; background:#e74c3c; color:white; border:none; border-radius:8px; cursor:pointer; font-weight:600;">Save Product</button>
          </div>
        </form>
      </div>
    </div>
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
          <div class="form-group" style="margin-bottom:15px;">
            <label class="form-label" style="display:block; margin-bottom:5px; color:#2c3e50; font-size:14px; font-weight:600;">Category Name</label>
            <input type="text" name="category_name" class="input" required placeholder="e.g. Dairy, Snacks..." style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;">
          </div>
          <div class="modal-actions" style="display:flex; justify-content:flex-end; gap:10px;">
            <button type="button" class="modal-btn" onclick="closeAddCategoryModal()" style="padding:10px 20px; border:1px solid #ddd; background:white; border-radius:8px; cursor:pointer;">Cancel</button>
            <button type="submit" class="modal-btn primary" style="padding:10px 20px; background:#3498db; color:white; border:none; border-radius:8px; cursor:pointer; font-weight:600;">Save Category</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div id="alarmOverlay" class="modal-overlay">
    <div class="modal modal-large">
      <div class="modal-header">
        <div class="modal-title">ðŸ”” Price Alerts</div>
        <button class="modal-close" onclick="closeAlarmModal()">Ã—</button>
      </div>
      <div class="modal-body">
        <p style="color:#7f8c8d; margin-bottom:15px;">
          Get notified when product prices drop to your target price!
        </p>
        <div id="alarmList" class="alarm-list"></div>
        <div class="add-alarm-form">
          <h4 style="margin-bottom:10px; color:#2c3e50;">Add New Alert</h4>
          <select id="alarmProductSelect" class="input" style="margin-bottom:10px;">
            <option value="">Select a product...</option>
          </select>
          <input type="number" id="alarmTargetPrice" placeholder="Target price (EGP)" min="1" class="input" style="margin-bottom:10px;" />
          <button class="modal-btn primary" onclick="alert('Alerts feature coming soon!')">
            Add Alert
          </button>
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('js/main.js') }}" defer></script>
  <script>
    // --- Constants ---
    // Note: USER_ID, IS_VENDOR, PRODUCTS_ROUTE are defined in head
    const ALERTS_ROUTE = "{{ route('price-alerts.index') }}"; 
    const ALERTS_STORE_ROUTE = "{{ route('price-alerts.store') }}";

    // Vendor Status (IS_VENDOR is global const)
    const IS_ACTIVE = {{ Auth::user()->is_active ? 'true' : 'false' }};
    const IS_RESTRICTED = (IS_VENDOR && !IS_ACTIVE);

    console.log('Vendor Status Check:', { IS_VENDOR, IS_ACTIVE, IS_RESTRICTED });

    // --- Global State ---
    let selectedCategory = '';
    const urlParams = new URLSearchParams(window.location.search);
    let initialSearch = urlParams.get('search') || '';
    let initialMinPrice = urlParams.get('min_price') || '';
    let initialMaxPrice = urlParams.get('max_price') || '';

    // --- DOM Loaded ---
    document.addEventListener('DOMContentLoaded', () => {
        // Pre-fill search input
        const searchInput = document.getElementById('searchInput');
        if (searchInput && initialSearch) {
            searchInput.value = initialSearch;
        }

        // Initial Fetch
        fetchProducts();

        // Setup Search Debounce
        let timeout;
        if(searchInput) {
            searchInput.addEventListener('input', () => {
                initialSearch = ''; 
                initialMinPrice = '';
                initialMaxPrice = '';
                clearTimeout(timeout);
                timeout = setTimeout(fetchProducts, 500);
            });
        }
        
        // Dropdown Close Logic
        document.addEventListener('click', (e) => {
            const dropdown = document.getElementById('categoryDropdown');
            const btn = document.getElementById('categoryFilterBtn');
            if (dropdown && btn && !dropdown.contains(e.target) && !btn.contains(e.target)) {
                dropdown.style.display = 'none';
            }
        });

        // Notifications & Alerts Init
        if (document.getElementById('notificationList')) {
            fetchNotifications();
            setInterval(fetchNotifications, 60000);
        }
        if (document.getElementById('alarmBadge')) {
            fetchMyAlerts(); 
        }
    });

    // --- Core Functions ---

    function checkRestriction(action) {
        if (IS_RESTRICTED) {
            const msg = `Your account is inactive. You cannot ${action}.`;
            console.log('Action blocked:', action);
            
            showErrorModal(msg);
            
            if (typeof toast === 'function') {
                toast(msg, 'error');
            } 
            
            return true;
        }
        return false;
    }

    function toggleCategoryDropdown() {
        const d = document.getElementById('categoryDropdown');
        d.style.display = (d.style.display === 'none' || d.style.display === '') ? 'block' : 'none';
    }

    function selectCategory(catKey, catName) {
        selectedCategory = catKey;
        initialMinPrice = '';
        initialMaxPrice = '';
        document.getElementById('categoryBtnText').innerText = catName;
        document.getElementById('categoryDropdown').style.display = 'none';
        fetchProducts();
    }

    async function fetchProducts() {
        const container = document.getElementById('productsContainer');
        const sort = document.getElementById('sortSelect') ? document.getElementById('sortSelect').value : '';
        const currentSearchInput = document.getElementById('searchInput') ? document.getElementById('searchInput').value : '';
        const search = currentSearchInput || initialSearch;
        
        let url = `${PRODUCTS_ROUTE}?sort=${sort}`;
        if (selectedCategory) url += `&category=${selectedCategory}`;
        if (search) url += `&search=${search}`;
        if (initialMinPrice) url += `&min_price=${initialMinPrice}`;
        if (initialMaxPrice) url += `&max_price=${initialMaxPrice}`;

        try {
            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            const data = await response.json();
            renderProducts(data.products);
        } catch (error) {
            console.error('Error fetching products:', error);
            container.innerHTML = '<p style="text-align:center; grid-column:1/-1;">Error loading products.</p>';
        }
    }

    function renderProducts(products) {
        const container = document.getElementById('productsContainer');
        container.innerHTML = '';

        if (!products || products.length === 0) {
            container.innerHTML = `
             <div style="grid-column:1/-1; text-align:center; padding:40px; color:#7f8c8d;">
               <div style="font-size:40px; margin-bottom:10px;">🔍</div>
               <p>No products found.</p>
             </div>`;
            return;
        }

        products.forEach(product => {
            const isOwner = product.prices && product.prices.some(p => p.user_id === USER_ID);
            const price = product.price_amount;
            const market = product.market_name;
            const location = product.location;
            const isFav = product.is_favorited;
            
            const card = document.createElement('div');
            card.className = 'product-card-spa';
            card.style.cursor = 'pointer';
            card.onclick = () => window.location.href = `${PRODUCTS_ROUTE}/${product.commodity_id}`;
            
            let imageHtml = '';
            if (product.image) {
                const imgSource = product.image.startsWith('http') ? product.image : `${ASSET_URL}/${product.image}`;
                imageHtml = `<img src="${imgSource}" alt="${product.commodity_name}" style="width:100%; height:100%; object-fit:cover;">`;
            } else {
                 imageHtml = `<div class="unified-product-image-placeholder">
                   <svg class="icon" viewBox="0 0 24 24" style="width:48px; height:48px; color:#bdc3c7;"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                </div>`;
            }

            card.innerHTML = `
              <div class="unified-product-image-container">
                ${imageHtml}
                <button class="favorite-btn ${isFav ? 'active' : ''}" onclick="event.stopPropagation(); toggleFavorite(${product.commodity_id}, this)" style="position:absolute; top:10px; right:10px; background:white; border:none; border-radius:50%; width:30px; height:30px; display:flex; align-items:center; justify-content:center; cursor:pointer; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
                    <svg class="icon" viewBox="0 0 24 24" style="width:18px; height:18px; fill:${isFav ? '#e74c3c' : 'none'}; stroke:${isFav ? 'none' : 'currentColor'}; color:#e74c3c;"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                </button>
              </div>
              <div class="product-info-spa">
                <div class="product-name-spa">${product.commodity_name}</div>
                 <div class="product-meta-spa">
                   <svg class="icon" viewBox="0 0 24 24" style="width:14px; height:14px;"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                   <span>${market} (${location})</span>
                 </div>
                 <div class="product-meta-spa">
                  <span class="product-category-spa">(${product.category_name})</span>
                </div>
                <div class="product-price-spa">${price} EGP</div>
              </div>
              ${isOwner ? `
              <div class="product-actions-spa" style="display:flex; gap:10px; padding:10px; border-top:1px solid #eee;">
                 <button class="action-btn-spa edit" onclick='event.stopPropagation(); prepareEditProduct(${JSON.stringify(product)})' style="flex:1; background:white; border:1px solid #3498db; color:#3498db; padding:8px 0; border-radius:6px; display:flex; align-items:center; justify-content:center; gap:5px; cursor:pointer;">
                     Edit
                 </button>
                 <button class="action-btn-spa delete" onclick="event.stopPropagation(); deleteProduct(${product.commodity_id})" style="flex:1; background:white; border:1px solid #e74c3c; color:#e74c3c; padding:8px 0; border-radius:6px; display:flex; align-items:center; justify-content:center; gap:5px; cursor:pointer;">
                    Delete
                 </button>
              </div>
              ` : ''}
            `;
            container.appendChild(card);
        });
    }

    async function toggleFavorite(commodityId, btn) {
        try {
            const response = await fetch(FAVORITES_TOGGLE_ROUTE, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ commodity_id: commodityId })
            });
            const data = await response.json();
            
            if (data.success) {
                const icon = btn.querySelector('svg');
                if (data.is_favorite) {
                    icon.style.fill = '#e74c3c';
                    icon.style.stroke = 'none';
                    btn.classList.add('active');
                } else {
                    icon.style.fill = 'none';
                    icon.style.stroke = 'currentColor';
                    btn.classList.remove('active');
                }
            }
        } catch (error) {
            console.error('Error toggling favorite:', error);
        }
    }

    function openAddProductModal() {
        if (checkRestriction('add new products')) return;
        document.getElementById('addProductForm').reset();
        document.getElementById('editProductId').value = '';
        document.getElementById('addProductModalTitle').innerText = "Add New Product";
        clearImagePreview();
        document.getElementById('addProductOverlay').classList.add('show');
    }

    function previewImage(input) {
        const wrapper = document.getElementById('imagePreviewWrapper');
        const preview = document.getElementById('imagePreview');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                wrapper.classList.add('show');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function clearImagePreview() {
        const wrapper = document.getElementById('imagePreviewWrapper');
        const preview = document.getElementById('imagePreview');
        const input = document.getElementById('productImage');
        
        input.value = "";
        preview.src = "";
        wrapper.classList.remove('show');
    }

    function prepareEditProduct(product) {
        if (checkRestriction('edit products')) return;
        document.getElementById('editProductId').value = product.commodity_id;
        document.getElementById('productName').value = product.commodity_name;
        document.getElementById('productLocation').value = product.location;
        document.getElementById('productPrice').value = (product.price_amount === 'N/A') ? '' : product.price_amount;
        document.getElementById('productCategory').value = product.category_id; 
        document.getElementById('addProductModalTitle').innerText = "Edit Product";
        
        // Show existing image in preview if available
        const wrapper = document.getElementById('imagePreviewWrapper');
        const preview = document.getElementById('imagePreview');
        if (product.image) {
            preview.src = product.image.startsWith('http') ? product.image : `${ASSET_URL}/${product.image}`;
            wrapper.classList.add('show');
        } else {
            clearImagePreview();
        }
        
        document.getElementById('addProductOverlay').classList.add('show');
    }

    function closeAddProductModal() {
        document.getElementById('addProductOverlay').classList.remove('show');
    }

    function openAddCategoryModal() {
        if (checkRestriction('add new categories')) return;
        document.getElementById('addCategoryOverlay').classList.add('show');
    }

    function closeAddCategoryModal() {
        document.getElementById('addCategoryOverlay').classList.remove('show');
    }

    async function handleProductSubmit(e) {
        e.preventDefault();
        const id = document.getElementById('editProductId').value;
        const isEdit = !!id;
        const url = isEdit ? `/products/${id}` : PRODUCTS_ROUTE;
        const method = isEdit ? 'PUT' : 'POST';

        const formData = new FormData();
        formData.append('productName', document.getElementById('productName').value);
        formData.append('location', document.getElementById('productLocation').value);
        formData.append('productPrice', document.getElementById('productPrice').value);
        formData.append('category', document.getElementById('productCategory').value);
        
        const imageFile = document.getElementById('productImage').files[0];
        if (imageFile) {
            formData.append('image', imageFile);
        }
        if (isEdit) {
            formData.append('_method', 'PUT');
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: formData
            });

            const result = await response.json();

            if (result.success || response.ok) {
                closeAddProductModal();
                fetchProducts();
            } else {
                showErrorModal(result.message || 'Unknown error');
            }
        } catch (error) {
            console.error('Error saving:', error);
            showErrorModal('Failed to save product. Please try again.');
        }
    }
    
    function showErrorModal(message) {
        const modal = document.getElementById('errorModal');
        if (modal) {
            document.getElementById('errorMessageText').innerText = message;
            modal.style.display = 'flex';
            modal.style.zIndex = '99999';
        }
    }

    async function deleteProduct(id) {
        if (checkRestriction('delete products')) return;
        if (!confirm('Delete this product?')) return;
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        try {
            const response = await fetch(`/products/${id}`, {
                method: 'DELETE',
                headers: {
                     'Accept': 'application/json',
                     'X-Requested-With': 'XMLHttpRequest',
                     'X-CSRF-TOKEN': csrfToken
                }
            });
            
            if (response.ok) {
                 fetchProducts();
            } else {
                try {
                    const data = await response.json();
                     showErrorModal(data.message || 'Failed to delete.');
                } catch(e) {
                     showErrorModal('Failed to delete.');
                }
            }
        } catch (error) {
            console.error('Error deleting:', error);
        }
    }

    // --- ALERT / NOTIFICATION Helpers (stubs) ---
    function openAlarmModal() { document.getElementById('alarmModalOverlay').classList.add('show'); fetchMyAlerts(); }
    function closeAlarmModal() { document.getElementById('alarmModalOverlay').classList.remove('show'); }
    
    function fetchMyAlerts() {
        if(!document.getElementById('alarmProductsList')) return;
        document.getElementById('alarmProductsList').innerHTML = '<div style="text-align:center;">Loading...</div>';
        fetch(ALERTS_ROUTE)
            .then(res => res.json())
            .then(data => { renderAlarmList(data); updateAlarmBadge(data.length); })
            .catch(e => console.error(e));
    }
    
    function renderAlarmList(data) { /* Simplified for brevity, assume similar logic */ 
        const list = document.getElementById('alarmProductsList');
        if(!list) return;
        list.innerHTML = data.map(i => `<div>${i.commodity_name} - ${i.current_price}</div>`).join('');
    }
    
    function updateAlarmBadge(c) {
        const b = document.getElementById('alarmBadge');
        if(b) { b.innerText = c; b.style.display = c > 0 ? 'flex' : 'none'; }
    }
    
    function fetchNotifications() { 
        // Stub for notification fetching
    }
    function toggleNotifications() {
        const d = document.getElementById('notificationDropdown');
        if(d) d.style.display = d.style.display === 'block' ? 'none' : 'block';
    }
  </script>
  <!-- Global Profile Modal -->
  @include('partials.profile-modal')

  <!-- Error Modal -->
  <div id="errorModal" class="modal-overlay" style="display:none; align-items:center; justify-content:center; z-index:20000; background:rgba(0,0,0,0.5); position:fixed; top:0; left:0; width:100%; height:100%;">
    <div style="background:white; padding:30px; border-radius:15px; width:400px; text-align:center; box-shadow:0 10px 25px rgba(0,0,0,0.2);">
        <div style="width:60px; height:60px; background:#fdedec; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 15px;">
            <svg class="icon" viewBox="0 0 24 24" style="width:30px; height:30px; color:#e74c3c;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
        </div>
        <h3 style="color:#2c3e50; margin-bottom:10px;">Access Restricted</h3>
        <p id="errorMessageText" style="color:#7f8c8d; margin-bottom:20px;">Your account is inactive. You cannot perform this action.</p>
        <button onclick="document.getElementById('errorModal').style.display='none'" style="padding:10px 25px; background:#e74c3c; color:white; border:none; border-radius:8px; cursor:pointer; font-weight:600;">Okay, I understand</button>
    </div>
  </div>

</body>
</html>
