/**
 * Market Pro - Frontend Only (LocalStorage) - STABLE REFACTOR (Vanilla JS)
 * Replacement for old main.js
 * ---------------------------------------------------------
 * Fixes:
 * - Guards DOM per-page (no crashes if an element doesn't exist)
 * - Stable product IDs (favorites/alerts won't break after delete/sort)
 * - Automatic migration from old data formats
 * - Clean role routing (user/vendor/admin)
 * - Keeps all HTML onclick() hooks working (global functions still exist)
 */

(function () {
  'use strict';

  // ================================
  // Storage + Helpers
  // ================================
  const LS_KEYS = {
    users: 'users',
    currentUser: 'currentUser',   // {id,name,email,role}
    products: 'products',         // [{id,...}]
    favorites: 'favorites',       // [productId]
    priceAlarms: 'priceAlarms',   // [{productId,targetPrice,createdAt}]
    bookings: 'bookings',       // [{id,productId,vendorId,buyerId,price,createdAt}]
    subscriptions: 'subscriptions', // [{id,email,types:{news,alerts,offers},categories:[...],createdAt}]
    reviews: 'reviews',         // [{id,productId,userId,userName,rating,comment,createdAt}]
    darkMode: 'darkMode'
  };

  const CATEGORIES = ['grains', 'poultry', 'vegetables'];

  const $ = (sel) => document.querySelector(sel);
  const $$ = (sel) => Array.from(document.querySelectorAll(sel));

  function safeJSONParse(str, fallback) {
    try { return JSON.parse(str); } catch { return fallback; }
  }
  function lsGet(key, fallback) {
    const raw = localStorage.getItem(key);
    if (raw === null || raw === undefined || raw === '') return fallback;
    return safeJSONParse(raw, fallback);
  }
  function lsSet(key, value) {
    localStorage.setItem(key, JSON.stringify(value));
  }

  function uid() {
    if (window.crypto && crypto.randomUUID) return crypto.randomUUID();
    return 'id_' + Date.now().toString(36) + '_' + Math.random().toString(36).slice(2, 10);
  }
  function isEmail(v) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(String(v || '').trim());
  }
  function normalizeCategory(cat) {
    const c = String(cat || '').trim().toLowerCase();
    if (!c) return '';
    if (CATEGORIES.includes(c)) return c;
    return c;
  }
  function categoryLabel(cat) {
    const c = normalizeCategory(cat);
    if (c === 'grains') return 'Grains (الحبوب)';
    if (c === 'poultry') return 'Poultry (الدواجن)';
    if (c === 'vegetables') return 'Vegetables (الخضراوات)';
    return cat || '';
  }
  function fmtEGP(n) {
    const num = Number(n);
    if (Number.isFinite(num)) return `${num} EGP`;
    return `${n} EGP`;
  }
  function escapeHtml(s) {
    return String(s ?? '')
      .replaceAll('&', '&amp;')
      .replaceAll('<', '&lt;')
      .replaceAll('>', '&gt;')
      .replaceAll('"', '&quot;')
      .replaceAll("'", '&#039;');
  }


  function escapeAttr(s) {
    return escapeHtml(s);
  }

  function toast(message, type = 'success') {
    const existing = $('.toast-refactor');
    if (existing) existing.remove();

    const el = document.createElement('div');
    el.className = 'toast-refactor';
    el.textContent = message;

    Object.assign(el.style, {
      position: 'fixed',
      right: '18px',
      bottom: '18px',
      zIndex: 9999,
      padding: '12px 14px',
      borderRadius: '12px',
      background: type === 'error' ? '#e74c3c' : (type === 'info' ? '#3498db' : '#2ecc71'),
      color: '#fff',
      fontSize: '14px',
      boxShadow: '0 10px 20px rgba(0,0,0,0.15)',
      maxWidth: '85vw'
    });

    document.body.appendChild(el);
    setTimeout(() => el.remove(), 2600);
  }

  // ================================
  // Newsletter / "Live News" Subscription (Demo - LocalStorage)
  // ================================
  function getSubscriptions() {
    const subs = lsGet(LS_KEYS.subscriptions, []);
    return Array.isArray(subs) ? subs : [];
  }

  function findSubscriptionByEmail(email) {
    const e = String(email || '').trim().toLowerCase();
    if (!e) return null;
    return getSubscriptions().find(s => String(s?.email || '').toLowerCase() === e) || null;
  }

  function upsertSubscription(payload) {
    const subs = getSubscriptions();
    const email = String(payload?.email || '').trim().toLowerCase();
    if (!isEmail(email)) return { ok: false, error: 'Please enter a valid email' };

    const types = payload?.types || {};
    const hasAnyType = !!(types.news || types.alerts || types.offers);
    if (!hasAnyType) return { ok: false, error: 'Please select at least one update type' };

    const categories = Array.isArray(payload?.categories) ? payload.categories : [];
    const normalizedCats = categories.map(normalizeCategory).filter(Boolean);

    const idx = subs.findIndex(s => String(s?.email || '').toLowerCase() === email);
    const item = {
      id: idx >= 0 ? subs[idx].id : uid(),
      email,
      types: { news: !!types.news, alerts: !!types.alerts, offers: !!types.offers },
      categories: normalizedCats.length ? normalizedCats : ['vegetables', 'grains', 'poultry'],
      updatedAt: new Date().toISOString(),
      createdAt: idx >= 0 ? (subs[idx].createdAt || new Date().toISOString()) : new Date().toISOString()
    };

    if (idx >= 0) subs[idx] = item;
    else subs.push(item);
    lsSet(LS_KEYS.subscriptions, subs);
    return { ok: true, item };
  }

  function removeSubscription(email) {
    const e = String(email || '').trim().toLowerCase();
    if (!e) return false;
    const subs = getSubscriptions().filter(s => String(s?.email || '').toLowerCase() !== e);
    lsSet(LS_KEYS.subscriptions, subs);
    return true;
  }

  function renderSubscriptionStatus() {
    // Optional UI elements on landing page
    const user = getCurrentUser();
    const email = (user?.email || $('#subscribeEmail')?.value || '').trim().toLowerCase();
    const statusEl = document.getElementById('subscribeStatus');
    if (!statusEl) return;

    if (!email) {
      statusEl.innerHTML = '';
      return;
    }
    const sub = findSubscriptionByEmail(email);
    if (!sub) {
      statusEl.innerHTML = '';
      return;
    }

    const chips = [];
    if (sub.types?.news) chips.push('Market news');
    if (sub.types?.offers) chips.push('Vendor offers');
    if (sub.types?.alerts) chips.push('Price alerts');

    statusEl.innerHTML = `
      <div class="subscribe-status">
        <div>
          <div class="subscribe-status-title">You're subscribed ✅</div>
          <div class="subscribe-status-sub">${escapeHtml(email)} • ${escapeHtml(chips.join(' · '))}</div>
        </div>
        <button type="button" class="subscribe-unsub" id="unsubscribeBtn">Unsubscribe</button>
      </div>
    `;

    const unsubBtn = document.getElementById('unsubscribeBtn');
    if (unsubBtn) {
      unsubBtn.addEventListener('click', () => {
        removeSubscription(email);
        toast('Unsubscribed', 'info');
        renderSubscriptionStatus();
      });
    }
  }

  function initSubscriptionSection() {
    const form = document.getElementById('subscribeForm');
    if (!form) return;

    // Prefill email if logged in
    const user = getCurrentUser();
    const emailIn = document.getElementById('subscribeEmail');
    if (emailIn && user?.email) emailIn.value = user.email;

    // Live status
    if (emailIn) emailIn.addEventListener('input', () => renderSubscriptionStatus());
    renderSubscriptionStatus();

    form.addEventListener('submit', (e) => {
      e.preventDefault();

      const email = (document.getElementById('subscribeEmail')?.value || '').trim().toLowerCase();
      const types = {
        news: !!document.getElementById('subTypeNews')?.checked,
        offers: !!document.getElementById('subTypeOffers')?.checked,
        alerts: !!document.getElementById('subTypeAlerts')?.checked,
      };
      const categories = $$('input[name="subCats"]:checked').map(x => x.value);

      const res = upsertSubscription({ email, types, categories });
      if (!res.ok) return toast(res.error || 'Could not subscribe', 'error');

      toast('Subscribed ✅ (Demo)', 'success');
      renderSubscriptionStatus();
      form.reset();
      // Keep email for convenience
      if (emailIn) emailIn.value = email;
    });
  }

  // ================================
  // Auth / Session
  // ================================
  function ensureDefaultAdmin() {
    const users = lsGet(LS_KEYS.users, []);
    const safe = Array.isArray(users) ? users : [];

    const hasLegacy = safe.some(u => String(u?.email || '').toLowerCase() === 'admin');
    const hasEmailAdmin = safe.some(u => String(u?.email || '').toLowerCase() === 'admin@marketpro.com');

    const next = safe.slice();

    // Legacy admin to match your old login (Admin / Admin)
    if (!hasLegacy) {
      next.push({
        id: 'admin_legacy',
        name: 'Admin',
        email: 'Admin',
        password: 'Admin',
        role: 'admin',
        createdAt: new Date().toISOString()
      });
    }

    // Safer admin (admin@marketpro.com / admin123)
    if (!hasEmailAdmin) {
      next.push({
        id: 'admin_1',
        name: 'Administrator',
        email: 'admin@marketpro.com',
        password: 'admin123',
        role: 'admin',
        createdAt: new Date().toISOString()
      });
    }

    lsSet(LS_KEYS.users, next);
  }

  function getCurrentUser() {
    return lsGet(LS_KEYS.currentUser, null);
  }

  function getAllUsers() {
    const u = lsGet(LS_KEYS.users, []);
    return Array.isArray(u) ? u : [];
  }

  function isVendorActive(vendorId) {
    if (!vendorId) return true;
    const u = getAllUsers().find(x => x?.id === vendorId);
    if (!u) return true;
    if (normRole(u.role) !== 'vendor') return true;
    return u.active !== false;
  }

  function normRole(role) {
    return String(role || '').trim().toLowerCase();
  }

  function isVendorLike(role) {
    const r = normRole(role);
    return r === 'vendor' || r === 'seller' || r === 'vendoraccount';
  }
  function setCurrentUser(user) {
    if (!user) localStorage.removeItem(LS_KEYS.currentUser);
    else lsSet(LS_KEYS.currentUser, user);
  }

  function requireAuth(allowedRoles) {
    const user = getCurrentUser();
    if (!user) {
      window.location.href = '/login';
      return null;
    }
    if (Array.isArray(allowedRoles) && allowedRoles.length > 0 && !allowedRoles.map(normRole).includes(normRole(user.role))) {
      // redirect by role
      if (user.role === 'admin') window.location.href = '/dashboard';
      else window.location.href = '/dashboard';
      return null;
    }
    return user;
  }

  function logout() {
    setCurrentUser(null);
    toast('Logged out', 'info');
    setTimeout(() => (window.location.href = '/login'), 250);
  }

  // ================================
  // Migrations (IMPORTANT)
  // ================================
  function migrateProductsToIds() {
    const products = lsGet(LS_KEYS.products, []);
    if (!Array.isArray(products)) {
      lsSet(LS_KEYS.products, []);
      return [];
    }
    let changed = false;
    const next = products.map(p => {
      if (!p || typeof p !== 'object') return p;
      const n = { ...p };
      if (!n.id) { n.id = uid(); changed = true; }
      if (!n.addedAt) { n.addedAt = new Date().toISOString(); changed = true; }
      n.category = normalizeCategory(n.category);
      if (n.price !== undefined) n.price = Number(n.price);
      return n;
    });
    if (changed) lsSet(LS_KEYS.products, next);
    return next;
  }

  function migrateFavoritesToIds(products) {
    const fav = lsGet(LS_KEYS.favorites, []);
    if (!Array.isArray(fav)) {
      lsSet(LS_KEYS.favorites, []);
      return [];
    }
    const looksOld = fav.some(x => typeof x === 'number');
    if (!looksOld) return fav.filter(x => typeof x === 'string');

    const mapped = fav.map(idx => products[idx]?.id).filter(Boolean);
    lsSet(LS_KEYS.favorites, Array.from(new Set(mapped)));
    return mapped;
  }

  function migrateAlarmsToIds(products) {
    const alarms = lsGet(LS_KEYS.priceAlarms, []);
    if (!Array.isArray(alarms)) {
      lsSet(LS_KEYS.priceAlarms, []);
      return [];
    }
    const looksOld = alarms.some(a => a && typeof a === 'object' && 'productIndex' in a);
    if (!looksOld) return alarms.filter(a => a && typeof a === 'object' && typeof a.productId === 'string');

    const mapped = alarms.map(a => {
      const p = products[a.productIndex];
      if (!p) return null;
      return {
        productId: p.id,
        targetPrice: Number(a.targetPrice),
        createdAt: a.createdAt || new Date().toISOString()
      };
    }).filter(Boolean);

    lsSet(LS_KEYS.priceAlarms, mapped);
    return mapped;
  }

  function runMigrations() {
    ensureDefaultAdmin();
    const products = migrateProductsToIds();
    migrateFavoritesToIds(products);
    migrateAlarmsToIds(products);
    // dark mode key stays as stored

    // Legacy session migration (old project keys)
    const legacyLogged = localStorage.getItem('isLoggedIn');
    const cur = lsGet(LS_KEYS.currentUser, null);
    if (!cur && legacyLogged) {
      const legacyRole = localStorage.getItem('userRole') || 'user';
      const legacyName = localStorage.getItem('userName') || 'User';
      const legacyEmail = localStorage.getItem('userEmail') || (legacyName.includes('@') ? legacyName : '');
      setCurrentUser({ id: uid(), name: legacyName, email: legacyEmail, role: normRole(legacyRole) });
    }
    return products;
  }

  // ================================
  // Dark Mode (used in products.html menu)
  // ================================
  function applyDarkModeFromStorage() {
    const enabled = !!lsGet(LS_KEYS.darkMode, false);
    document.body.classList.toggle('dark-mode', enabled);
  }
  function toggleDarkMode() {
    const enabled = !document.body.classList.contains('dark-mode');
    document.body.classList.toggle('dark-mode', enabled);
    lsSet(LS_KEYS.darkMode, enabled);
    toast(enabled ? 'Dark mode on 🌙' : 'Dark mode off ☀️', 'info');
  }

  // ================================
  // Expose minimal globals for onclick
  // ================================
  window.openForgotModal = function () { console.log('Forgot modal not implemented in Laravel version'); };
  window.closeForgotModal = function () { };
  window.sendReset = function () { };

  // Profile Modal Functions
  window.openProfileModal = function () {
    const overlay = document.getElementById('profileOverlay');
    if (overlay) overlay.classList.add('show');
  };

  window.closeProfileModal = function () {
    const overlay = document.getElementById('profileOverlay');
    if (overlay) overlay.classList.remove('show');
    cancelProfileEdit();
  };

  window.enterProfileEditMode = function () {
    document.getElementById('profileInfo').style.display = 'none';
    document.getElementById('profileEditForm').style.display = 'block';

    document.getElementById('profileEditBtn').style.display = 'none';
    document.getElementById('profileCancelBtn').style.display = 'inline-block';
    document.getElementById('profileSaveBtn').style.display = 'inline-block';
    document.getElementById('profileOkBtn').style.display = 'none';
  };

  window.cancelProfileEdit = function () {
    document.getElementById('profileInfo').style.display = 'block';
    document.getElementById('profileEditForm').style.display = 'none';

    document.getElementById('profileEditBtn').style.display = 'inline-block';
    document.getElementById('profileCancelBtn').style.display = 'none';
    document.getElementById('profileSaveBtn').style.display = 'none';
    document.getElementById('profileOkBtn').style.display = 'inline-block';
  };

  window.saveProfileEdits = function () {
    const form = document.getElementById('profileEditForm');
    const formData = new FormData(form);

    fetch(form.action, {
      method: 'POST',
      body: formData,
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value
      }
    })
    .then(async response => {
      const data = await response.json();
      if (response.ok && data.success) {
        location.reload(); 
      } else {
        const errorMsg = data.message || 'Update failed';
        alert(errorMsg);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('An error occurred. Please check your connection.');
    });
  };

  window.toggleDarkMode = toggleDarkMode;
  window.toast = toast;

  // ================================
  // Boot
  // ================================
  function boot() {
    runMigrations();
    applyDarkModeFromStorage();
    initSubscriptionSection();
  }

  document.addEventListener('DOMContentLoaded', boot);

})();
