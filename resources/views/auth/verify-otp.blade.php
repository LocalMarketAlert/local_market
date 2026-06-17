<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Market Pro - Verify OTP</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <script src="{{ asset('js/main.js') }}" defer></script>
</head>

<body class="signup-bg">

  <div id="verifyOtpPage" class="page-container active">
    <!-- Header with title and dark mode toggle -->
    <div style="position:absolute; top:20px; left:25px; right:25px; display:flex; justify-content:space-between; align-items:center; z-index:10;">
      <div style="font-size:16px; color:#888; font-weight:500; letter-spacing:0.5px;">Market Pro</div>
      <button onclick="toggleDarkMode()" style="background:none; border:none; font-size:18px; cursor:pointer;" title="Toggle Dark Mode">🌓</button>
    </div>

    <div class="page">
      <div class="logo">
        <span class="dots">•••</span>
        <span class="red">Market</span>
        <span>Pro</span>
      </div>

      <div class="content">
        <!-- Verification Form -->
        <div class="form-box" style="max-width: 480px; margin: 0 auto;">
          <h1>Verify your Email</h1>
          <p>Please enter the 6-digit code sent to your email address.</p>

          <form action="{{ url('/verify-otp') }}" method="POST">
            @if ($errors->any())
              <div class="alert alert-danger" style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                <ul style="list-style: none; padding: 0; margin: 0;">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif
            @if (session('success'))
              <div class="alert alert-success" style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                {{ session('success') }}
              </div>
            @endif
            @csrf

            <input type="hidden" name="email" value="{{ request('email', $email ?? '') }}" />
            
            <div style="margin-bottom: 18px;">
              <label for="otp" style="font-weight: 600; font-size: 14px; margin-bottom: 8px; display: block;">Verification Code (OTP)</label>
              <input id="otp" name="otp" type="text" maxlength="6" placeholder="123456" required style="text-align: center; letter-spacing: 4px; font-size: 20px; font-weight: 700;" />
            </div>

            <button type="submit" class="btn">Verify & Activate</button>

            <div class="help-text">
              or<br />
              <a href="{{ route('signup') }}">Register again</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
