<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Market Pro - Home</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

  <div id="homePage" class="page-container active">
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

        <div class="menu-title">Home</div>
        <div>
          <!-- Dashboard link loops to self for now, or could show overview -->
          <div class="menu-item active" onclick="window.location.href='{{ url('/dashboard') }}'">
            <div class="icon-box"></div>
            <span>Dashboard</span>
          </div>
          <!-- Placeholder links - these pages might not exist yet -->
          <div class="menu-item" id="menuProducts" onclick="window.location.href='{{ route('products') }}'">
            <div class="icon-box"></div>
            <span>Products</span>
          </div>
          <div class="menu-item" id="menuCommodities">
            <div class="icon-box"></div>
            <span>Commoditis</span>
          </div>
          <div class="menu-item" onclick="window.location.href='#'">
            <div class="icon-box"></div>
            <span>Vendors</span>
          </div>
          <div class="menu-item" id="menuFavorites">
            <div class="icon-box"></div>
            <span>Favorites</span>
          </div>
        </div>
      </aside>

      <main class="main">
        <div class="top-row">
          <div class="search-area">
            <div class="search-box">
              <div class="search-icon"></div>
              <input type="text" class="search-input" id="commoditiesSearchInput" placeholder="Search commodities (e.g. Rice, Tomato)"/>
            </div>
          </div>

          <div class="user-card">
            <div class="user-header">
              <div class="user-info">
                <!-- Display authed user info if available -->
                <div class="avatar" id="userAvatar">{{ substr(Auth::user()->name ?? 'U', 0, 1) }}</div>
                <div class="user-text">
                  <div class="name" id="userName">{{ Auth::user()->name ?? 'Guest' }}</div>
                  <div class="email" id="userEmail">{{ Auth::user()->email ?? '' }}</div>
                </div>
              </div>
              <div class="arrow"></div>
            </div>

            <div class="user-links">
              <div class="user-link" id="myProfileBtn">
                <div class="user-link-icon"></div>
                <span>My Profile</span>
              </div>
              <!-- Override logout to use Laravel form submission -->
              <div class="user-link" id="logoutBtn" onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">
                <div class="user-link-icon"></div>
                <span>Logout</span>
              </div>
            </div>
          </div>
        </div>

        <div class="section-title" id="sectionTitle">Commoditis</div>

        

        <div class="vendors-filter">
          <button class="filter-btn active" data-category="all">All</button>
          <button class="filter-btn" data-category="vegetables">Vegetables</button>
          <button class="filter-btn" data-category="grains">Grains</button>
          <button class="filter-btn" data-category="poultry">Poultry</button>
        </div>
<div class="products-grid" id="cardsContainer">
          <!-- Cards will be rendered by main.js -->
        </div>
      </main>
    </div>
  </div>

  <!-- Profile Modal -->
  <div id="profileOverlay" class="modal-overlay">
    <div class="modal">
      <div class="modal-header">
        <div class="modal-title">My profile</div>
        <button class="modal-close" onclick="closeProfileModal()">×</button>
      </div>

      <div class="modal-body">
        <div style="display:flex; align-items:center; gap:10px; margin-bottom:12px;">
          <div class="avatar" id="profileAvatar">{{ substr(Auth::user()->name ?? 'U', 0, 1) }}</div>
          <div style="flex:1;">
            <div style="display:flex; align-items:center; justify-content:space-between; gap:10px;">
              <div>
                <div style="font-weight:600; color:#2c3e50;" id="profileName">{{ Auth::user()->name ?? 'User name' }}</div>
                <div style="font-size:12px; color:#7f8c8d;" id="profileEmail">{{ Auth::user()->email ?? 'user@mail.com' }}</div>
              </div>
              <button class="modal-btn" id="profileEditBtn" onclick="enterProfileEditMode()" style="padding:8px 12px; border-radius:999px;">✏️ Edit</button>
            </div>
          </div>
        </div>

        <div id="profileRoleBadge" style="display:none; margin-left:46px; margin-top:-4px; width:fit-content; font-size:11px; padding:4px 10px; border-radius:999px; background:#f1f2f6; color:#2c3e50; font-weight:700; letter-spacing:.5px;"></div>

        <!-- View mode info -->
        <div id="profileInfo" style="margin-top:12px; font-size:13px;"></div>

        <!-- Edit mode form -->
        <div id="profileEditForm" style="display:none; margin-top:12px;">
          <div class="form-grid" style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
            <div>
              <label style="font-size:12px; color:#7f8c8d;">Phone</label>
              <input class="input" id="profilePhone" placeholder="e.g. 01000000000" />
            </div>
            <div>
              <label style="font-size:12px; color:#7f8c8d;">Company</label>
              <input class="input" id="profileCompany" placeholder="e.g. King Foods" />
            </div>
          </div>

          <div style="margin-top:10px;">
            <label style="font-size:12px; color:#7f8c8d;">Address</label>
            <input class="input" id="profileAddress" placeholder="e.g. Cairo, Egypt" />
          </div>

          <div style="margin-top:10px;">
            <label style="font-size:12px; color:#7f8c8d;">Bio</label>
            <textarea class="input" id="profileBio" rows="3" placeholder="Tell people about you..."></textarea>
          </div>

          <div style="margin-top:10px;">
            <label style="font-size:12px; color:#7f8c8d;">Profile image</label>
            <input class="input" type="file" id="profileAvatarInput" accept="image/*" />
            <div style="font-size:12px; color:#95a5a6; margin-top:6px;">Optional — choose an image to replace the avatar.</div>
          </div>
        </div>

        <!-- Stats -->
        <div id="profileDetails" style="margin-top:12px; font-size:13px;"></div>
      </div>

      <div class="modal-actions">
        <button class="modal-btn" id="profileCancelBtn" onclick="cancelProfileEdit()" style="display:none;">Cancel</button>
        <button class="modal-btn primary" id="profileSaveBtn" onclick="saveProfileEdits()" style="display:none;">Save</button>
        <button class="modal-btn primary" id="profileOkBtn" onclick="closeProfileModal()">OK</button>
      </div>
    </div>
  </div>

  <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
