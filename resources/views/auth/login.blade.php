<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Market Pro - Login</title>
  <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body class="login-bg">

  <div id="loginPage" class="page-container active">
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
        <div class="illustration-container">
          <div class="person">
            <div class="person-head">
              <div class="person-hair"></div>
              <div class="person-face left"></div>
              <div class="person-face right"></div>
              <div class="person-smile"></div>
            </div>
            <div class="person-body">
              <div class="person-collar"></div>
              <div class="person-arm-left">
                <div class="person-hand-left"></div>
              </div>
              <div class="person-arm-right">
                <div class="person-hand-right"></div>
              </div>
            </div>
            <div class="person-legs">
              <div class="person-leg left"></div>
              <div class="person-leg right"></div>
              <div class="person-shoe left"></div>
              <div class="person-shoe right"></div>
            </div>
          </div>

          <div class="phone">
            <div class="phone-notch"></div>
            <div class="phone-content">
              <div class="phone-title">Sign In</div>
              <div class="phone-subtitle">
                Lorem ipsum dolor sit amet,<br />consectetur adipiscing elit.
              </div>
              <div class="phone-field"></div>
              <div class="phone-field"></div>
              <div class="phone-forgot">forgot password?</div>
              <div class="phone-btn"></div>
            </div>
          </div>
        </div>

        <div class="form-box">
          <h1>Login to our Web</h1>
          <p>Enter username and password</p>

          <form id="loginFormAuth" action="{{ route('login.user') }}" method="POST">
            @csrf

            @if($errors->any())
              <div
                style="background-color: #fceceb; color: #e74c3c; padding: 12px; border-radius: 12px; margin-bottom: 20px; font-size: 14px; border: 1px solid #f9d8d6; display: flex; align-items: center; gap: 8px;">
                <svg class="icon" viewBox="0 0 24 24" style="width:20px; height:20px; flex-shrink:0;">
                  <circle cx="12" cy="12" r="10"></circle>
                  <line x1="12" y1="8" x2="12" y2="12"></line>
                  <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <span>
                  @foreach ($errors->all() as $error)
                    {{ $error }}<br>
                  @endforeach
                </span>
              </div>
            @endif

            <label for="email">E-mail or Username</label>
            <input id="email" name="email" type="text" placeholder="Enter email or username" autocomplete="username" />
            <div id="emailError" class="error-message"></div>

            <label for="password">Password</label>
            <div style="position: relative;">
              <input id="password" name="password" type="password" placeholder="Enter password" autocomplete="current-password" style="width: 100%; padding-right: 40px; box-sizing: border-box;" />
              <button type="button" onclick="togglePasswordVisibility('password', this)" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #888; padding: 0; display: flex; align-items: center; justify-content: center;">
                <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                  <circle cx="12" cy="12" r="3"></circle>
                </svg>
              </button>
            </div>
            <div id="passwordError" class="error-message"></div>

            <div class="help-text" style="text-align:right; margin-top:-6px; margin-bottom:10px;">
              <a href="{{ route('password.request') }}" style="font-size:13px;">Forgot password?</a>
            </div>

            <button type="submit" class="btn">Log in</button>

            <div class="help-text">
              Don't have an account?
              <a href="{{ route('signup') }}">Sign up here</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Forgot Password Modal -->
  <div id="forgotOverlay" class="modal-overlay">
    <div class="modal">
      <div class="modal-header">
        <div class="modal-title">Reset password</div>
        <button class="modal-close" onclick="closeForgotModal()">×</button>
      </div>
      <div class="modal-body">
        Enter your e-mail and we will send you a link to reset your password.
        <input id="forgotEmail" type="email" placeholder="Your e-mail" />
      </div>
      <div class="modal-actions">
        <button class="modal-btn secondary" onclick="closeForgotModal()">Cancel</button>
        <button class="modal-btn primary" onclick="sendReset()">Send link</button>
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


  <script src="{{ asset('js/main.js') }}"></script>
  <script>
    function togglePasswordVisibility(inputId, btn) {
      const input = document.getElementById(inputId);
      if (input.type === 'password') {
        input.type = 'text';
        btn.innerHTML = `<svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>`;
      } else {
        input.type = 'password';
        btn.innerHTML = `<svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>`;
      }
    }
  </script>
</body>

</html>