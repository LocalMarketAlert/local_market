<aside class="sidebar">
  <div class="logo">
      <img src="{{ asset('images/logo.png') }}" class="sidebar-logo" alt="Market Pro">
      <span>Market Pro</span>
  </div>

  <div class="menu-title">Menu</div>
  <div>
    <div class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" onclick="window.location.href='{{ route('dashboard') }}'">
      <div class="icon-box">
         <svg class="icon" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
      </div>
      <span>Dashboard</span>
    </div>
    <div class="menu-item {{ request()->routeIs('products*') ? 'active' : '' }}" onclick="window.location.href='{{ route('products') }}'">
      <div class="icon-box">
          <svg class="icon" viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
      </div>
      <span>Products</span>
    </div>
    @if(auth()->user()->type !== 'vendor')
    <div class="menu-item {{ request()->routeIs('product-offers.index') ? 'active' : '' }}" onclick="window.location.href='{{ route('product-offers.index') }}'">
      <div class="icon-box">
          <svg class="icon" viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
      </div>
      <span>Product Offers</span>
    </div>
    @endif
    <div class="menu-item {{ request()->routeIs('vendors') ? 'active' : '' }}" onclick="window.location.href='{{ route('vendors') }}'">
      <div class="icon-box">
          <svg class="icon" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
      </div>
      <span>Vendors</span>
    </div>
    @if(auth()->user()->type !== 'vendor')
    <div class="menu-item {{ request()->routeIs('favorites') ? 'active' : '' }}" id="menuFavorites" onclick="window.location.href='{{ route('favorites') }}'">
      <div class="icon-box">
          <svg class="icon" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
      </div>
      <span>Favorites</span>
    </div>
    @endif
  </div>
</aside>
