<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Market Pro - Vendors</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <style>
    /* Specific styles for the nested vendor design */
    .vendor-block {
      background: #fff;
      border-radius: 12px;
      padding: 24px;
      margin-bottom: 24px;
      box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
    }

    .vendor-header-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 20px;
    }

    .vendor-info-group {
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .vendor-avatar {
      width: 65px;
      height: 65px;
      border-radius: 50%;
      background: #3498db;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      font-weight: bold;
      object-fit: cover;
    }

    .vendor-details .name {
      font-size: 18px;
      font-weight: 700;
      color: #2c3e50;
      margin-bottom: 4px;
    }

    .vendor-details .meta {
      font-size: 13px;
      color: #95a5a6;
    }

    .product-count {
      text-align: right;
    }

    .product-count .count {
      display: block;
      font-size: 24px;
      font-weight: 700;
      color: #e74c3c;
    }

    .product-count .label {
      font-size: 11px;
      color: #7f8c8d;
      letter-spacing: 1px;
      text-transform: uppercase;
    }

    .vendor-products-row {
      display: flex;
      gap: 16px;
      overflow-x: auto;
      padding-bottom: 8px;
      /* For scrollbar space */
    }

    /* Reusing/Overriding product-card for this context */
    .mini-product-card {
      min-width: 200px;
      max-width: 200px;
      background: #fff;
      border: 1px solid #eee;
      border-radius: 8px;
      padding: 12px;
      flex-shrink: 0;
    }

    .mini-product-name {
      font-weight: 700;
      color: #2c3e50;
      margin-bottom: 4px;
    }

    .mini-product-category {
      font-size: 11px;
      color: #3498db;
      margin-bottom: 8px;
    }

    .mini-product-price {
      font-size: 16px;
      font-weight: 700;
      color: #e74c3c;
      margin-bottom: 4px;
    }

    .mini-product-location {
      font-size: 11px;
      color: #95a5a6;
      display: flex;
      align-items: center;
      gap: 4px;
    }
    /* Dark Mode styles for Vendors page */
    body.dark-mode .vendor-block {
      background: #2c3e50;
      box-shadow: 0 2px 12px rgba(0, 0, 0, 0.2);
    }
    body.dark-mode .vendor-details .name {
      color: #ecf0f1;
    }
    body.dark-mode .vendor-details .meta > div {
      color: #bdc3c7 !important;
    }
    body.dark-mode .vendor-details .meta [style*="color: #2c3e50"] {
      color: #ecf0f1 !important;
    }
    body.dark-mode .mini-product-card {
      background: #34495e;
      border-color: #465d70;
    }
    body.dark-mode .mini-product-name {
      color: #ecf0f1;
    }
    body.dark-mode .product-count .label {
      color: #95a5a6;
    }
  </style>
</head>

<body>

  <div id="vendorsPage" class="page-container active">
    <form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display: none;">
      @csrf
    </form>

    <div class="top-bar"></div>

    <div class="layout">
      @include('partials.sidebar')

      <main class="main">
        <div class="top-row">
          <div class="search-area">
            <form action="{{ route('vendors') }}" method="GET" style="width: 100%; margin: 0;">
              <div class="search-box">
                <div class="icon-box" style="width:auto; height:auto; border:none; background:none;">
                  <button type="submit" style="background:none; border:none; cursor:pointer; padding:0; display:flex;">
                    <svg class="icon" viewBox="0 0 24 24" style="width:16px; height:16px; color:#95a5a6;">
                      <circle cx="11" cy="11" r="8"></circle>
                      <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                  </button>
                </div>
                <input type="text" name="search" class="search-input" placeholder="Search Vendors"
                  value="{{ request('search') }}" />
              </div>
            </form>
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
                    <div class="icon-box" style="width:20px; height:20px; border:none; margin-right:5px; background:none;">
                      <svg class="icon" viewBox="0 0 24 24">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                      </svg>
                    </div>
                    <span>Dark Mode</span>
                  </div>
                  <div class="user-link" id="logoutBtn"
                    onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">
                    <div class="icon-box" style="width:20px; height:20px; border:none; margin-right:5px; background:none;">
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

        <div class="section-title">Compare Vendors Prices</div>



        <div id="vendorsWrapper" style="margin-top:20px;">
          @forelse($vendors as $vendor)
            <div class="vendor-block">
              <div class="vendor-header-row">
                <div class="vendor-info-group">
                  @if($vendor->avatar)
                    <img src="{{ asset('storage/' . $vendor->avatar) }}" class="vendor-avatar">
                  @else
                    <div class="vendor-avatar">{{ substr($vendor->company ?? $vendor->name, 0, 1) }}</div>
                  @endif
                  <div class="vendor-details">
                    <div class="name" style="font-size: 20px; font-weight: 800;">{{ $vendor->company ?? $vendor->name }}</div>
                    <div class="meta" style="margin-top: 5px; display: flex; flex-direction: column; gap: 4px;">
                      <div style="display: flex; align-items: center; gap: 6px; font-size: 13px; color: #7f8c8d;">
                        <span>📞</span> {{ $vendor->phone ?: 'No phone' }}
                      </div>
                      <div style="display: flex; align-items: center; gap: 6px; font-size: 13px; color: #7f8c8d;">
                        <span>📍</span> {{ $vendor->address ?: 'No location' }}
                      </div>
                      <div style="margin-top: 8px; font-size: 13px; color: #2c3e50; font-style: italic; max-width: 400px; line-height: 1.4;">
                        {{ $vendor->bio ?: 'No bio available' }}
                      </div>
                    </div>
                  </div>
                </div>
                <div class="product-count">
                  <span class="count">{{ $vendor->prices->unique('commodity_id')->count() }}</span>
                  <span class="label">PRODUCTS</span>
                </div>
              </div>

              <div style="border-top:1px solid #f1f2f6; margin-bottom:20px;"></div>

              <div class="vendor-products-row">
                @forelse($vendor->prices->sortByDesc('commodity_id') as $price)
                  @php $product = $price->commodity; @endphp
                  <div class="mini-product-card">
                    <div class="mini-product-img-box"
                      style="height:120px; border-radius:6px; overflow:hidden; margin-bottom:8px; background:#f9f9f9;">
                      @if($product->image)
                        @if(Str::startsWith($product->image, 'http'))
                          <img src="{{ $product->image }}" style="width:100%; height:100%; object-fit:cover;">
                        @else
                          <img src="{{ asset('storage/' . $product->image) }}"
                            style="width:100%; height:100%; object-fit:cover;">
                        @endif
                      @else
                        <div
                          style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; color:#bdc3c7;">
                          <svg class="icon" viewBox="0 0 24 24" style="width:32px; height:32px;">
                            <path
                              d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z">
                            </path>
                          </svg>
                        </div>
                      @endif
                    </div>
                    <div class="mini-product-name">{{ $product->commodity_name }}</div>
                    <div class="mini-product-category">
                      {{ $product->category->category_name ?? 'Category' }}
                    </div>
                    <div class="mini-product-price">
                      {{ $price->price }} EGP
                    </div>
                    <div class="mini-product-location">
                      <svg class="icon" viewBox="0 0 24 24" style="width:12px; height:12px; color:#e74c3c;">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                      </svg>
                      <span>{{ $price->market->market_name }} ({{ $price->market->location }})</span>
                    </div>
                  </div>
                @empty
                  <div style="color:#95a5a6; font-size:13px; font-style:italic;">No products listed.</div>
                @endforelse
              </div>
            </div>
          @empty
            <div style="text-align:center; padding:40px; color:#7f8c8d;">
              <div style="font-size:40px; margin-bottom:10px;">🔍</div>
              <p>No vendors found.</p>
            </div>
          @endforelse
        </div>
      </main>
    </div>
  </div>

  <script src="{{ asset('js/main.js') }}"></script>

  <!-- Include Global Profile Modal -->
  @include('partials.profile-modal')

</body>

</html>