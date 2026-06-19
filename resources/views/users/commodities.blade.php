<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Market Pro - Product Offers</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <style>
    .best-price-badge {
      position: absolute;
      top: 15px;
      left: 15px;
      background: linear-gradient(135deg, #2ecc71, #27ae60);
      color: white;
      padding: 6px 14px;
      border-radius: 30px;
      font-size: 11px;
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: 6px;
      box-shadow: 0 4px 15px rgba(46, 204, 113, 0.4);
      z-index: 2;
      transition: all 0.3s ease;
      letter-spacing: 0.5px;
      text-transform: uppercase;
    }
    
    .product-card:hover .best-price-badge {
      transform: scale(1.05);
      box-shadow: 0 6px 20px rgba(46, 204, 113, 0.6);
    }

    .best-price-badge svg {
      width: 12px;
      height: 12px;
      stroke: white;
      stroke-width: 3;
      fill: none;
    }
  </style>
</head>
<body>

  <div id="homePage" class="page-container active">
    <!-- Inline logout form -->
    <form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display: none;">
      @csrf
    </form>
    <div class="top-bar"></div>

    <div class="layout">
      @include('partials.sidebar')

      <main class="main">
        <div class="top-row" style="margin-bottom: 20px;">
          <div class="search-area" style="flex:1;">
            <div class="dashboard-welcome" style="margin-bottom:0;">
              <h2 id="welcomeMessage" style="margin-bottom:15px; font-size:24px; color:#2c3e50; font-weight:bold;">Product Offers</h2>
              <div class="vendors-filter" style="margin:0; padding:0; display:flex; gap:10px; overflow-x:auto;">
                <button class="filter-btn {{ !request('category') ? 'active' : '' }}" onclick="window.location.href='{{ route('product-offers.index') }}'" style="font-size: 16px; padding: 12px 28px;">All</button>
                @foreach(\App\Models\Category::all() as $cat)
                   <button class="filter-btn {{ request('category') == $cat->category_id ? 'active' : '' }}" onclick="window.location.href='{{ route('product-offers.index', ['category' => $cat->category_id]) }}'" style="font-size: 16px; padding: 12px 28px;">{{ $cat->category_name }}</button>
                @endforeach
              </div>
            </div>
          </div>
          <div style="display: flex; align-items: center; gap: 20px; justify-content: flex-end;">
              @include('partials.notification-bell')
              <div class="user-card">
                 <!-- ... (user card content) ... -->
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
        </div>

        <div class="products-grid" id="cardsContainer" style="margin-top:0;">
          @forelse($groupedCommodities as $item)
            <div class="product-card">
              <div class="unified-product-image-container">
                @if($item->image)
                    @php $imgSrc = Str::startsWith($item->image, 'http') ? $item->image : asset('storage/' . $item->image); @endphp
                    <img src="{{ $imgSrc }}" alt="{{ $item->commodity_name }}" style="width:100%; height:100%; object-fit:cover;">
                @else
                    <div class="unified-product-image-placeholder">
                       <svg class="icon" viewBox="0 0 24 24" style="width:48px; height:48px; color:#bdc3c7;"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                    </div>
                @endif
              </div>
              <div class="product-info">
                <div class="product-name" style="font-size:16px; font-weight:bold; margin-bottom:5px;">{{ $item->commodity_name }}</div>
                
                <div class="product-meta" style="margin-bottom:10px;">
                  <span style="color:#7f8c8d; font-size:12px;">{{ $item->category_name }}</span>
                </div>

                <div class="product-price" style="font-size:20px; color:#2ecc71; margin-bottom:5px; font-weight:800; display:flex; align-items:baseline; gap:4px;">
                    {{ $item->min_price }} <span style="font-size:13px; font-weight:600;">EGP</span>
                    <span style="font-size:11px; color:#27ae60; background:rgba(46, 204, 113, 0.12); padding:2px 8px; border-radius:12px; font-weight:700; margin-left:6px; text-transform:uppercase;">Best Price</span>
                </div>

                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px; font-size:12px; color:#7f8c8d;">
                    <span>Avg: <strong style="color:var(--text-color);">{{ $item->avg_price }} EGP</strong></span>
                    <span>•</span>
                    <span>{{ $item->offers_count }} offer(s)</span>
                </div>

                <div style="font-size:11px; color:#95a5a6; margin-bottom:15px;">
                    Range: {{ $item->min_price }} EGP - {{ $item->max_price }} EGP
                </div>

                <button class="add-cart-btn" onclick="window.location.href='{{ route('products.show', $item->commodity_id) }}'" style="width:100%; background:#c0392b; color:white; border:none; padding:10px; border-radius:5px; cursor:pointer; font-weight:bold;">
                    Product Details
                </button>
              </div>
            </div>
          @empty
             <div style="grid-column:1/-1; text-align:center; padding:40px; color:#7f8c8d;">
               <div style="font-size:40px; margin-bottom:10px;">🔍</div>
               <p>No product offers found.</p>
             </div>
          @endforelse
        </div>
      </main>
    </div>
  </div>

  <!-- Profile Modal -->


  <script src="{{ asset('js/main.js') }}" defer></script>
<script>
    async function toggleFavorite(commodityId, btn) {
        try {
            const response = await fetch('{{ route("favorites.toggle") }}', {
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
</script>
  @include('partials.profile-modal')
</body>
</html>
