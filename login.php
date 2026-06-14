<?php

session_start();

// If already logged in, redirect to profile
if (isset($_SESSION['user'])) {
    $redirect = $_SESSION['user']['role'] === 'admin' ? 'admin.php' : 'profile.php';
    header('Location: ' . $redirect);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login — Athlex</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="style.css"/>
  <style>
    .auth-page {
      min-height: calc(100vh - 120px);
      display: flex; align-items: center; justify-content: center;
      padding: 40px 20px; background: var(--bg2);
      background-image: url("public/James.jpg");
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
    }
    .auth-card {
      background: var(--card); border: 1.5px solid var(--border);
      border-radius: var(--radius-lg); box-shadow: var(--shadow-xl);
      width: 100%; max-width: 460px; overflow: hidden;
    }
    .auth-tabs { display: flex; border-bottom: 2px solid var(--border); }
    .auth-tab {
      flex: 1; padding: 18px; text-align: center;
      font-family: var(--font-display); font-weight: 700; font-size: 16px;
      text-transform: uppercase; letter-spacing: 0.06em;
      color: var(--text-muted); cursor: pointer;
      border-bottom: 2px solid transparent; margin-bottom: -2px;
      transition: color 0.2s; background: none; border-top: none; border-left: none; border-right: none;
    }
    .auth-tab.active { color: var(--accent); border-bottom-color: var(--accent); }
    .auth-body { padding: 36px; }
    .auth-form { display: none; }
    .auth-form.active { display: block; }
    .auth-title { font-family: var(--font-display); font-weight: 900; font-size: 28px; text-transform: uppercase; color: var(--text); margin-bottom: 6px; }
    .auth-sub { font-size: 14px; color: var(--text-muted); margin-bottom: 28px; line-height: 1.5; }
    .auth-divider { display: flex; align-items: center; gap: 12px; margin: 20px 0; }
    .auth-divider::before, .auth-divider::after { content: ''; flex: 1; height: 1px; background: var(--border); }
    .auth-divider span { font-size: 12px; color: var(--text-muted); white-space: nowrap; }
    .error-msg { background: var(--red-light,#fff1f1); color: var(--red,#e53e3e); border-radius: 8px; padding: 12px 14px; font-size: 14px; margin-bottom: 16px; display: none; }
    .success-msg { background: #f0fff4; color: #276749; border-radius: 8px; padding: 12px 14px; font-size: 14px; margin-bottom: 16px; display: none; }
    .spinner { display: inline-block; width: 16px; height: 16px; border: 2px solid rgba(255,255,255,0.4); border-top-color: #fff; border-radius: 50%; animation: spin 0.7s linear infinite; vertical-align: middle; margin-right: 6px; }
    @keyframes spin { to { transform: rotate(360deg); } }
    .php-badge { display: inline-block; background: #8892be; color: #fff; font-size: 10px; font-weight: 700; padding: 2px 7px; border-radius: 4px; vertical-align: middle; margin-left: 8px; letter-spacing: 0.05em; }
  </style>
</head>
<body>
<div id="navWrapper"></div>

<div class="auth-page">
  <div class="auth-card">
    <div class="auth-tabs">
      <button class="auth-tab active" onclick="switchTab('login')">Login</button>
      <button class="auth-tab" onclick="switchTab('register')">Sign Up</button>
    </div>
    <div class="auth-body">

      <!--LOGIN FORM-->
      <div class="auth-form active" id="loginForm">
        <h2 class="auth-title">Welcome Back</h2>
        <p class="auth-sub">Sign in securely with your account.</p>

        <div class="error-msg"   id="loginError"></div>
        <div class="success-msg" id="loginSuccess"></div>

        <div class="form-group">
          <label class="form-label">Email Address</label>
          <input class="form-input" type="email" id="loginEmail" placeholder="you@example.com" autocomplete="email"/>
        </div>
        <div class="form-group">
          <label class="form-label">Password</label>
          <input class="form-input" type="password" id="loginPassword" placeholder="Your password" autocomplete="current-password"
                 onkeydown="if(event.key==='Enter') doLogin()"/>
        </div>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
          <label style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--text-muted);cursor:pointer;">
            <input type="checkbox" style="accent-color:var(--accent);"/> Remember me
          </label>
          <a href="#" style="font-size:13px;color:var(--accent);">Forgot password?</a>
        </div>
        <button class="btn btn-primary btn-full btn-lg" id="loginBtn" onclick="doLogin()">Sign In →</button>
        <div class="auth-divider"><span>or</span></div>
        <button class="btn btn-ghost btn-full" onclick="guestCheckout()">Continue as Guest</button>
      </div>

      <!--REGISTER FORM  -->
      <div class="auth-form" id="registerForm">
        <h2 class="auth-title">Create Account</h2>
        <p class="auth-sub">Join Athlex and enjoy a personalised shopping experience.</p>

        <div class="error-msg"   id="registerError"></div>
        <div class="success-msg" id="registerSuccess"></div>

        <div class="form-group">
          <label class="form-label">Full Name</label>
          <input class="form-input" type="text" id="regName" placeholder="John Doe" autocomplete="name"/>
        </div>
        <div class="form-group">
          <label class="form-label">Email Address</label>
          <input class="form-input" type="email" id="regEmail" placeholder="you@example.com" autocomplete="email"/>
        </div>
        <div class="form-group">
          <label class="form-label">Password</label>
          <input class="form-input" type="password" id="regPassword" placeholder="Min 6 characters" autocomplete="new-password"/>
        </div>
        <div class="form-group">
          <label class="form-label">Confirm Password</label>
          <input class="form-input" type="password" id="regConfirm" placeholder="Repeat password" autocomplete="new-password"
                 onkeydown="if(event.key==='Enter') doRegister()"/>
        </div>
        <label style="display:flex;align-items:flex-start;gap:10px;font-size:13px;color:var(--text-muted);margin-bottom:20px;cursor:pointer;">
          <input type="checkbox" id="agreeTerms" style="accent-color:var(--accent);margin-top:2px;flex-shrink:0;"/>
          I agree to the <a href="policies.html" style="color:var(--accent);">Terms & Conditions</a>
        </label>
        <button class="btn btn-primary btn-full btn-lg" id="registerBtn" onclick="doRegister()">Create Account →</button>
      </div>

    </div>
  </div>
</div>

<script src="app.js"></script>
<script src="navbar.js"></script>
<script>

  function switchTab(tab) {
    document.querySelectorAll('.auth-tab').forEach((t, i) =>
      t.classList.toggle('active', (tab==='login' && i===0) || (tab==='register' && i===1)));
    document.getElementById('loginForm').classList.toggle('active',    tab === 'login');
    document.getElementById('registerForm').classList.toggle('active', tab === 'register');
  }


  function showMsg(elId, msg, type = 'error') {
    const el = document.getElementById(elId);
    el.textContent = msg;
    el.style.display = 'block';
    el.className = type === 'success' ? 'success-msg' : 'error-msg';
  }
  function hideMsg(elId) { document.getElementById(elId).style.display = 'none'; }

  // Login 
  async function doLogin() {
    const email = document.getElementById('loginEmail').value.trim();
    const pass  = document.getElementById('loginPassword').value;
    const btn   = document.getElementById('loginBtn');
    hideMsg('loginError'); hideMsg('loginSuccess');

    if (!email || !pass) { showMsg('loginError', 'Please fill in all fields.'); return; }

    btn.innerHTML = '<span class="spinner"></span>Signing in…';
    btn.disabled = true;

    try {
      const res  = await fetch('php/auth.php?action=login', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email, password: pass })
      });
      const data = await res.json();

      if (data.success) {
        showMsg('loginSuccess', `Welcome back, ${data.user.name.split(' ')[0]}! Redirecting…`, 'success');
        const redirect = new URLSearchParams(location.search).get('redirect')
                         || (data.user.role === 'admin' ? 'admin.php' : 'profile.php');
        setTimeout(() => window.location.href = redirect, 900);
      } else {
        showMsg('loginError', data.error || 'Login failed.');
      }
    } catch (e) {
      showMsg('loginError', 'Network error. Please try again.');
    } finally {
      btn.innerHTML = 'Sign In →';
      btn.disabled = false;
    }
  }

  // Register 
  async function doRegister() {
    const name    = document.getElementById('regName').value.trim();
    const email   = document.getElementById('regEmail').value.trim();
    const pass    = document.getElementById('regPassword').value;
    const confirm = document.getElementById('regConfirm').value;
    const btn     = document.getElementById('registerBtn');
    hideMsg('registerError'); hideMsg('registerSuccess');

    if (!name || !email || !pass) { showMsg('registerError', 'Please fill in all fields.'); return; }
    if (pass.length < 6)          { showMsg('registerError', 'Password must be at least 6 characters.'); return; }
    if (pass !== confirm)         { showMsg('registerError', 'Passwords do not match.'); return; }
    if (!document.getElementById('agreeTerms').checked) { showMsg('registerError', 'Please agree to the terms.'); return; }

    btn.innerHTML = '<span class="spinner"></span>Creating account…';
    btn.disabled = true;

    try {
      const res  = await fetch('php/auth.php?action=register', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ name, email, password: pass, confirm })
      });
      const data = await res.json();

      if (data.success) {
        showMsg('registerSuccess', `Account created! Welcome, ${data.user.name.split(' ')[0]}! Redirecting…`, 'success');
        setTimeout(() => window.location.href = 'profile.php', 1000);
      } else {
        showMsg('registerError', data.error || 'Registration failed.');
      }
    } catch (e) {
      showMsg('registerError', 'Network error. Please try again.');
    } finally {
      btn.innerHTML = 'Create Account →';
      btn.disabled = false;
    }
  }

  //  Guest 
  function guestCheckout() {
    if (typeof showToast !== 'undefined') showToast('Continuing as guest.', 'info', '👤');
    setTimeout(() => window.location.href = 'products.html', 400);
  }

  
  document.addEventListener('DOMContentLoaded', () => {
    if (typeof injectNav !== 'undefined') injectNav('');
  });
</script>
</body>
</html>
