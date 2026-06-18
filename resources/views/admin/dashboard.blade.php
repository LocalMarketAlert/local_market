<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Market Pro - Admin Dashboard</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <script src="{{ asset('js/main.js') }}" defer></script>
</head>

<body>

  <div id="adminDashboardPage" class="page-container active">
    <!-- Inline logout form -->
    <form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display: none;">
      @csrf
    </form>

    <div class="top-bar"></div>

    <div class="layout">
      <aside class="sidebar admin-sidebar">
        <div class="logo">
          <span class="dots">•••</span>
          <span class="red">Market</span>
          <span>Pro</span>
          <span class="admin-badge"
            style="background:linear-gradient(135deg, #e74c3c, #c0392b); color:white; font-size:10px; padding:2px 6px; border-radius:4px; margin-left:6px; vertical-align:middle;">ADMIN</span>
        </div>

        <div class="menu-title">ADMIN PANEL</div>
        <div>
          <div class="menu-item active" id="menu-overview" onclick="showAdminSection('overview')">
            <div class="icon-box">
              <svg class="icon" viewBox="0 0 24 24">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                <polyline points="9 22 9 12 15 12 15 22"></polyline>
              </svg>
            </div>
            <span>Dashboard</span>
          </div>
          <div class="menu-item" id="menu-vendors" onclick="showAdminSection('vendors')">
            <div class="icon-box">
              <svg class="icon" viewBox="0 0 24 24">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
              </svg>
            </div>
            <span>Manage Vendors</span>
          </div>
          <div class="menu-item" id="menu-products" onclick="showAdminSection('products')">
            <div class="icon-box">
              <svg class="icon" viewBox="0 0 24 24">
                <path
                  d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z">
                </path>
                <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                <line x1="12" y1="22.08" x2="12" y2="12"></line>
              </svg>
            </div>
            <span>Manage Products</span>
          </div>
          <div class="menu-item" id="menu-categories" onclick="showAdminSection('categories')">
            <div class="icon-box">
              <svg class="icon" viewBox="0 0 24 24">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
              </svg>
            </div>
            <span>Categories</span>
          </div>
          <div class="menu-item" id="menu-reviews" onclick="showAdminSection('reviews')">
            <div class="icon-box">
              <svg class="icon" viewBox="0 0 24 24">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
                <line x1="16" y1="13" x2="8" y2="13"></line>
                <line x1="16" y1="17" x2="8" y2="17"></line>
                <polyline points="10 9 9 9 8 9"></polyline>
              </svg>
            </div>
            <span>Pending Reviews</span>
          </div>
          <div class="menu-item" onclick="document.getElementById('logoutForm').submit()">
            <div class="icon-box">
              <svg class="icon" viewBox="0 0 24 24">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                <polyline points="16 17 21 12 16 7"></polyline>
                <line x1="21" y1="12" x2="9" y2="12"></line>
              </svg>
            </div>
            <span>Exit Admin</span>
          </div>
        </div>
      </aside>

      <main class="main">
        <div class="top-row">
          <div class="search-area">
            <div class="dashboard-welcome">
              <h2 id="adminWelcomeMessage">Admin Dashboard 👑</h2>
              <p id="adminSubtitle">Manage and monitor your marketplace</p>
            </div>
          </div>

          <div style="display: flex; align-items: flex-start; gap: 20px;">
              <div class="notification-wrapper" style="position: relative; display: flex; align-items: center; margin-top: 8px;">
                  <button onclick="toggleNotifications(event)" style="background: white; border: none; padding: 10px; border-radius: 50%; cursor: pointer; box-shadow: 0 4px 15px rgba(0,0,0,0.05); position: relative; display: flex; align-items: center; justify-content: center; width: 45px; height: 45px; transition: 0.2s;">
                      <svg viewBox="0 0 24 24" style="width: 22px; height: 22px; fill: none; stroke: #2c3e50; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;">
                          <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                          <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                      </svg>
                      @if(auth()->check() && auth()->user()->unreadNotifications->count() > 0)
                          <span id="adminAlertBadge" style="position: absolute; top: -2px; right: -2px; background: #e74c3c; color: white; border-radius: 50%; font-size: 11px; font-weight: bold; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; border: 2px solid white; box-shadow: 0 2px 4px rgba(231,76,60,0.3);">
                              {{ auth()->user()->unreadNotifications->count() }}
                          </span>
                      @endif
                  </button>

                  <div id="notifDropdown" style="display: none; position: absolute; top: 60px; right: 0; width: 360px; background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); z-index: 1000; overflow: hidden; border: 1px solid #f1f2f6;">
                      <div style="padding: 15px 20px; background: #f8f9fa; border-bottom: 1px solid #f1f2f6; font-weight: 700; color: #2c3e50; display: flex; justify-content: space-between; align-items: center;">
                          <span>AI Market Alerts</span>
                          @if(auth()->check() && auth()->user()->unreadNotifications->count() > 0)
                              <span style="font-size: 11px; background: #e74c3c; color: white; padding: 3px 8px; border-radius: 10px; font-weight: 600;">{{ auth()->user()->unreadNotifications->count() }} New</span>
                          @endif
                      </div>
                      <div style="max-height: 350px; overflow-y: auto;">
                          @if(auth()->check())
                              @forelse(auth()->user()->unreadNotifications->take(5) as $notification)
                                  <div style="padding: 16px 20px; border-bottom: 1px solid #f1f2f6; transition: background 0.2s;">
                                      <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 6px;">
                                          <strong style="color: #2c3e50; font-size: 14px;">{{ $notification->data['title'] ?? 'AI Pricing Alert' }}</strong>
                                          <span style="font-size: 11px; color: #95a5a6; white-space: nowrap; margin-left: 10px;">{{ $notification->created_at->diffForHumans() }}</span>
                                      </div>
                                      <div style="font-size: 13px; color: #34495e; margin-bottom: 8px;">
                                          Product: <strong style="color: #2c3e50;">{{ $notification->data['product_name'] ?? 'Unknown' }}</strong>
                                      </div>
                                      <div style="font-size: 13px; color: #2980b9; background: #ebf5fb; padding: 10px 12px; border-radius: 8px; border-left: 3px solid #3498db; line-height: 1.5; font-weight: 500;">
                                          {{ $notification->data['ai_data'] ?? '' }}
                                      </div>
                                  </div>
                              @empty
                                  <div style="padding: 30px 20px; text-align: center; color: #95a5a6; font-size: 14px;">
                                      <div style="font-size: 28px; margin-bottom: 10px;">🔕</div>
                                      No new AI suggestions
                                  </div>
                              @endforelse
                          @endif
                      </div>
                  </div>
              </div>

              <div class="user-card">
                <div class="user-header">
                  <div class="user-info">
                    @if(Auth::user()->avatar)
                      <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="avatar admin-avatar" id="adminAvatar"
                        style="object-fit:cover;">
                    @else
                      <div class="avatar admin-avatar" id="adminAvatar">{{ substr(Auth::user()->name ?? 'A', 0, 1) }}</div>
                    @endif
                    <div class="user-text">
                      <div class="name" id="adminName">{{ Auth::user()->name }}</div>
                      <div class="email" id="adminEmail">{{ Auth::user()->email }}</div>
                    </div>
                  </div>
                  <div class="arrow"></div>
                </div>

                <div class="user-links">
                  @if(Auth::user()->type === 'vendor')
                  <div class="user-link" id="myProfileBtn" onclick="openProfileModal()">
                    <div class="icon-box" style="width:20px; height:20px; border:none; margin-right:5px; background:none;">
                      <svg class="icon" viewBox="0 0 24 24">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                      </svg>
                    </div>
                    <span>My Profile</span>
                  </div>
                  @endif
                  <div class="user-link" onclick="toggleDarkMode()">
                    <div class="icon-box" style="width:20px; height:20px; border:none; margin-right:5px;">
                      <svg class="icon" viewBox="0 0 24 24">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                      </svg>
                    </div>
                    <span>Dark Mode</span>
                  </div>
                  <div class="user-link" id="adminLogoutBtn" onclick="document.getElementById('logoutForm').submit()">
                    <div class="icon-box" style="width:20px; height:20px; border:none; margin-right:5px;">
                      <svg class="icon" viewBox="0 0 24 24">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                      </svg>
                    </div>
                    <span>Logout</span>
                  </div>
                </div>
              </div>
          </div>
        </div>

        <!-- Admin Statistics Cards -->
        <div class="dashboard-stats"
          style="display:grid; grid-template-columns:repeat(4, 1fr); gap:20px; margin-bottom:40px;">
          <div class="stat-card-dash blue"
            style="padding:20px; border-radius:15px; display:flex; align-items:center; gap:15px;">
            <div class="stat-icon"
              style="font-size:24px; padding:12px; background:#e8f4fd; border-radius:10px; color:#3498db;">👥</div>
            <div class="stat-content">
              <div class="stat-number" id="adminTotalVendors" style="font-size:24px; font-weight:800;">
                {{ $vendorCount ?? 0 }}</div>
              <div class="stat-label" style="font-size:13px; color:#95a5a6;">Total Vendors</div>
            </div>
          </div>

          <div class="stat-card-dash green"
            style="padding:20px; border-radius:15px; display:flex; align-items:center; gap:15px;">
            <div class="stat-icon"
              style="font-size:24px; padding:12px; background:#eafaf1; border-radius:10px; color:#2ecc71;">📦</div>
            <div class="stat-content">
              <div class="stat-number" id="adminTotalProducts" style="font-size:24px; font-weight:800;">
                {{ $productCount ?? 0 }}</div>
              <div class="stat-label" style="font-size:13px; color:#95a5a6;">Total Products</div>
            </div>
          </div>

          <div class="stat-card-dash purple"
            style="padding:20px; border-radius:15px; display:flex; align-items:center; gap:15px;">
            <div class="stat-icon"
              style="font-size:24px; padding:12px; background:#f5eef8; border-radius:10px; color:#9b59b6;">🛒</div>
            <div class="stat-content">
              <div class="stat-number" id="adminTotalCustomers" style="font-size:24px; font-weight:800;">
                {{ $userCount ?? 0 }}</div>
              <div class="stat-label" style="font-size:13px; color:#95a5a6;">Total Users</div>
            </div>
          </div>

          <div class="stat-card-dash orange"
            style="padding:20px; border-radius:15px; display:flex; align-items:center; gap:15px;">
            <div class="stat-icon"
              style="font-size:24px; padding:12px; background:#fef5e7; border-radius:10px; color:#f39c12;">📂</div>
            <div class="stat-content">
              <div class="stat-number" id="adminTotalCategories" style="font-size:24px; font-weight:800;">
                {{ $categoryCount ?? 0 }}</div>
              <div class="stat-label" style="font-size:13px; color:#95a5a6;">Categories</div>
            </div>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="dashboard-actions" style="margin-bottom:40px;">
          <h3 class="section-title" style="margin-bottom:15px; font-size:18px; color:#2c3e50;">Quick Actions</h3>
          <div class="action-buttons" style="display:flex; gap:15px;">
            <button class="action-btn admin-btn" onclick="showAdminSection('vendors')"
              style="padding:12px 20px; background:white; border:none; border-radius:10px; box-shadow:0 4px 15px rgba(0,0,0,0.05); font-weight:600; color:#555; display:flex; align-items:center; gap:8px; cursor:pointer;">
              <span class="action-icon">👥</span>
              <span>View All Vendors</span>
            </button>
            <button class="action-btn admin-btn" onclick="showAdminSection('products')"
              style="padding:12px 20px; background:white; border:none; border-radius:10px; box-shadow:0 4px 15px rgba(0,0,0,0.05); font-weight:600; color:#555; display:flex; align-items:center; gap:8px; cursor:pointer;">
              <span class="action-icon">📦</span>
              <span>Manage Products</span>
            </button>
            <!--
            <button class="action-btn admin-btn" onclick="clearAllData()">
              <span class="action-icon">🗑️</span>
              <span>Clear All Data</span>
            </button>
            -->
          </div>
        </div>

        <!-- Vendors Management Section -->
        <div id="vendorsSection" class="admin-section" style="display:none;">
          <div class="section-header"
            style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h3 class="section-title">All Vendors</h3>
            <button class="view-all-btn" onclick="showAdminSection('overview')"
              style="background:transparent; border:none; color:#e74c3c; cursor:pointer; font-weight:600;">← Back to
              Overview</button>
          </div>
          <div id="adminVendorsList" class="admin-list" style="display:grid; gap:15px;">
            @forelse($vendors as $vendor)
              <div class="vendor-item" id="vendor-{{ $vendor->id }}"
                style="background:white; padding:15px; border-radius:12px; display:flex; align-items:center; justify-content:space-between; box-shadow:0 2px 5px rgba(0,0,0,0.05);">
                <div style="display:flex; align-items:center; gap:15px;">
                  @if($vendor->avatar)
                    <img src="{{ asset('storage/' . $vendor->avatar) }}"
                      style="width:50px; height:50px; border-radius:50%; object-fit:cover;">
                  @else
                    <div
                      style="width:50px; height:50px; border-radius:50%; background:#3498db; color:white; display:flex; align-items:center; justify-content:center; font-weight:bold; font-size:18px;">
                      {{ substr($vendor->name, 0, 1) }}</div>
                  @endif
                  <div>
                    <div style="font-weight:700; font-size:16px;">{{ $vendor->name }}</div>
                    <div class="product-meta" style="font-size:14px; color:#95a5a6;">{{ $vendor->email }}</div>
                    <div class="status-badge {{ $vendor->is_active ? 'active' : 'inactive' }}"
                      style="font-size:12px; padding:4px 10px; border-radius:10px; background:{{ $vendor->is_active ? '#eafaf1' : '#fdedec' }}; color:{{ $vendor->is_active ? '#2ecc71' : '#e74c3c' }}; width:fit-content; margin-top:6px; font-weight:600;">
                      {{ $vendor->is_active ? 'Active' : 'Inactive' }}
                    </div>
                  </div>
                </div>
                <div style="text-align:right;">
                  <div style="font-size:16px; color:#e74c3c; font-weight:700; margin-bottom:8px;">
                    {{ $vendor->products_count }} <span
                      style="font-size:12px; color:#95a5a6; font-weight:400;">Products</span></div>
                  <button onclick="toggleVendor({{ $vendor->id }})"
                    style="padding:8px 16px; background:#f1f2f6; border:none; border-radius:6px; cursor:pointer; font-size:14px; font-weight:600; color:#7f8c8d;">
                    {{ $vendor->is_active ? 'Deactivate' : 'Activate' }}
                  </button>
                </div>
              </div>
            @empty
              <p style="color:#7f8c8d; text-align:center;">No vendors found.</p>
            @endforelse
          </div>
        </div>

        <!-- Products Management Section -->
        <div id="productsSection" class="admin-section" style="display:none;">
          <div class="section-header"
            style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h3 class="section-title">All Products</h3>
            <button class="view-all-btn" onclick="showAdminSection('overview')"
              style="background:transparent; border:none; color:#e74c3c; cursor:pointer; font-weight:600;">← Back to
              Overview</button>
          </div>
          <div id="adminProductsList" class="admin-products-grid"
            style="display:grid; grid-template-columns:repeat(auto-fill, minmax(250px, 1fr)); gap:20px;">
            @forelse($allProducts as $product)
              <div class="admin-product-card" id="product-{{ $product->commodity_id }}"
                style="background:white; border-radius:14px; overflow:hidden; box-shadow:0 4px 15px rgba(0,0,0,0.05); position:relative;">
                <div style="height:180px; background:#f9f9f9;">
                  @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" style="width:100%; height:100%; object-fit:cover;">
                  @else
                    <div
                      style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; font-size:40px;">
                      📦</div>
                  @endif
                </div>
                <div style="padding:20px;">
                  <div style="font-weight:800; font-size:18px; margin-bottom:4px;">{{ $product->commodity_name }}</div>
                  <div class="product-meta"
                    style="display:flex; justify-content:space-between; align-items:center; font-size:14px; color:#7f8c8d; margin-bottom:15px;">
                    <span>{{ $product->category->category_name ?? 'Uncategorized' }}</span>
                    <span style="font-weight:700; color:#e74c3c; font-size:16px;">{{ $product->price_amount }} EGP</span>
                  </div>

                  <!-- Price Range Section -->
                  <div style="margin-bottom:20px; background:rgba(0,0,0,0.03); padding:12px; border-radius:10px;">
                    <form action="{{ route('admin.products.price-range', $product->commodity_id) }}" method="POST">
                      @csrf
                      <div
                        style="font-size:13px; color:#7f8c8d; margin-bottom:10px; font-weight:600; display:flex; justify-content:space-between; align-items:center;">
                        <span>Allowed Price Range</span>
                        @if(is_null($product->min_price) || is_null($product->max_price))
                          <span
                            style="font-size:11px; background:#f39c12; color:white; padding:3px 8px; border-radius:6px;">Needs
                            Range</span>
                        @endif
                      </div>
                      <div style="display:flex; align-items:center; gap:8px;">
                        <input type="number" step="0.01" min="0" name="min_price"
                          id="min-price-{{ $product->commodity_id }}" value="{{ $product->min_price }}"
                          placeholder="Min EGP"
                          style="flex:1; width:100%; padding:10px; border:1px solid var(--border-color); border-radius:8px; font-size:14px; background:var(--input-bg); color:var(--text-color);">
                        <span style="color:#95a5a6; font-weight:bold;">-</span>
                        <input type="number" step="0.01" min="0" name="max_price"
                          id="max-price-{{ $product->commodity_id }}" value="{{ $product->max_price }}"
                          placeholder="Max EGP"
                          style="flex:1; width:100%; padding:10px; border:1px solid var(--border-color); border-radius:8px; font-size:14px; background:var(--input-bg); color:var(--text-color);">
                      </div>
                      <button type="submit"
                        style="width:100%; margin-top:10px; padding:10px; background:#3498db; color:white; border:none; border-radius:8px; font-size:14px; font-weight:700; cursor:pointer; box-shadow:0 4px 10px rgba(52, 152, 219, 0.2); transition:0.2s;">Save
                        Range</button>
                    </form>
                  </div>

                  <div class="product-meta"
                    style="font-size:13px; color:#95a5a6; display:flex; align-items:center; gap:8px; margin-bottom:20px;">
                    <span
                      style="width:28px; height:28px; background:rgba(0,0,0,0.05); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:14px;">👤</span>
                    <strong>{{ $product->user->name ?? 'Unknown Vendor' }}</strong>
                  </div>
                  <button onclick="deleteProduct({{ $product->commodity_id }})"
                    style="width:100%; padding:12px; background:#fdedec; color:#e74c3c; border:none; border-radius:8px; font-weight:700; font-size:15px; cursor:pointer; transition:0.2s;">Delete
                    Product</button>
                </div>
              </div>
            @empty
              <p style="grid-column:1/-1; text-align:center; color:#7f8c8d;">No products found.</p>
            @endforelse
          </div>
        </div>

        <!-- Categories Management Section -->
        <div id="categoriesSection" class="admin-section" style="display:none;">
          <div class="section-header"
            style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h3 class="section-title">Manage Categories</h3>
            <button class="view-all-btn" onclick="showAdminSection('overview')"
              style="background:transparent; border:none; color:#e74c3c; cursor:pointer; font-weight:600;">← Back to
              Overview</button>
          </div>
          <div class="category-breakdown" id="adminCategoriesList"
            style="display:flex; flex-direction:column; gap:15px;">
            @foreach($categories as $category)
              <div class="admin-category-card"
                style="padding:20px; border-radius:12px; box-shadow:0 2px 5px rgba(0,0,0,0.05);">
                <div style="display:flex; justify-content:space-between; margin-bottom:10px; font-weight:600;">
                  <span>{{ $category->category_name }}</span>
                  <span style="color:#e74c3c;">{{ $category->commodities_count }}</span>
                </div>
                <div style="width:100%; height:8px; background:#f1f2f6; border-radius:4px; overflow:hidden;">
                  <div
                    style="height:100%; width:{{ $productCount > 0 ? ($category->commodities_count / $productCount) * 100 : 0 }}%; background:#e74c3c; border-radius:4px;">
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>

        <!-- Pending Reviews Section -->
        <div id="reviewsSection" class="admin-section" style="display:none;">
          <div class="section-header"
            style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h3 class="section-title">Pending Price Reviews</h3>
            <button class="view-all-btn" onclick="showAdminSection('overview')"
              style="background:transparent; border:none; color:#e74c3c; cursor:pointer; font-weight:600;">← Back to
              Overview</button>
          </div>
          <div id="adminReviewsList" class="admin-list" style="display:grid; gap:15px;">
            @forelse($pendingPrices as $price)
              <div class="vendor-item" id="pending-price-{{ $price->price_id }}"
                style="background:white; padding:15px; border-radius:12px; display:flex; align-items:center; justify-content:space-between; box-shadow:0 2px 5px rgba(0,0,0,0.05);">
                <div>
                  <div style="font-weight:700; font-size:22px; margin-bottom:8px;">{{ $price->commodity->commodity_name }}
                  </div>
                  <div class="product-meta info-blue" style="font-size:16px; margin-bottom:6px;">Submitted by: <strong
                      style="color:inherit;">{{ $price->user->name ?? 'Unknown' }}</strong></div>
                  <div class="product-meta info-blue" style="font-size:16px;">Market: <strong
                      style="color:inherit;">{{ $price->market->market_name ?? 'N/A' }}</strong></div>
                  <div class="product-meta info-blue" style="font-size:15px; margin-top:10px;">Range:
                    {{ $price->commodity->min_price ?? 'N/A' }} - {{ $price->commodity->max_price ?? 'N/A' }} EGP</div>
                </div>
                <div style="text-align:right;">
                  <div style="font-size:22px; color:#e74c3c; font-weight:800; margin-bottom:12px;">{{ $price->price }} EGP
                  </div>
                  <div style="display:flex; gap:8px;">
                    <button onclick="approvePrice({{ $price->price_id }})"
                      style="padding:8px 16px; background:#2ecc71; color:white; border:none; border-radius:6px; cursor:pointer; font-size:14px; font-weight:600;">Approve</button>
                    <button onclick="rejectPrice({{ $price->price_id }})"
                      style="padding:8px 16px; background:#e74c3c; color:white; border:none; border-radius:6px; cursor:pointer; font-size:14px; font-weight:600;">Reject</button>
                  </div>
                </div>
              </div>
            @empty
              <p style="color:#7f8c8d; text-align:center;">No pending prices to review.</p>
            @endforelse
          </div>
        </div>

        <!-- Recent Activity -->
        <div id="overviewSection" class="admin-section">
          <div class="dashboard-recent">
            <h3 class="section-title" style="margin-bottom:15px; font-size:18px; color:#2c3e50;">Recent Products</h3>
            <div class="recent-products-grid" id="adminRecentProducts"
              style="display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:20px;">
              @foreach($recentProducts as $product)
                <div class="product-card-spa">
                  <div class="product-img-box-spa" style="height:150px;">
                    @if($product->image)
                      <img src="{{ asset('storage/' . $product->image) }}"
                        style="width:100%; height:100%; object-fit:cover;">
                    @else
                      <div class="product-img-placeholder-spa">📦</div>
                    @endif
                  </div>
                  <div class="product-info-spa" style="padding:15px;">
                    <div class="product-name-spa" style="font-size:14px;">{{ $product->commodity_name }}</div>
                    <div class="product-price-spa" style="font-size:16px; margin-top:5px;">{{ $product->price_amount }}
                      EGP</div>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>

      </main>
    </div>
  </div>

  <script>
    function showAdminSection(sectionId) {
      // Hide all sections
      document.getElementById('overviewSection').style.display = 'none';
      document.getElementById('vendorsSection').style.display = 'none';
      document.getElementById('productsSection').style.display = 'none';
      document.getElementById('categoriesSection').style.display = 'none';
      document.getElementById('reviewsSection').style.display = 'none';

      // Update active class in sidebar
      document.querySelectorAll('.admin-sidebar .menu-item').forEach(item => item.classList.remove('active'));

      const activeItem = document.getElementById('menu-' + sectionId);
      if (activeItem) activeItem.classList.add('active');

      // Show requested section
      if (sectionId === 'vendors') {
        document.getElementById('vendorsSection').style.display = 'block';
      } else if (sectionId === 'products') {
        document.getElementById('productsSection').style.display = 'block';
      } else if (sectionId === 'categories') {
        document.getElementById('categoriesSection').style.display = 'block';
      } else if (sectionId === 'reviews') {
        document.getElementById('reviewsSection').style.display = 'block';
      } else {
        document.getElementById('overviewSection').style.display = 'block';
      }
    }

    async function toggleVendor(userId) {
      if (!confirm('Are you sure you want to change this vendor status?')) return;

      try {
        const response = await fetch(`/admin/vendors/${userId}/toggle`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          }
        });
        const data = await response.json();

        if (data.success) {
          // simple reload to reflect changes, or update DOM
          location.reload();
        } else {
          alert('Error: ' + (data.message || 'Failed to update status'));
        }
      } catch (e) {
        console.error(e);
        alert('An error occurred');
      }
    }

    async function deleteProduct(productId) {
      if (!confirm('Are you sure you want to delete this product?')) return;

      try {
        const response = await fetch(`/admin/products/${productId}`, {
          method: 'DELETE',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          }
        });
        const data = await response.json();
        if (data.success) {
          document.getElementById(`product-${productId}`).remove();
        } else {
          alert('Failed to delete product');
        }
      } catch (e) {
        console.error(e);
        alert('An error occurred');
      }
    }


    async function approvePrice(priceId) {
      if (!confirm('Approve this price?')) return;
      try {
        const response = await fetch(`/admin/prices/${priceId}/approve`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
          }
        });
        const data = await response.json();
        if (data.success) {
          document.getElementById(`pending-price-${priceId}`).remove();
        }
      } catch (e) { console.error(e); }
    }

    async function rejectPrice(priceId) {
      if (!confirm('Reject this price?')) return;
      try {
        const response = await fetch(`/admin/prices/${priceId}/reject`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
          }
        });
        const data = await response.json();
        if (data.success) {
          document.getElementById(`pending-price-${priceId}`).remove();
        }
      } catch (e) { console.error(e); }
    }

    function toggleNotifications(event) {
        event.stopPropagation();
        const dropdown = document.getElementById('notifDropdown');
        const isOpening = dropdown.style.display === 'none' || dropdown.style.display === '';
        dropdown.style.display = isOpening ? 'block' : 'none';

        if (isOpening) {
            const badge = document.getElementById('adminAlertBadge');
            if (badge) {
                badge.style.display = 'none';
            }
            fetch("{{ route('admin.alerts.markRead') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            }).catch(err => console.error('Error marking alerts as read:', err));
        }
    }

    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('notifDropdown');
        if (dropdown && !event.target.closest('.notification-wrapper')) {
            dropdown.style.display = 'none';
        }
    });
  </script>
  @include('partials.profile-modal')
</body>

</html>