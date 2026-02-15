<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Market Pro - Favorites</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

  <div id="favoritesPage" class="page-container active">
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
            <span>Commoditis</span>
          </div>
          <div class="menu-item" onclick="window.location.href='{{ route('vendors') }}'">
            <div class="icon-box">
                <svg class="icon" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            </div>
            <span>Vendors</span>
          </div>
          <div class="menu-item active" id="menuFavorites">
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
              <div class="icon-box" style="width:auto; height:auto; border:none;">
                 <svg class="icon" viewBox="0 0 24 24" style="width:16px; height:16px; color:#95a5a6;"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
              </div>
              <input type="text" class="search-input" placeholder="Search Favorites" />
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
              <form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
              <div class="user-link" id="logoutBtn" onclick="document.getElementById('logoutForm').submit()">
                 <div class="icon-box" style="width:20px; height:20px; border:none; margin-right:5px;">
                   <svg class="icon" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                 </div>
                <span>Logout</span>
              </div>
            </div>
          </div>
        </div>

        <div class="products-header">
          <div class="section-title">Favorite Products</div>
        </div>

        <div class="products-grid" id="favoritesContainer">
             @forelse($favorites as $commodity)
                <div class="product-card" id="fav-card-{{$commodity->commodity_id}}" onclick="window.location.href='{{ route('products.show', $commodity->commodity_id) }}'" style="cursor:pointer;">
                  <div class="unified-product-image-container">
                    @if($commodity->image)
                        @php $imgSrc = Str::startsWith($commodity->image, 'http') ? $commodity->image : asset('storage/' . $commodity->image); @endphp
                        <img src="{{ $imgSrc }}" alt="{{ $commodity->commodity_name }}" style="width:100%; height:100%; object-fit:cover;">
                    @else
                        <div class="unified-product-image-placeholder">
                           <svg class="icon" viewBox="0 0 24 24" style="width:48px; height:48px; color:#bdc3c7;"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                        </div>
                    @endif
                    <!-- Heart Icon (Filled for Favorites) -->
                    <button class="favorite-btn active" onclick="event.stopPropagation(); toggleFavorite({{ $commodity->commodity_id }}, this)" style="position:absolute; top:10px; right:10px; background:white; border:none; border-radius:50%; width:30px; height:30px; display:flex; align-items:center; justify-content:center; cursor:pointer; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
                        <svg class="icon" viewBox="0 0 24 24" style="width:18px; height:18px; fill:#e74c3c; color:#e74c3c;"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                    </button>
                  </div>
                  <div class="product-info">
                     @php
                        $latestPrice = $commodity->prices->sortByDesc('date')->first();
                        $priceAmount = $latestPrice ? $latestPrice->price : 'N/A';
                        $marketName = $latestPrice && $latestPrice->market ? $latestPrice->market->market_name : $commodity->location;
                     @endphp
                    <div class="product-price">{{ $priceAmount }} EGP</div>
                    <div class="product-name">{{ $commodity->commodity_name }}</div>
                    <div class="product-meta">
                      <svg class="icon" viewBox="0 0 24 24" style="width:14px; height:14px;"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                      <span>{{ $marketName }}</span>
                      <span>{{ $commodity->category->category_name ?? '' }}</span>
                    </div>
                  </div>
                </div>
              @empty
                 <div style="grid-column:1/-1; text-align:center; padding:40px; color:#7f8c8d;">
                   <div style="font-size:40px; margin-bottom:10px;">❤️</div>
                   <p>No favorites yet.</p>
                 </div>
              @endforelse
        </div>
      </main>
    </div>
  </div>


<script src="{{ asset('js/main.js') }}"></script>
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
                // Remove card if on favorites page
                const card = document.getElementById(`fav-card-${commodityId}`);
                if (card) {
                    card.remove();
                    // Check if empty
                    if (document.getElementById('favoritesContainer').children.length === 0) {
                         document.getElementById('favoritesContainer').innerHTML = `
                             <div style="grid-column:1/-1; text-align:center; padding:40px; color:#7f8c8d;">
                               <div style="font-size:40px; margin-bottom:10px;">❤️</div>
                               <p>No favorites yet.</p>
                             </div>`;
                    }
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
