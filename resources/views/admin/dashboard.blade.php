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
          <span class="admin-badge" style="background:linear-gradient(135deg, #e74c3c, #c0392b); color:white; font-size:10px; padding:2px 6px; border-radius:4px; margin-left:6px; vertical-align:middle;">ADMIN</span>
        </div>

        <div class="menu-title">ADMIN PANEL</div>
        <div>
          <div class="menu-item active" id="menu-overview" onclick="showAdminSection('overview')">
            <div class="icon-box">
               <svg class="icon" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
            </div>
            <span>Dashboard</span>
          </div>
          <div class="menu-item" id="menu-vendors" onclick="showAdminSection('vendors')">
            <div class="icon-box">
                <svg class="icon" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            </div>
            <span>Manage Vendors</span>
          </div>
          <div class="menu-item" id="menu-products" onclick="showAdminSection('products')">
            <div class="icon-box">
                <svg class="icon" viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
            </div>
            <span>Manage Products</span>
          </div>
          <div class="menu-item" id="menu-categories" onclick="showAdminSection('categories')">
            <div class="icon-box">
                <svg class="icon" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path></svg>
            </div>
            <span>Categories</span>
          </div>
          <div class="menu-item" onclick="document.getElementById('logoutForm').submit()">
            <div class="icon-box">
                <svg class="icon" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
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

          <div class="user-card">
            <div class="user-header">
              <div class="user-info">
                 @if(Auth::user()->avatar)
                  <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="avatar admin-avatar" id="adminAvatar" style="object-fit:cover;">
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
               <div class="user-link" id="myProfileBtn" onclick="openGlobalProfileModal()">
                 <div class="icon-box" style="width:20px; height:20px; border:none; margin-right:5px; background:none;">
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
              <div class="user-link" id="adminLogoutBtn" onclick="document.getElementById('logoutForm').submit()">
                <div class="icon-box" style="width:20px; height:20px; border:none; margin-right:5px;">
                   <svg class="icon" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                 </div>
                <span>Logout</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Admin Statistics Cards -->
        <div class="dashboard-stats" style="display:grid; grid-template-columns:repeat(4, 1fr); gap:20px; margin-bottom:40px;">
          <div class="stat-card-dash blue" style="padding:20px; border-radius:15px; display:flex; align-items:center; gap:15px;">
            <div class="stat-icon" style="font-size:24px; padding:12px; background:#e8f4fd; border-radius:10px; color:#3498db;">👥</div>
            <div class="stat-content">
              <div class="stat-number" id="adminTotalVendors" style="font-size:24px; font-weight:800;">{{ $vendorCount ?? 0 }}</div>
              <div class="stat-label" style="font-size:13px; color:#95a5a6;">Total Vendors</div>
            </div>
          </div>

          <div class="stat-card-dash green" style="padding:20px; border-radius:15px; display:flex; align-items:center; gap:15px;">
            <div class="stat-icon" style="font-size:24px; padding:12px; background:#eafaf1; border-radius:10px; color:#2ecc71;">📦</div>
            <div class="stat-content">
              <div class="stat-number" id="adminTotalProducts" style="font-size:24px; font-weight:800;">{{ $productCount ?? 0 }}</div>
              <div class="stat-label" style="font-size:13px; color:#95a5a6;">Total Products</div>
            </div>
          </div>

          <div class="stat-card-dash purple" style="padding:20px; border-radius:15px; display:flex; align-items:center; gap:15px;">
            <div class="stat-icon" style="font-size:24px; padding:12px; background:#f5eef8; border-radius:10px; color:#9b59b6;">🛒</div>
            <div class="stat-content">
              <div class="stat-number" id="adminTotalCustomers" style="font-size:24px; font-weight:800;">{{ $userCount ?? 0 }}</div>
              <div class="stat-label" style="font-size:13px; color:#95a5a6;">Total Users</div>
            </div>
          </div>

          <div class="stat-card-dash orange" style="padding:20px; border-radius:15px; display:flex; align-items:center; gap:15px;">
            <div class="stat-icon" style="font-size:24px; padding:12px; background:#fef5e7; border-radius:10px; color:#f39c12;">📂</div>
            <div class="stat-content">
              <div class="stat-number" id="adminTotalCategories" style="font-size:24px; font-weight:800;">{{ $categoryCount ?? 0 }}</div>
              <div class="stat-label" style="font-size:13px; color:#95a5a6;">Categories</div>
            </div>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="dashboard-actions" style="margin-bottom:40px;">
          <h3 class="section-title" style="margin-bottom:15px; font-size:18px; color:#2c3e50;">Quick Actions</h3>
          <div class="action-buttons" style="display:flex; gap:15px;">
            <button class="action-btn admin-btn" onclick="showAdminSection('vendors')" style="padding:12px 20px; background:white; border:none; border-radius:10px; box-shadow:0 4px 15px rgba(0,0,0,0.05); font-weight:600; color:#555; display:flex; align-items:center; gap:8px; cursor:pointer;">
              <span class="action-icon">👥</span>
              <span>View All Vendors</span>
            </button>
            <button class="action-btn admin-btn" onclick="showAdminSection('products')" style="padding:12px 20px; background:white; border:none; border-radius:10px; box-shadow:0 4px 15px rgba(0,0,0,0.05); font-weight:600; color:#555; display:flex; align-items:center; gap:8px; cursor:pointer;">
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
          <div class="section-header" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h3 class="section-title">All Vendors</h3>
            <button class="view-all-btn" onclick="showAdminSection('overview')" style="background:transparent; border:none; color:#e74c3c; cursor:pointer; font-weight:600;">← Back to Overview</button>
          </div>
          <div id="adminVendorsList" class="admin-list" style="display:grid; gap:15px;">
             @forelse($vendors as $vendor)
               <div class="vendor-item" id="vendor-{{ $vendor->id }}" style="background:white; padding:15px; border-radius:12px; display:flex; align-items:center; justify-content:space-between; box-shadow:0 2px 5px rgba(0,0,0,0.05);">
                 <div style="display:flex; align-items:center; gap:15px;">
                   @if($vendor->avatar)
                     <img src="{{ asset('storage/' . $vendor->avatar) }}" style="width:50px; height:50px; border-radius:50%; object-fit:cover;">
                   @else
                     <div style="width:50px; height:50px; border-radius:50%; background:#3498db; color:white; display:flex; align-items:center; justify-content:center; font-weight:bold; font-size:18px;">{{ substr($vendor->name, 0, 1) }}</div>
                   @endif
                   <div>
                     <div style="font-weight:700; color:#2c3e50;">{{ $vendor->name }}</div>
                     <div style="font-size:12px; color:#95a5a6;">{{ $vendor->email }}</div>
                     <div class="status-badge {{ $vendor->is_active ? 'active' : 'inactive' }}" style="font-size:10px; padding:2px 8px; border-radius:10px; background:{{ $vendor->is_active ? '#eafaf1' : '#fdedec' }}; color:{{ $vendor->is_active ? '#2ecc71' : '#e74c3c' }}; width:fit-content; margin-top:4px; font-weight:600;">
                       {{ $vendor->is_active ? 'Active' : 'Inactive' }}
                     </div>
                   </div>
                 </div>
                 <div style="text-align:right;">
                   <div style="font-size:14px; color:#e74c3c; font-weight:700; margin-bottom:5px;">{{ $vendor->products_count }} <span style="font-size:10px; color:#95a5a6; font-weight:400;">Products</span></div>
                   <button onclick="toggleVendor({{ $vendor->id }})" style="padding:6px 12px; background:#f1f2f6; border:none; border-radius:6px; cursor:pointer; font-size:12px; font-weight:600; color:#7f8c8d;">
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
          <div class="section-header" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h3 class="section-title">All Products</h3>
            <button class="view-all-btn" onclick="showAdminSection('overview')" style="background:transparent; border:none; color:#e74c3c; cursor:pointer; font-weight:600;">← Back to Overview</button>
          </div>
          <div id="adminProductsList" class="admin-products-grid" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(250px, 1fr)); gap:20px;">
            @forelse($allProducts as $product)
               <div class="admin-product-card" id="product-{{ $product->commodity_id }}" style="background:white; border-radius:12px; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,0.05); position:relative;">
                 <div style="height:140px; background:#f9f9f9;">
                    @if($product->image)
                      <img src="{{ asset('storage/' . $product->image) }}" style="width:100%; height:100%; object-fit:cover;">
                    @else
                      <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; font-size:30px;">📦</div>
                    @endif
                 </div>
                 <div style="padding:15px;">
                    <div style="font-weight:700; color:#2c3e50; margin-bottom:5px;">{{ $product->commodity_name }}</div>
                    <div style="display:flex; justify-content:space-between; font-size:12px; color:#7f8c8d; margin-bottom:10px;">
                       <span>{{ $product->category->category_name ?? 'Uncategorized' }}</span>
                       <span style="font-weight:600; color:#e74c3c;">{{ $product->price_amount }} EGP</span>
                    </div>
                    <div style="font-size:11px; color:#95a5a6; display:flex; align-items:center; gap:5px; margin-bottom:15px;">
                       <span style="width:20px; height:20px; background:#eee; border-radius:50%; display:flex; align-items:center; justify-content:center;">👤</span>
                       {{ $product->user->name ?? 'Unknown Vendor' }}
                    </div>
                    <button onclick="deleteProduct({{ $product->commodity_id }})" style="width:100%; padding:8px; background:#fdedec; color:#e74c3c; border:none; border-radius:6px; font-weight:600; cursor:pointer;">Delete Product</button>
                 </div>
               </div>
            @empty
               <p style="grid-column:1/-1; text-align:center; color:#7f8c8d;">No products found.</p>
            @endforelse
          </div>
        </div>

        <!-- Categories Management Section -->
        <div id="categoriesSection" class="admin-section" style="display:none;">
          <div class="section-header" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h3 class="section-title">Manage Categories</h3>
            <button class="view-all-btn" onclick="showAdminSection('overview')" style="background:transparent; border:none; color:#e74c3c; cursor:pointer; font-weight:600;">← Back to Overview</button>
          </div>
          <div class="category-breakdown" id="adminCategoriesList" style="display:flex; flex-direction:column; gap:15px;">
            @foreach($categories as $category)
               <div class="admin-category-card" style="padding:20px; border-radius:12px; box-shadow:0 2px 5px rgba(0,0,0,0.05);">
                  <div style="display:flex; justify-content:space-between; margin-bottom:10px; font-weight:600;">
                     <span>{{ $category->category_name }}</span>
                     <span style="color:#e74c3c;">{{ $category->commodities_count }}</span>
                  </div>
                  <div style="width:100%; height:8px; background:#f1f2f6; border-radius:4px; overflow:hidden;">
                     <div style="height:100%; width:{{ $productCount > 0 ? ($category->commodities_count / $productCount) * 100 : 0 }}%; background:#e74c3c; border-radius:4px;"></div>
                  </div>
               </div>
            @endforeach
          </div>
        </div>

        <!-- Recent Activity -->
        <div id="overviewSection" class="admin-section">
          <div class="dashboard-recent">
            <h3 class="section-title" style="margin-bottom:15px; font-size:18px; color:#2c3e50;">Recent Products</h3>
            <div class="recent-products-grid" id="adminRecentProducts" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:20px;">
               @foreach($recentProducts as $product)
                 <div class="product-card-spa">
                   <div class="product-img-box-spa" style="height:150px;">
                     @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" style="width:100%; height:100%; object-fit:cover;">
                     @else
                        <div class="product-img-placeholder-spa">📦</div>
                     @endif
                   </div>
                   <div class="product-info-spa" style="padding:15px;">
                     <div class="product-name-spa" style="font-size:14px;">{{ $product->commodity_name }}</div>
                     <div class="product-price-spa" style="font-size:16px; margin-top:5px;">{{ $product->price_amount }} EGP</div>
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
        } else {
            document.getElementById('overviewSection').style.display = 'block';
        }
    }

    async function toggleVendor(userId) {
        if(!confirm('Are you sure you want to change this vendor status?')) return;
        
        try {
            const response = await fetch(`/admin/vendors/${userId}/toggle`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            const data = await response.json();
            
            if(data.success) {
                // simple reload to reflect changes, or update DOM
                location.reload(); 
            } else {
                alert('Error: ' + (data.message || 'Failed to update status'));
            }
        } catch(e) {
            console.error(e);
            alert('An error occurred');
        }
    }

    async function deleteProduct(productId) {
        if(!confirm('Are you sure you want to delete this product?')) return;
        
        try {
            const response = await fetch(`/admin/products/${productId}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            const data = await response.json();
             if(data.success) {
                document.getElementById(`product-${productId}`).remove();
            } else {
                alert('Failed to delete product');
            }
        } catch(e) {
            console.error(e);
            alert('An error occurred');
        }
    }
  </script>
  @include('partials.profile-modal')
</body>
</html>
