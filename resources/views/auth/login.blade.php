<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>IW Parking - Login</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

  <div id="loginPage" class="page-container active">
    <div class="page-title">Login</div>

    <div class="page">
      <div class="logo">
        <span class="dots">•••</span>
        <span class="red">IW</span>
        <span>Parking</span>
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
                Lorem ipsum dolor sit amet,<br/>consectetur adipiscing elit.
              </div>
              <div class="phone-field"></div>
              <div class="phone-field"></div>
              <div class="phone-forgot">forgot password?</div>
              <div class="phone-btn"></div>
            </div>
          </div>
        </div>

        <div class="form-box">
          <h1>Login to our app</h1>
          <p>Enter username and password</p>

          <form id="loginForm" action="{{ route('login.user') }}" method="POST">
            @csrf
            <label for="email">E-mail</label>
            <input name='email' id="email" type="email" autocomplete="email" />
            <div id="emailError" class="error-message"></div>

            <label for="password">Password</label>
            <input name='password' id="password" type="password" autocomplete="current-password" />
            <div id="passwordError" class="error-message"></div>

            <div class="help-text" style="text-align:right; margin-top:-6px; margin-bottom:10px;">
              <a onclick="openForgotModal()" style="font-size:13px;">Forgot password?</a>
            </div>

            <button type="submit" class="btn">Log in</button>

            <div class="help-text">
              Don't have an account?
              <a href="{{ route('register') }}">Sign up here</a>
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

  <script src="main.js"></script>
</body>
</html>
