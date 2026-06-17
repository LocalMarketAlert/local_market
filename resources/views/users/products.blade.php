<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Market Pro - Products</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <style>
    /* Premium Modal Styles (No-JS) */
    #addProductToggle { display: none; }
    #addProductToggle:checked + .modal-overlay { 
        display: flex; 
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    .modal-overlay {
        display: none;
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 1000;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(5px);
    }

    .premium-modal {
        width: 800px !important;
        max-width: 95% !important;
        border-radius: 20px;
        border: none;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        background: #fff;
        overflow: visible;
        transition: background 0.3s ease, color 0.3s ease;
        padding-top: 0;
    }

    body.dark-mode .premium-modal {
        background: #1a202c;
        color: #f7fafc;
    }

    .form-grid-premium {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 25px;
    }

    @media (max-width: 600px) {
        .form-grid-premium {
            grid-template-columns: 1fr;
        }
    }

    .premium-input {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 18px;
        transition: all 0.2s ease;
        background: #fff;
        color: #2d3748;
        color-scheme: light;
        appearance: none;
    }

    .premium-input::-webkit-calendar-picker-indicator {
        opacity: 0.5;
        cursor: pointer;
        transition: 0.2s;
    }
    
    .premium-input::-webkit-calendar-picker-indicator:hover {
        opacity: 1;
    }

    body.dark-mode .premium-input {
        background: #2d3748;
        border-color: #4a5568;
        color: #f7fafc;
        color-scheme: dark;
    }

    body.dark-mode .premium-input::-webkit-calendar-picker-indicator {
        filter: invert(1);
    }

    select.premium-input,
    input.premium-input[readonly] {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%234a5568' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 16px center;
        padding-right: 40px;
        background-color: #fff !important;
    }

    body.dark-mode select.premium-input,
    body.dark-mode input.premium-input[readonly] {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23a0aec0' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 16px center;
        background-color: #2d3748 !important;
    }

    .premium-input:focus {
        border-color: #e74c3c;
        outline: none;
        box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.1);
    }

    /* Custom Datalist Styles */
    .custom-datalist {
        position: absolute;
        top: 100%;
        left: 0;
        width: 100%;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        max-height: 200px;
        overflow-y: auto;
        z-index: 1000;
        list-style: none;
        padding: 5px 0;
        margin-top: 5px;
        display: none;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.2s, visibility 0.2s;
    }

    body.dark-mode .custom-datalist {
        background: #2d3748;
        border-color: #4a5568;
        box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    }

    .custom-datalist-input:focus ~ .custom-datalist,
    .custom-datalist:active {
        display: block;
        opacity: 1;
        visibility: visible;
    }

    .custom-datalist li {
        padding: 10px 16px;
        cursor: pointer;
        font-size: 18px;
        color: #2d3748;
        transition: background 0.2s;
    }

    body.dark-mode .custom-datalist li {
        color: #f7fafc;
    }

    .custom-datalist li:hover {
        background: #f8fafc;
        color: #e74c3c;
    }

    body.dark-mode .custom-datalist li:hover {
        background: #4a5568;
        color: #ff6b6b;
    }


    .form-label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        font-size: 18px;
        color: #4a5568;
    }

    body.dark-mode .form-label {
        color: #a0aec0;
    }

    /* File Upload */
    .file-upload-wrapper {
        position: relative;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .file-input {
        position: absolute;
        width: 0.1px;
        height: 0.1px;
        opacity: 0;
        overflow: hidden;
        z-index: -1;
    }

    .file-label {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 12px 16px;
        background: #f8fafc;
        border: 2px dashed #cbd5e0;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.2s ease;
        color: #718096;
        width: 100%;
    }

    body.dark-mode .file-label {
        background: #2d3748;
        border-color: #4a5568;
    }

    .file-label:hover {
        border-color: #e74c3c;
        background: #fff;
    }

    .upload-icon {
        width: 20px;
        height: 20px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
    }

    /* Actions */
    .premium-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 30px;
    }

    .modal-btn {
        padding: 12px 24px;
        border-radius: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 15px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .cancel-btn {
        background: #edf2f7;
        color: #4a5568;
        border: none;
    }

    body.dark-mode .cancel-btn {
        background: #2d3748;
        color: #a0aec0;
    }

    .submit-btn {
        background: #e74c3c;
        color: #fff;
        border: none;
        box-shadow: 0 4px 6px -1px rgba(231, 76, 60, 0.2);
    }

    .submit-btn:hover {
        background: #c0392b;
        transform: translateY(-1px);
    }

    /* Responsive Grid */
    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
        padding: 20px 0;
    }

    .product-card-spa {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: 1px solid #f1f5f9;
        display: flex;
        flex-direction: column;
    }

    body.dark-mode .product-card-spa {
        background: #1e293b;
        border-color: #334155;
    }

    .product-card-spa:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
    }

    .unified-product-image-container {
        position: relative;
        height: 200px;
        background: #f8fafc;
    }

    .product-info-spa {
        padding: 20px;
        flex-grow: 1;
    }

    .product-name-spa {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 8px;
    }

    body.dark-mode .product-name-spa {
        color: #f1f5f9;
    }

    .product-meta-spa {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #64748b;
        font-size: 13px;
        margin-bottom: 4px;
    }

    .product-price-spa {
        font-size: 20px;
        font-weight: 800;
        color: #e74c3c;
        margin-top: 12px;
    }

    /* Header Filter & Sort */
    .sort-select {
        height: 48px;
        box-sizing: border-box;
        border: 2px solid #e2e8f0;
        border-radius: 999px;
        padding: 0 16px;
        background: #fff;
        font-weight: 600;
        color: #2d3748;
        transition: all 0.2s;
        cursor: pointer;
        display: flex;
        font-family: inherit;
        font-size: 15px;
        align-items: center;
        gap: 8px;
    }

    body.dark-mode .sort-select {
        background: #2d3748;
        border-color: #4a5568;
        color: #f7fafc;
    }

    .small-category-btn {
        background: #e74c3c;
        color: white;
        border: none;
        padding: 12px 25px;
        height: 48px;
        box-sizing: border-box;
        border-radius: 30px;
        font-weight: 700;
        font-size: 15px;
        font-family: inherit;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .small-category-btn:hover {
        background: #c0392b;
    }

    .category-dropdown-list {
        display: none;
        position: absolute;
        top: 110%;
        right: 0;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        width: 200px;
        z-index: 100;
        overflow: hidden;
    }

    body.dark-mode .category-dropdown-list {
        background: #2d3748;
        border-color: #4a5568;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }

    /* Common Header Reset */
    .header-action-btn {
        padding: 12px 25px;
        height: 48px;
        box-sizing: border-box;
        border-radius: 30px;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
        border: none;
        font-size: 15px;
        font-family: inherit;
    }

    .add-category-btn-header {
        background: #3498db;
        color: white !important;
    }

    body.dark-mode label.add-category-btn-header,
    body.dark-mode label.header-action-btn.add-category-btn-header {
        color: white !important;
    }

    body.dark-mode .add-category-btn-header {
        background: #3fa9f5; /* Lighter/Vibrant blue for dark mode */
        box-shadow: 0 4px 15px rgba(63, 169, 245, 0.2);
    }

    .add-product-btn-header {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        color: white !important;
    }

    body.dark-mode label.add-product-btn-header,
    body.dark-mode label.header-action-btn.add-product-btn-header {
        color: white !important;
    }

    body.dark-mode .add-product-btn-header {
        background: linear-gradient(135deg, #ff5e57, #e74c3c); /* Brighter red gradient */
        box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
    }

    .header-action-btn:hover {
        transform: translateY(-1px);
        filter: brightness(1.1);
    }

    .category-option {
        display: block;
        padding: 12px 16px;
        text-decoration: none;
        color: #2d3748;
        font-size: 14px;
        transition: all 0.2s;
    }

    body.dark-mode .category-option {
        color: #f7fafc;
    }

    .category-option:hover {
        background: #f8fafc;
        color: #e74c3c;
    }

    body.dark-mode .category-option:hover {
        background: #4a5568 !important;
        color: #ff6b6b;
    }

    body.dark-mode .category-option[style*="background:#f8fafc"] {
        background: #374151 !important;
    }

    /* Product Action Buttons */
    .product-actions-spa {
        display: flex;
        gap: 10px;
        padding: 15px;
        border-top: 1px solid #f1f5f9;
        margin-top: auto;
    }

    body.dark-mode .product-actions-spa {
        border-color: #334155;
    }

    .action-btn-spa {
        flex: 1;
        padding: 12px 0;
        border-radius: 30px;
        text-align: center;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s;
        display: block;
        width: 100%;
    }

    .action-btn-spa.edit {
        background: #fff;
        border: 2px solid #3498db;
        color: #3498db;
    }

    body.dark-mode .action-btn-spa.edit {
        background: transparent;
        color: #5dade2;
        border-color: #5dade2;
    }

    .action-btn-spa.edit:hover {
        background: #3498db;
        color: #fff;
    }

    .action-btn-spa.delete {
        background: #fff;
        border: 2px solid #e74c3c;
        color: #e74c3c;
        cursor: pointer;
    }

    body.dark-mode .action-btn-spa.delete {
        background: transparent;
        color: #f1948a;
        border-color: #f1948a;
    }

    .action-btn-spa.delete:hover {
        background: #e74c3c;
        color: #fff;
    }
  </style>
</head>
<body>

  <!-- Progress Bar -->
  <div class="progress-bar" id="progressBar"></div>

  <div id="productsPage" class="page-container active" onclick="document.querySelectorAll('.category-dropdown-list').forEach(el => el.style.display='none')">
    <!-- Inline logout form -->
    <form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display: none;">
      @csrf
    </form>

    <div class="top-bar"></div>

    <div class="layout">
      @include('partials.sidebar')

      <main class="main">
        <div class="top-row">
          <div class="search-area">
            <form action="{{ route('products') }}" method="GET" class="search-box">
              <input type="hidden" name="sort" value="{{ request('sort') }}">
              <input type="hidden" name="market" value="{{ request('market') }}">
              <button type="submit" class="icon-box" style="border:none; background:none; cursor:pointer;">
                 <svg class="icon" viewBox="0 0 24 24" style="width:16px; height:16px; color:#95a5a6;"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
              </button>
              <input type="text" name="search" class="search-input" placeholder="Search Best Prices" value="{{ request('search') }}" />
            </form>
            
          </div>

          @if(Auth::user()->type !== 'vendor')
          <div class="notification-area" onclick="toggleNotifications(event)">
            <div class="notification-bell">
               <svg class="icon" viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
               <div class="notification-badge" id="notificationBadge" style="display:none;">0</div>
            </div>
            <div class="notification-dropdown" id="notificationDropdown" onclick="event.stopPropagation()">
               <div class="notification-header">
                  <span>Notifications 🔔</span>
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
               @if(Auth::user()->type === 'vendor')
               <div class="user-link" id="myProfileBtn" onclick="openProfileModal()">
                 <div class="icon-box" style="width:20px; height:20px; border:none; margin-right:5px;">
                   <svg class="icon" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                </div>
                <span>My Profile</span>
              </div>
              @endif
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

          <div style="display:flex; align-items:center; gap:10px;">
            <div style="position:relative; display:inline-block;">
                @php
                    $sortOptions = [
                        'relevance' => 'Sort: Relevance',
                        'price_asc' => 'Lowest price',
                        'price_desc' => 'Highest price',
                        'newest' => 'Newest'
                    ];
                    $currentSort = request('sort', 'relevance');
                    $currentLabel = $sortOptions[$currentSort] ?? 'Sort: Relevance';
                @endphp
                <button type="button" class="sort-select" onclick="const list = this.nextElementSibling; document.querySelectorAll('.category-dropdown-list').forEach(el => { if(el !== list) el.style.display = 'none'; }); list.style.display = list.style.display === 'block' ? 'none' : 'block'; event.stopPropagation();">
                  <span>{{ $currentLabel }}</span>
                  <span style="font-size:10px;">▼</span>
                </button>
                <div class="category-dropdown-list" style="width:160px;">
                    @foreach($sortOptions as $value => $label)
                        <a href="{{ route('products', array_merge(request()->except('sort'), $value === 'relevance' ? [] : ['sort' => $value])) }}" class="category-option" style="{{ $currentSort === $value ? 'font-weight:bold; background:#f8fafc;' : '' }}">{{ $label }}</a>
                    @endforeach
                </div>
            </div>

            <div style="position:relative; display:inline-block;">
                <button class="small-category-btn" onclick="const list = this.nextElementSibling; document.querySelectorAll('.category-dropdown-list').forEach(el => { if(el !== list) el.style.display = 'none'; }); list.style.display = list.style.display === 'block' ? 'none' : 'block'; event.stopPropagation();">
                  <span>{{ $markets->where('market_id', request('market'))->first()->market_name ?? 'All markets' }}</span>
                  <span style="font-size:10px;">▼</span>
                </button>
                <div class="category-dropdown-list">
                    <a href="{{ route('products', array_merge(request()->except('market'), ['market' => ''])) }}" class="category-option">All markets</a>
                    @foreach($markets as $market)
                        <a href="{{ route('products', array_merge(request()->except('category'), ['market' => $market->market_id])) }}" class="category-option">{{ $market->market_name }}</a>
                    @endforeach
                </div>
            </div>

            @if(Auth::user()->type === 'vendor')
            <div style="display:flex; gap:10px;">
                <label for="addCategoryToggle" class="header-action-btn add-category-btn-header">
                  <span>+</span> Add Category
                </label>
                <label for="addProductToggle" class="header-action-btn add-product-btn-header">
                    <span>+</span> Add Product
                </label>
            </div>
            @endif
          </div>
        </div>

        <div class="products-grid" id="productsContainer">
        @forelse($products as $product)
          @foreach($product->prices as $price)
            <div class="product-card-spa" style="position:relative;">
              <div class="unified-product-image-container">
                @if($price->status === 'pending')
                    <div style="position:absolute; top:15px; left:15px; background:linear-gradient(135deg, #f39c12, #e67e22); color:white; padding:8px 18px; border-radius:30px; font-size:14px; font-weight:800; box-shadow:0 8px 25px rgba(243, 156, 18, 0.5); z-index:10; display:flex; align-items:center; gap:10px; border:1px solid rgba(255,255,255,0.3); backdrop-filter:blur(5px);">
                        <div style="position:relative; display:flex; align-items:center; justify-content:center; width:12px; height:12px;">
                            <div style="position:absolute; width:100%; height:100%; background:white; border-radius:50%; animation:pulse-dot 1.5s infinite cubic-bezier(0.45, 0, 0.55, 1);"></div>
                            <div style="position:relative; width:8px; height:8px; background:white; border-radius:50%; box-shadow:0 0 5px rgba(255,255,255,0.8);"></div>
                        </div>
                        <span style="letter-spacing:1px; text-transform:uppercase; text-shadow:0 2px 4px rgba(0,0,0,0.3);">Under Review</span>
                    </div>
                @elseif($price->status === 'rejected')
                    <div style="position:absolute; top:15px; left:15px; background:rgba(231, 76, 60, 0.9); color:white; padding:6px 14px; border-radius:8px; font-size:12px; font-weight:800; z-index:10; display:flex; align-items:center; gap:8px; box-shadow:0 8px 20px rgba(231, 76, 60, 0.3); backdrop-filter:blur(5px); border:1px solid rgba(255,255,255,0.2); text-transform:uppercase; letter-spacing:0.5px;">
                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
                        <span>Price Rejected</span>
                    </div>
                @endif
                @if($product->image)
                    @php $imgSrc = Str::startsWith($product->image, 'http') ? $product->image : asset('storage/' . $product->image); @endphp
                    <img src="{{ $imgSrc }}" alt="{{ $product->commodity_name }}" style="width:100%; height:100%; object-fit:cover;">
                @else
                    <div class="unified-product-image-placeholder">
                       <svg class="icon" viewBox="0 0 24 24" style="width:48px; height:48px; color:#bdc3c7;"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                    </div>
                @endif
                @if(Auth::user()->type !== 'vendor')
                <button type="button" class="favorite-btn {{ $product->is_favorited ? 'active' : '' }}" onclick="event.preventDefault(); event.stopPropagation(); toggleFavorite({{ $product->commodity_id }}, this)" style="position:absolute; top:10px; right:10px; background:white; border:none; border-radius:50%; width:30px; height:30px; display:flex; align-items:center; justify-content:center; cursor:pointer; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
                    <svg class="icon" viewBox="0 0 24 24" style="width:18px; height:18px; fill:{{ $product->is_favorited ? '#e74c3c' : 'none' }}; stroke:{{ $product->is_favorited ? 'none' : 'currentColor' }}; color:#e74c3c;"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                </button>
                @endif
              </div>
              <a href="{{ route('products.show', ['id' => $product->commodity_id, 'price_id' => $price->price_id]) }}" class="product-info-spa" style="text-decoration:none; display:block;">
                <div class="product-name-spa">{{ $product->commodity_name }}</div>
                 <div class="product-meta-spa">
                   <svg class="icon" viewBox="0 0 24 24" style="width:14px; height:14px;"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                   <span>{{ $price->market->market_name }} ({{ $price->market->location }})</span>
                 </div>
                 <div class="product-meta-spa">
                  <span class="product-category-spa">({{ $product->category_name }})</span>
                </div>
                <div class="product-price-spa">{{ $price->price }} EGP</div>
              </a>
                @if(Auth::user()->type !== 'user')
                    <div class="product-actions-spa">
                            <a href="{{ route('products', ['edit_id' => $product->commodity_id, 'price_id' => $price->price_id] + request()->all()) }}" class="action-btn-spa edit">Edit</a>                 <form action="{{ route('products.destroy', $product->commodity_id) }}" method="POST" style="flex:1;" onsubmit="return confirm('Delete this product?')">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="price_id" value="{{ $price->price_id }}">
                            <button type="submit" class="action-btn-spa delete">Delete</button>
                        </form>
                    </div>
                @endif
            
            </div>
          @endforeach
          @empty
             <div style="grid-column:1/-1; text-align:center; padding:40px; color:#7f8c8d;">
               <div style="font-size:40px; margin-bottom:10px;">🔍</div>
               <p>No products found.</p>
             </div>
          @endforelse
        </div>
        <div style="margin-top:20px;">
            {{ $products->links() }}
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
    <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor">
      <path d="M16 11c1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3 1.34 3 3 3z"/>
      <path d="M8 11c1.66 0 3-1.34 3-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3z"/>
      <path d="M8 13c-2.67 0-8 1.34-8 4v2h14v-2c0-2.66-5.33-4-8-4z"/>
      <path d="M16 13c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2c0-2.66-5.33-4-7-4z"/>
    </svg>
  </div>

  <input type="checkbox" id="addProductToggle" {{ (request('edit_id') || request('add_product') || $errors->any()) ? 'checked' : '' }}>
  <div id="addProductOverlay" class="modal-overlay">
    <div class="modal premium-modal">
      <div class="modal-header">
        <div class="modal-title">{{ request('edit_id') ? 'Edit Product' : 'Add Product' }}</div>
        <label class="modal-close" style="cursor:pointer;" title="Close" onclick="closeAddProductModal(event)">
            <svg class="icon" viewBox="0 0 24 24" style="width:18px; height:18px;" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round">
              <line x1="18" y1="6" x2="6" y2="18"></line>
              <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </label>
      </div>
      <div class="modal-body">
        @php
            $editProduct = request('edit_id') ? \App\Models\Commodity::with(['prices.market'])->find(request('edit_id')) : null;
            $editPrice = request('price_id')? $editProduct->prices()->where('price_id', request('price_id'))->first() :null;
            $actionUrl = $editProduct ? route('products.update', $editProduct->commodity_id) : route('products.store');
        @endphp
        <form id="addProductForm" action="{{ $actionUrl }}" method="POST" enctype="multipart/form-data">
          @csrf
          @if($editProduct) @method('PUT') @endif
          <input type="hidden" name="redirect_to" value="{{ route('products', request()->except(['add_product', 'edit_id', 'price_id'])) }}">

          @if ($errors->any())
              <div style="background:#fdedec; color:#c0392b; padding:10px; border-radius:8px; margin-bottom:15px; font-size:14px;">
                  <ul style="margin:0; padding-left:20px;">
                      @foreach ($errors->all() as $error)
                          <li>{{ $error }}</li>
                      @endforeach
                  </ul>
              </div>
          @endif

          <div class="form-grid-premium">
            <div class="form-group" style="position:relative;">
              <input type="hidden" name="price_id" value="{{ $editPrice?->price_id ?? '' }}">
              <label class="form-label">Product Name</label>
              <input type="text" name="productName" id="productNameInput" class="input premium-input custom-datalist-input" required placeholder="Search or type product..." value="{{ old('productName', $editProduct?->commodity_name ?? '') }}" autocomplete="off">
              <ul class="custom-datalist" id="productNamesListCustom">
                  @foreach($allProductNames as $name)
                      <li onmousedown="document.getElementById('productNameInput').value='{{ $name }}'">{{ $name }}</li>
                  @endforeach
              </ul>
            </div>

            <div class="form-group" style="position:relative;">
              <label class="form-label">Market Name</label>
              <input type="text" name="marketName" id="marketNameInput" class="input premium-input custom-datalist-input" required placeholder="Search or type market..." value="{{ old('marketName', $editPrice?->market->market_name ?? '') }}" autocomplete="off">
              <ul class="custom-datalist" id="marketNamesListCustom">
                  @foreach($allMarketNames as $name)
                      <li onmousedown="document.getElementById('marketNameInput').value='{{ $name }}'">{{ $name }}</li>
                  @endforeach
              </ul>
            </div>

            <div class="form-group">
              <label class="form-label">Location</label>
              <input type="text" name="location" class="input premium-input" required placeholder="e.g. Cairo, Nasr City" value="{{ old('location', $editPrice?->market->location ?? '') }}">
            </div>

            <div class="form-group" style="position:relative;">
                <label class="form-label">Category</label>
                <input type="text" id="categoryNameDisplay" class="input premium-input custom-datalist-input" readonly placeholder="Select Category" value="{{ $categories->where('category_id', old('category', $editProduct?->category_id ?? ''))->first()?->category_name ?? '' }}" style="cursor:pointer;" required>
                <input type="hidden" name="category" id="categoryIdInput" value="{{ old('category', $editProduct?->category_id ?? '') }}">
                <ul class="custom-datalist" id="categoriesListCustom">
                    @foreach($categories as $category)
                        <li onmousedown="document.getElementById('categoryNameDisplay').value='{{ $category->category_name }}'; document.getElementById('categoryIdInput').value='{{ $category->category_id }}';">{{ $category->category_name }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="form-group">
                <label class="form-label">Price (EGP)</label>
                <input type="number" name="productPrice" class="input premium-input" required min="0" step="0.01" placeholder="0.00" value="{{ old('productPrice', $editPrice?->price ?? '') }}">
            </div>

            <div class="form-group">
               <label class="form-label">Product Image</label>
               <div class="file-upload-wrapper">
                 <label for="productImageInput" class="file-label">
                   <svg viewBox="0 0 24 24" class="upload-icon"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                   <span>Select Image</span>
                 </label>
                 <input type="file" name="image" id="productImageInput" class="file-input" accept="image/*" onchange="this.previousElementSibling.querySelector('span').innerText = this.files[0] ? this.files[0].name : 'Select Image';">
               </div>
            </div>
          </div>

          <div class="modal-actions premium-actions">
            <a href="{{ route('products', request()->except(['add_product', 'edit_id', 'price_id'])) }}" class="modal-btn cancel-btn" onclick="closeAddProductModal(event)">Cancel</a>
            <button type="submit" class="modal-btn submit-btn">Save Product</button>
          </div>
        </form>
      </div>
    </div>
  </div>



  <input type="checkbox" id="addCategoryToggle">
  <div id="addCategoryOverlay" class="modal-overlay">
    <div class="modal">
      <div class="modal-header">
        <div class="modal-title">Add New Category</div>
        <label for="addCategoryToggle" class="modal-close" style="cursor:pointer;" title="Close">
            <svg class="icon" viewBox="0 0 24 24" style="width:18px; height:18px;" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round">
              <line x1="18" y1="6" x2="6" y2="18"></line>
              <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </label>
      </div>
      <div class="modal-body">
        <form action="{{ route('categories.store') }}" method="POST">
          @csrf
          <div class="form-group" style="margin-bottom:15px;">
            <label class="form-label" style="display:block; margin-bottom:5px; color:#2c3e50; font-size:18px; font-weight:600;">Category Name</label>
            <input type="text" name="category_name" class="input" required placeholder="e.g. Dairy, Snacks..." style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px; font-size:18px;">
          </div>
          <div class="modal-actions" style="display:flex; justify-content:flex-end; gap:10px;">
            <label for="addCategoryToggle" class="modal-btn" style="padding:10px 20px; border:1px solid #ddd; background:white; border-radius:8px; cursor:pointer;">Cancel</label>
            <button type="submit" class="modal-btn primary" style="padding:10px 20px; background:#3498db; color:white; border:none; border-radius:8px; cursor:pointer; font-weight:600;">Save Category</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <style>
    #addProductToggle, #addCategoryToggle { display: none; }
    #addProductToggle:checked + .modal-overlay,
    #addCategoryToggle:checked + .modal-overlay {
        display: flex;
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }
  </style>

  <div id="alarmOverlay" class="modal-overlay">
    <div class="modal modal-large">
      <div class="modal-header">
        <div class="modal-title">Price Alerts</div>
        <label for="alarmToggle" class="modal-close" style="cursor:pointer;" title="Close">
            <svg class="icon" viewBox="0 0 24 24" style="width:18px; height:18px;" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round">
              <line x1="18" y1="6" x2="6" y2="18"></line>
              <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </label>
      </div>
      <div class="modal-body">
        <p style="color:#7f8c8d; margin-bottom:15px;">
          Manage your price alerts here.
        </p>
      </div>
    </div>
  </div>

  <input type="checkbox" id="alarmToggle" style="display:none;">
  <style>
    #alarmToggle:checked + .modal-overlay { display: flex; pointer-events: auto; }
  </style>

  @include('partials.profile-modal')

  <!-- Error Modal -->
  @if(session('error'))
  <div id="errorModal" class="modal-overlay" style="display:flex; align-items:center; justify-content:center; z-index:20000; background:rgba(0,0,0,0.5); position:fixed; top:0; left:0; width:100%; height:100%;">
    <div style="background:white; padding:30px; border-radius:15px; width:400px; text-align:center; box-shadow:0 10px 25px rgba(0,0,0,0.2);">
        <div style="width:60px; height:60px; background:#fdedec; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 15px;">
            <svg class="icon" viewBox="0 0 24 24" style="width:30px; height:30px; color:#e74c3c;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
        </div>
        <h3 style="color:#2c3e50; margin-bottom:10px;">Error</h3>
        <p style="color:#7f8c8d; margin-bottom:20px;">{{ session('error') }}</p>
        <button onclick="this.closest('.modal-overlay').style.display='none'" style="padding:10px 25px; background:#e74c3c; color:white; border:none; border-radius:8px; cursor:pointer; font-weight:600;">Okay</button>
    </div>
  </div>
  @endif

  <script src="{{ asset('js/main.js') }}"></script>
  <script>
      function closeAddProductModal(event) {
          if (event) {
              event.preventDefault();
          }
          const toggle = document.getElementById('addProductToggle');
          if (toggle) {
              toggle.checked = false;
          }
          const url = new URL(window.location.href);
          url.searchParams.delete('add_product');
          url.searchParams.delete('edit_id');
          url.searchParams.delete('price_id');
          window.history.pushState({}, '', url.pathname + url.search);
      }

      async function toggleFavorite(commodityId, btn) {
          try {
              const response = await fetch("{{ route('favorites.toggle') }}", {
                  method: 'POST',
                  headers: {
                      'Content-Type': 'application/json',
                      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                      'Accept': 'application/json'
                  },
                  body: JSON.stringify({ commodity_id: commodityId })
              });
              const data = await response.json();
              if (data.success) {
                  const svg = btn.querySelector('svg');
                  if (data.is_favorite) {
                      svg.style.fill = '#e74c3c';
                      svg.style.stroke = 'none';
                  } else {
                      svg.style.fill = 'none';
                      svg.style.stroke = 'currentColor';
                  }
              }
          } catch (e) { console.error(e); }
      }

      // Notifications Logic
      function toggleNotifications(event) {
          event.stopPropagation();
          const dropdown = document.getElementById('notificationDropdown');
          document.querySelectorAll('.category-dropdown-list').forEach(el => el.style.display = 'none');
          
          dropdown.classList.toggle('active');
          if (dropdown.classList.contains('active')) {
              fetchNotifications();
          }
      }

      async function fetchNotifications() {
          try {
              const res = await fetch("{{ route('notifications.index') }}");
              const notifications = await res.json();
              const list = document.getElementById('notificationList');
              const badge = document.getElementById('notificationBadge');
              
              if (notifications.length > 0) {
                  badge.style.display = 'flex';
                  badge.textContent = notifications.length;
                  list.innerHTML = '';
                  notifications.forEach(n => {
                      const msg = n.data.message || n.data;
                      const div = document.createElement('div');
                      div.style.padding = '15px';
                      div.style.borderBottom = '1px solid #f1f5f9';
                      div.style.fontSize = '14px';
                      div.innerHTML = `
                          <div class="notification-item-text">${msg}</div>
                      `;
                      list.appendChild(div);
                  });
              } else {
                  badge.style.display = 'none';
                  list.innerHTML = '<div style="text-align:center; padding:20px; color:#95a5a6;">No new notifications</div>';
              }
          } catch (e) {
              console.error(e);
          }
      }

      document.addEventListener('click', () => {
          const dropdown = document.getElementById('notificationDropdown');
          if (dropdown) dropdown.classList.remove('active');
          document.querySelectorAll('.category-dropdown-list').forEach(el => el.style.display = 'none');
      });

      document.addEventListener('DOMContentLoaded', () => {
          fetchNotifications();
      });
  </script>
  <style>
      .notification-item-text { color: #2d3748; }
      body.dark-mode .notification-item-text { color: #f7fafc; }
      body.dark-mode .notification-list div[style*="border-bottom"] { border-color: #334155 !important; }
  </style>
</body>
</html>
