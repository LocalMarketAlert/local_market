// Login validation + redirect to home.html
const loginForm = document.getElementById('loginForm');
if (loginForm) {
  loginForm.addEventListener('submit', function(e) {
    e.preventDefault();
    const emailInput = document.getElementById('email');
    const passInput = document.getElementById('password');
    const emailError = document.getElementById('emailError');
    const passwordError = document.getElementById('passwordError');

    const email = emailInput.value.trim();
    const password = passInput.value.trim();
    let isValid = true;

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!email) {
      emailError.textContent = 'Email is required';
      emailError.classList.add('show');
      emailInput.classList.add('error');
      isValid = false;
    } else if (!emailRegex.test(email)) {
      emailError.textContent = 'Please enter a valid email';
      emailError.classList.add('show');
      emailInput.classList.add('error');
      isValid = false;
    } else {
      emailError.classList.remove('show');
      emailInput.classList.remove('error');
    }

    if (!password) {
      passwordError.textContent = 'Password is required';
      passwordError.classList.add('show');
      passInput.classList.add('error');
      isValid = false;
    } else if (password.length < 6) {
      passwordError.textContent = 'Password must be at least 6 characters';
      passwordError.classList.add('show');
      passInput.classList.add('error');
      isValid = false;
    } else {
      passwordError.classList.remove('show');
      passInput.classList.remove('error');
    }

    if (isValid) {
      localStorage.setItem('userEmail', email);
      localStorage.setItem('userName', email.split('@')[0]);
      localStorage.setItem('isLoggedIn', 'true');
      window.location.href = 'home.html';
    }
  });
}

// Signup
const signupForm = document.getElementById('signupForm');
if (signupForm) {
  signupForm.addEventListener('submit', function(e) {
    e.preventDefault();
    const name = document.getElementById('name').value.trim();
    const surname = document.getElementById('surname').value.trim();
    const email = document.getElementById('signupEmail').value.trim();
    const password = document.getElementById('signupPassword').value.trim();
    const confirmPassword = document.getElementById('confirmPassword').value.trim();

    document.querySelectorAll('#signupForm input').forEach(inp => inp.classList.remove('error'));

    let errors = [];
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    const addError = (id,msg)=>{
      document.getElementById(id).classList.add('error');
      errors.push(msg);
    };

    if (!name) addError('name','Please enter your name');
    if (!surname) addError('surname','Please enter your surname');

    if (!email) addError('signupEmail','Email is required');
    else if (!emailRegex.test(email)) addError('signupEmail','Please enter a valid email');

    if (!password) addError('signupPassword','Password is required');
    else if (password.length < 6) addError('signupPassword','Password must be at least 6 characters');

    if (!confirmPassword) addError('confirmPassword','Please confirm your password');
    else if (password !== confirmPassword) addError('confirmPassword','Passwords do not match');

    if (errors.length > 0) {
      alert(errors.join('\n'));
      return;
    }

    localStorage.setItem('userName', name + ' ' + surname);
    localStorage.setItem('userEmail', email);
    localStorage.setItem('isLoggedIn', 'true');
    window.location.href = 'home.html';
  });
}

// Home page logic
function updateUserInfo() {
  const nameEl = document.getElementById('userName');
  const emailEl = document.getElementById('userEmail');
  const avatarEl = document.getElementById('userAvatar');

  if (!nameEl || !emailEl || !avatarEl) return;

  const userName = localStorage.getItem('userName') || 'Jane Doe';
  const userEmail = localStorage.getItem('userEmail') || 'jane@iwparking.com';

  nameEl.textContent = userName;
  emailEl.textContent = userEmail;
  avatarEl.textContent = userName.charAt(0).toUpperCase();
}

if (document.getElementById('homePage')) {
  const isLoggedIn = localStorage.getItem('isLoggedIn');
  if (!isLoggedIn) {
    window.location.href = 'login.html';
  } else {
    updateUserInfo();
  }
}

// Logout
const logoutBtn = document.getElementById('logoutBtn');
if (logoutBtn) {
  logoutBtn.addEventListener('click', function() {
    localStorage.clear();
    window.location.href = 'login.html';
  });
}

// Favorites / Commodities tabs
const menuCommodities = document.getElementById('menuCommodities');
const menuFavorites = document.getElementById('menuFavorites');
const sectionTitle = document.getElementById('sectionTitle');
const cardsContainer = document.getElementById('cardsContainer');

if (menuCommodities && menuFavorites) {
  menuCommodities.addEventListener('click', function(){
    menuCommodities.classList.add('active');
    menuFavorites.classList.remove('active');
    sectionTitle.textContent = 'Commoditis';
    cardsContainer.innerHTML = `
      <div class="card"></div>
      <div class="card"></div>
      <div class="card"></div>
    `;
  });

  menuFavorites.addEventListener('click', function(){
    menuFavorites.classList.add('active');
    menuCommodities.classList.remove('active');
    sectionTitle.textContent = 'Favorites';
    cardsContainer.innerHTML = `
      <div class="card"></div>
      <div class="card"></div>
    `;
  });
}

// Forgot password modal
function openForgotModal(){
  const overlay = document.getElementById('forgotOverlay');
  if (!overlay) return;
  overlay.classList.add('show');
  const emailInput = document.getElementById('forgotEmail');
  const loginEmail = document.getElementById('email') ? document.getElementById('email').value.trim() : '';
  if (emailInput){
    emailInput.value = loginEmail;
    emailInput.focus();
  }
}
function closeForgotModal(){
  const overlay = document.getElementById('forgotOverlay');
  if (overlay) overlay.classList.remove('show');
}
function sendReset(){
  const emailInput = document.getElementById('forgotEmail');
  if (!emailInput) return;
  const email = emailInput.value.trim();
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!email || !emailRegex.test(email)){
    alert('Please enter a valid e-mail to reset your password.');
    return;
  }
  alert('Reset link has been sent to: ' + email);
  closeForgotModal();
}

// Profile modal
const myProfileBtn = document.getElementById('myProfileBtn');
function openProfileModal(){
  const name = localStorage.getItem('userName') || 'User';
  const email = localStorage.getItem('userEmail') || 'user@mail.com';
  const nameEl = document.getElementById('profileName');
  const emailEl = document.getElementById('profileEmail');
  const avatarEl = document.getElementById('profileAvatar');
  if (nameEl) nameEl.textContent = name;
  if (emailEl) emailEl.textContent = email;
  if (avatarEl) avatarEl.textContent = name.charAt(0).toUpperCase();
  const overlay = document.getElementById('profileOverlay');
  if (overlay) overlay.classList.add('show');
}
function closeProfileModal(){
  const overlay = document.getElementById('profileOverlay');
  if (overlay) overlay.classList.remove('show');
}
if (myProfileBtn){
  myProfileBtn.addEventListener('click', openProfileModal);
}

// make some functions global for inline onclick
window.openForgotModal = openForgotModal;
window.closeForgotModal = closeForgotModal;
window.sendReset = sendReset;
window.closeProfileModal = closeProfileModal;
