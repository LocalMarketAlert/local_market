<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>IW Parking - Home</title>
      <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>
<body>

  <div id="homePage" class="page-container active">
    <div class="top-bar"></div>

    <div class="layout">
      <aside class="sidebar">
        <div class="logo">
          <span class="dots">•••</span>
          <span class="red">IW</span>
          <span>Parking</span>
        </div>

        <div class="menu-title">Home</div>
        <div>
          <div class="menu-item active" id="menuCommodities">
            <div class="icon-box"></div>
            <span>Commoditis</span>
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
              <input type="text" class="search-input" placeholder="Search Best Prices" />
            </div>
            <select class="city-select">
              <option>City</option>
              <option>Cairo</option>
              <option>Giza</option>
              <option>Alexandria</option>
            </select>
          </div>

          <div class="user-card">
            <div class="user-header">
              <div class="user-info">
                <div class="avatar" id="userAvatar">J</div>
                <div class="user-text">
                  <div class="name" id="userName">Jane Doe</div>
                  <div class="email" id="userEmail">jane@iwparking.com</div>
                </div>
              </div>
              <div class="arrow"></div>
            </div>

            <div class="user-links">
              <div class="user-link" id="myProfileBtn">
                <div class="user-link-icon"></div>
                <span>My Profile</span>
              </div>
              <div class="user-link" id="logoutBtn">
                <div class="user-link-icon"></div>
                <span>Logout</span>
              </div>
            </div>
          </div>
        </div>

        <div class="section-title" id="sectionTitle">Commoditis</div>

        <div class="cards" id="cardsContainer">
          <div class="card"></div>
          <div class="card"></div>
          <div class="card"></div>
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
          <div class="avatar" id="profileAvatar">U</div>
          <div>
            <div style="font-weight:600; color:#2c3e50;" id="profileName">User name</div>
            <div style="font-size:12px; color:#7f8c8d;" id="profileEmail">user@mail.com</div>
          </div>
        </div>
        <div style="font-size:13px; color:#7f8c8d;">
          This is a simple preview of your account information stored on this device.
        </div>
      </div>
      <div class="modal-actions">
        <button class="modal-btn primary" onclick="closeProfileModal()">OK</button>
      </div>
    </div>
  </div>

  <script src="main.js"></script>
</body>
</html>
