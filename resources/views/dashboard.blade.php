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
      @include('partials.sidebar')

      <main class="main">
        <div class="top-row">
          <div class="search-area">
            <div class="dashboard-welcome">
              <h2 id="welcomeMessage">Welcome back, {{ explode(' ', Auth::user()->name)[0] }}! 👋</h2>
              <p id="dashboardSubtitle">Here's what's happening with your store today</p>
            </div>
          </div>

          <div style="display: flex; align-items: center; gap: 20px; justify-content: flex-end;">
              @include('partials.notification-bell')
              <div class="user-card">
                <div class="user-header">
                  <div class="user-info">
                    @if(Auth::user()->avatar)
                      <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="avatar" style="object-fit:cover;"
                        id="userAvatar">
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
                  <!-- Override logout to use Laravel form submission -->
                  <div class="user-link" id="logoutBtn"
                    onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">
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

        <!-- Statistics Cards -->
        <div class="dashboard-stats">
          <div class="stat-card-dash blue">
            <div class="stat-icon" style="font-size:24px;">📦</div>
            <div class="stat-content">
              <div class="stat-number" id="totalProducts">{{ $totalProducts }}</div>
              <div class="stat-label">Total Products</div>
            </div>
          </div>

          @if(Auth::user()->type === 'user')
            <div class="stat-card-dash green">
              <div class="stat-icon" style="font-size:24px;">❤️</div>
              <div class="stat-content">
                <div class="stat-number" id="totalFavorites">{{ $totalFavorites }}</div>
                <div class="stat-label">Total Favorites</div>
              </div>
            </div>
          @endif

          <div class="stat-card-dash purple">
            <div class="stat-icon" style="font-size:24px;">🏆</div>
            <div class="stat-content">
              <div class="stat-number" id="topCategory">{{ $topCategory }}</div>
              <div class="stat-label">Top Category</div>
            </div>
          </div>

          @if(Auth::user()->type === 'vendor')
            <div class="stat-card-dash orange">
              <div class="stat-icon" style="font-size:24px;">🔄</div>
              <div class="stat-content">
                <div class="stat-number" id="priceUpdates">{{ $priceUpdates7Days ?? 0 }}</div>
                <div class="stat-label">PRICE UPDATES (7 DAYS)</div>
              </div>
            </div>
          @endif
        </div>

        @if(Auth::user()->type === 'vendor')
          <!-- Quick Actions -->
          <div class="dashboard-actions">
            <h3 class="section-title">Quick Actions</h3>
            <div class="action-buttons">
              <button class="action-btn" onclick="window.location.href='{{ route('products') }}?add_product=1'">
                <span class="action-icon">➕</span>
                <span>Add New Product</span>
              </button>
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
        @endif

        <!-- Recent Products -->
        <div class="dashboard-recent">
          <div class="section-header">
            <h3 class="section-title">Recent Products</h3>
            <button class="view-all-btn" onclick="window.location.href='{{ route('products') }}'">View All →</button>
          </div>
          <div class="recent-products-grid" id="recentProductsGrid">
            @forelse($recentProducts as $product)
              <div class="product-card-spa"
                onclick="window.location.href='{{ route('products.show', ['id' => $product->commodity_id, 'price_id' => $product->price_id]) }}'"
                style="cursor:pointer; position:relative;">
                <div class="product-img-box-spa">
                  @if(isset($product->price_status) && $product->price_status === 'pending')
                    <div
                      style="position:absolute; top:15px; left:15px; background:linear-gradient(135deg, #f39c12, #e67e22); color:white; padding:8px 18px; border-radius:30px; font-size:14px; font-weight:800; box-shadow:0 8px 25px rgba(243, 156, 18, 0.5); z-index:10; display:flex; align-items:center; gap:10px; border:1px solid rgba(255,255,255,0.3); backdrop-filter:blur(5px);">
                      <div
                        style="position:relative; display:flex; align-items:center; justify-content:center; width:12px; height:12px;">
                        <div
                          style="position:absolute; width:100%; height:100%; background:white; border-radius:50%; animation:pulse-dot 1.5s infinite cubic-bezier(0.45, 0, 0.55, 1);">
                        </div>
                        <div
                          style="position:relative; width:8px; height:8px; background:white; border-radius:50%; box-shadow:0 0 5px rgba(255,255,255,0.8);">
                        </div>
                      </div>
                      <span
                        style="letter-spacing:1px; text-transform:uppercase; text-shadow:0 2px 4px rgba(0,0,0,0.3);">Under
                        Review</span>
                    </div>
                  @elseif(isset($product->price_status) && $product->price_status === 'rejected')
                    <div
                      style="position:absolute; top:15px; left:15px; background:rgba(231, 76, 60, 0.9); color:white; padding:6px 14px; border-radius:8px; font-size:12px; font-weight:800; z-index:10; display:flex; align-items:center; gap:8px; box-shadow:0 8px 20px rgba(231, 76, 60, 0.3); backdrop-filter:blur(5px); border:1px solid rgba(255,255,255,0.2); text-transform:uppercase; letter-spacing:0.5px;">
                      <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="3"
                        stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="15" y1="9" x2="9" y2="15"></line>
                        <line x1="9" y1="9" x2="15" y2="15"></line>
                      </svg>
                      <span>Price Rejected</span>
                    </div>
                  @endif
                  @if($product->image)
                    @if(Str::startsWith($product->image, 'http'))
                      <img src="{{ $product->image }}" alt="{{ $product->commodity_name }}"
                        style="width:100%; height:100%; object-fit:cover;">
                    @else
                      <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->commodity_name }}"
                        style="width:100%; height:100%; object-fit:cover;">
                    @endif
                  @else
                    <div class="product-img-placeholder-spa">
                      <svg class="icon" viewBox="0 0 24 24" style="width:48px; height:48px; color:#bdc3c7;">
                        <path
                          d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z">
                        </path>
                        <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                        <line x1="12" y1="22.08" x2="12" y2="12"></line>
                      </svg>
                    </div>
                  @endif
                </div>
                <div class="product-info-spa">
                  <div class="product-name-spa">{{ $product->commodity_name }}</div>
                  <div class="product-meta-spa">
                    <svg class="icon" viewBox="0 0 24 24" style="width:14px; height:14px;">
                      <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                      <circle cx="12" cy="10" r="3"></circle>
                    </svg>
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