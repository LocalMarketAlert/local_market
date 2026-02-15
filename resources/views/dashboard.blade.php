<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Market Pro - Dashboard</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

  <div id="dashboardPage" class="page-container active">
    <!-- Inline logout form for Laravel style logout -->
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

        <div class="menu-title">Menu</div>
        <div>
          <div class="menu-item active" onclick="window.location.href='{{ route('dashboard') }}'">
            <div class="icon-box">
               <svg class="icon" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
            </div>
            <span>Dashboard</span>
          </div>
          <div class="menu-item" onclick="window.location.href='{{ route('products') }}'">
            <div class="icon-box">
                <svg class="icon" viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
            </div>
            <span>Products</span>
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
            <div class="dashboard-welcome">
              <h2 id="welcomeMessage">Welcome back, {{ explode(' ', Auth::user()->name)[0] }}! 👋</h2>
              <p id="dashboardSubtitle">Here's what's happening with your store today</p>
            </div>
          </div>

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
              <!-- Override logout to use Laravel form submission -->
              <div class="user-link" id="logoutBtn" onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">
                 <div class="icon-box" style="width:20px; height:20px; border:none; margin-right:5px;">
                   <svg class="icon" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                 </div>
                <span>Logout</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Statistics Cards -->
        <div class="dashboard-stats">
          <div class="stat-card-dash blue">
            <div class="stat-icon" style="font-size:24px;">📦</div>
            <div class="stat-content">
              <div class="stat-number" id="totalProducts">{{ $totalProducts }}</div>
              <div class="stat-label">Total Products</div>
            </div>
          </div>

          <div class="stat-card-dash green">
            <div class="stat-icon" style="font-size:24px;">❤️</div>
            <div class="stat-content">
              <div class="stat-number" id="totalFavorites">{{ $totalFavorites }}</div>
              <div class="stat-label">Total Favorites</div>
            </div>
          </div>

          <div class="stat-card-dash purple">
            <div class="stat-icon" style="font-size:24px;">🏆</div>
            <div class="stat-content">
              <div class="stat-number" id="topCategory">{{ $topCategory }}</div>
              <div class="stat-label">Top Category</div>
            </div>
          </div>

          <div class="stat-card-dash orange">
            <div class="stat-icon" style="font-size:24px;">⭐</div>
            <div class="stat-content">
              <div class="stat-number" id="avgPrice">{{ $avgPrice }} EGP</div>
              <div class="stat-label">Avg. Price</div>
            </div>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="dashboard-actions">
          <h3 class="section-title">Quick Actions</h3>
          <div class="action-buttons">
            @if(Auth::user()->type === 'vendor' || Auth::user()->type === 'admin')
            <button class="action-btn" onclick="window.location.href='{{ route('products') }}'">
              <span class="action-icon">➕</span>
              <span>Add New Product</span>
            </button>
            @endif
            <button class="action-btn" onclick="window.location.href='{{ route('products') }}'">
              <span class="action-icon">📋</span>
              <span>View All Products</span>
            </button>
            <button class="action-btn" onclick="window.location.href='{{ route('vendors') }}'">
              <span class="action-icon">👥</span>
              <span>Compare Vendors</span>
            </button>
          </div>
        </div>

        <!-- Recent Products -->
        <div class="dashboard-recent">
          <div class="section-header">
            <h3 class="section-title">Recent Products</h3>
            <button class="view-all-btn" onclick="window.location.href='{{ route('products') }}'">View All →</button>
          </div>
          <div class="recent-products-grid" id="recentProductsGrid">
            @forelse($recentProducts as $product)
                <div class="product-card-spa" onclick="window.location.href='{{ route('products.show', $product->commodity_id) }}'" style="cursor:pointer;">
                  <div class="product-img-box-spa">
                    @if($product->image)
                        @if(Str::startsWith($product->image, 'http'))
                            <img src="{{ $product->image }}" alt="{{ $product->commodity_name }}" style="width:100%; height:100%; object-fit:cover;">
                        @else
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->commodity_name }}" style="width:100%; height:100%; object-fit:cover;">
                        @endif
                    @else
                        <div class="product-img-placeholder-spa">
                           <svg class="icon" viewBox="0 0 24 24" style="width:48px; height:48px; color:#bdc3c7;"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                        </div>
                    @endif
                  </div>
                  <div class="product-info-spa">
                    <div class="product-name-spa">{{ $product->commodity_name }}</div>
                     <div class="product-meta-spa">
                       <svg class="icon" viewBox="0 0 24 24" style="width:14px; height:14px;"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                       <span>{{ $product->market_name }}</span>
                     </div>
                     <div class="product-meta-spa">
                      <span class="product-category-spa">({{ $product->category->category_name ?? '' }})</span>
                    </div>
                    <div class="product-price-spa">{{ $product->price_amount }} EGP</div>
                  </div>
                </div>
            @empty
                <div style="grid-column:1/-1; text-align:center; padding:20px; color:#95a5a6;">
                    No recent products.
                </div>
            @endforelse
          </div>
        </div>

        <!-- Category Breakdown -->
        <div class="dashboard-categories" style="display:none;"> <!-- Hidden for now as logic is complex -->
          <h3 class="section-title">Products by Category</h3>
          <div class="category-breakdown" id="categoryBreakdown">
            <!-- Category bars will be loaded here -->
          </div>
        </div>

      </main>
    </div>
  </div>

  <!-- Profile Modal -->
  <!-- Global Profile Modal -->
  @include('partials.profile-modal')


  <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
