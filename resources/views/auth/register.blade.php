<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Market Pro - Sign up</title>
  <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <script src="{{ asset('js/main.js') }}" defer></script>
</head>

<body class="signup-bg">

  <div id="signupPage" class="page-container active">
    <!-- Header with title and dark mode toggle -->
    <div
      style="position:absolute; top:20px; left:25px; right:25px; display:flex; justify-content:space-between; align-items:center; z-index:10;">
      <div style="font-size:16px; color:#888; font-weight:500; letter-spacing:0.5px;">Market Pro</div>
      <button onclick="toggleDarkMode()" style="background:none; border:none; font-size:18px; cursor:pointer;"
        title="Toggle Dark Mode">🌓</button>
    </div>

    <div class="page">
      <div class="logo">
        <span class="dots">•••</span>
        <span class="red">Market</span>
        <span>Pro</span>
      </div>

      <div class="content">
        <!-- Illustration Box -->
        <div class="illustration-box">
          <img src="{{ asset('images/signup-illustration.png') }}" alt="Market Pro" class="signup-illustration-img">
          <div class="scene">
            <div class="person-figure sitting">
              <div class="fig-head">
                <div class="fig-hair"></div>
              </div>
              <div class="fig-body">
                <div class="fig-arm left"></div>
                <div class="fig-arm right"></div>
              </div>
              <div class="fig-legs">
                <div class="fig-leg left"></div>
                <div class="fig-leg right"></div>
              </div>
            </div>

            <div class="machine">
              <div class="machine-screen">
                <div class="screen-avatar"></div>
                <div class="screen-line"></div>
                <div class="screen-line" style="width:40px"></div>
              </div>
              <div class="machine-buttons">
                <div class="machine-button"></div>
                <div class="machine-button"></div>
                <div class="machine-button"></div>
              </div>
              <div class="machine-slot"></div>
            </div>

            <div class="person-figure">
              <div class="fig-head">
                <div class="fig-hair"></div>
              </div>
              <div class="fig-body">
                <div class="fig-arm left"></div>
                <div class="fig-arm right"></div>
              </div>
              <div class="fig-legs">
                <div class="fig-leg left"></div>
                <div class="fig-leg right"></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Registration Form -->
        <div class="form-box">
          <h1>Sign up now</h1>
          <p>Fill in the form below to get instant access</p>

          <form id="signupFormAuth" action="{{ route('addUSER') }}" method="POST">
            @if ($errors->any())
              <div class="alert alert-danger"
                style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                <ul style="list-style: none; padding: 0; margin: 0;">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif
            @csrf

            <div class="signup-as" style="display:;">
              Sign up as:<br />
              <label>
              <input type="radio" name="type" value="user" checked />
                User
              </label>
              <label>
                <input type="radio" name="type" value="vendor"  />
                Vendor
              </label>
            </div>

            <div class="row">
              <div class="field" style="flex: 1;">
                <input id="name" name="name" type="text" placeholder="Name" required style="width: 100%;" />
              </div>
              <!-- Surname field removed as requested -->
            </div>

            <input id="signupEmail" name="email" type="email" placeholder="Email" required />
            <input id="signupPassword" name="password" type="password" placeholder="Password" required />
            <input id="confirmPassword" name="password_confirmation" type="password" placeholder="Confirm password"
              required />
            <input id="phoneNumber" name="phone" type="tel" placeholder="Phone number" />
            <!-- Added name="phone" just in case backend expects it, though not strictly in previous form -->

            <button type="submit" class="btn">Sign up</button>

            <div class="help-text">
              or<br />
              <a href="{{ route('login') }}">Log in here</a>
            </div>
          </form>
        </div>
      </div>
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
          <div style="flex:1;">
            <div style="display:flex; align-items:center; justify-content:space-between; gap:10px;">
              <div>
                <div style="font-weight:600; color:#2c3e50;" id="profileName">User name</div>
                <div style="font-size:12px; color:#7f8c8d;" id="profileEmail">user@mail.com</div>
              </div>
              <button class="modal-btn" id="profileEditBtn" onclick="enterProfileEditMode()"
                style="padding:8px 12px; border-radius:999px;">✏️ Edit</button>
            </div>
          </div>
        </div>

        <div id="profileRoleBadge"
          style="display:none; margin-left:46px; margin-top:-4px; width:fit-content; font-size:11px; padding:4px 10px; border-radius:999px; background:#f1f2f6; color:#2c3e50; font-weight:700; letter-spacing:.5px;">
        </div>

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
            <div style="font-size:12px; color:#95a5a6; margin-top:6px;">Optional — choose an image to replace the
              avatar.</div>
          </div>
        </div>

        <!-- Stats -->
        <div id="profileDetails" style="margin-top:12px; font-size:13px;"></div>
      </div>

      <div class="modal-actions">
        <button class="modal-btn" id="profileCancelBtn" onclick="cancelProfileEdit()"
          style="display:none;">Cancel</button>
        <button class="modal-btn primary" id="profileSaveBtn" onclick="saveProfileEdits()"
          style="display:none;">Save</button>
        <button class="modal-btn primary" id="profileOkBtn" onclick="closeProfileModal()">OK</button>
      </div>
    </div>
  </div>

</body>

</html>
</body>

</html>