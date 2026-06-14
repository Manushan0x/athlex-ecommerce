<?php
session_start();
$user = $_SESSION['user'] ?? null;
if (!$user) {
    header('Location: login.php?redirect=profile.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8"/><meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>My Profile — Athlex</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="style.css"/>
  <style>
    .container { max-width: 960px; margin: 0 auto; padding: 0 28px 80px; }
    .profile-grid { display: grid; grid-template-columns: 280px 1fr; gap: 24px; padding-top: 32px; }
    /* Sidebar */
    .profile-sidebar { display: flex; flex-direction: column; gap: 16px; }
    .profile-avatar-card {
      background: var(--card); border: 1.5px solid var(--border); border-radius: 16px;
      padding: 32px 24px; text-align: center; box-shadow: var(--shadow);
    }
    .avatar-circle {
      width: 88px; height: 88px; border-radius: 50%;
      background: linear-gradient(135deg, var(--accent), #7c3aed);
      display: flex; align-items: center; justify-content: center;
      font-family: var(--font-display); font-weight: 900; font-size: 36px;
      color: #fff; margin: 0 auto 16px; text-transform: uppercase;
    }
    .avatar-name { font-family: var(--font-display); font-weight: 900; font-size: 22px; text-transform: uppercase; color: var(--text); }
    .avatar-email { font-size: 13px; color: var(--text-muted); margin-top: 4px; word-break: break-all; }
    .avatar-role { display: inline-block; margin-top: 10px; padding: 3px 12px; border-radius: 50px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.07em; }
    .role-admin { background: #fef9c3; color: #854d0e; }
    .role-user  { background: var(--accent-light, #e8f0fe); color: var(--accent); }
    .profile-nav-card {
      background: var(--card); border: 1.5px solid var(--border); border-radius: 16px; overflow: hidden; box-shadow: var(--shadow);
    }
    .pnav-item {
      display: flex; align-items: center; gap: 12px; padding: 15px 20px;
      font-size: 14px; font-weight: 600; color: var(--text-muted);
      border-bottom: 1px solid var(--border); cursor: pointer;
      transition: background 0.15s, color 0.15s; text-decoration: none;
    }
    .pnav-item:last-child { border-bottom: none; }
    .pnav-item:hover { background: var(--bg2); color: var(--text); }
    .pnav-item.active { background: var(--accent-light, #e8f0fe); color: var(--accent); font-weight: 700; border-left: 3px solid var(--accent); }
    .pnav-item .pnav-icon { font-size: 18px; width: 24px; text-align: center; }
    /* Main cards */
    .section-card {
      background: var(--card); border: 1.5px solid var(--border); border-radius: 16px;
      padding: 28px 32px; box-shadow: var(--shadow); margin-bottom: 20px; display: none;
    }
    .section-card.active { display: block; }
    .section-title { font-family: var(--font-display); font-weight: 900; font-size: 22px; text-transform: uppercase; color: var(--text); margin-bottom: 6px; }
    .section-sub { font-size: 13px; color: var(--text-muted); margin-bottom: 26px; }
    .form-label { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.07em; color: var(--text-muted); display: block; margin-bottom: 6px; }
    .form-input {
      width: 100%; padding: 12px 14px; border: 1.5px solid var(--border); border-radius: 10px;
      background: var(--bg2); color: var(--text); font-size: 15px; outline: none;
      transition: border-color 0.2s, box-shadow 0.2s; box-sizing: border-box;
    }
    .form-input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(0,102,255,0.1); }
    .form-group { margin-bottom: 16px; }
    .g2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .msg-bar { border-radius: 9px; padding: 12px 16px; font-size: 14px; margin-bottom: 16px; display: none; }
    .msg-bar.success { background: #f0fff4; color: #276749; border: 1px solid #c6f6d5; }
    .msg-bar.error   { background: #fff1f1; color: #e53e3e; border: 1px solid #fed7d7; }
    /* Stat cards */
    .stats-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-bottom: 24px; }
    .stat-card { background: var(--bg2); border: 1px solid var(--border); border-radius: 12px; padding: 20px; text-align: center; }
    .stat-val { font-family: var(--font-display); font-weight: 900; font-size: 28px; color: var(--accent); }
    .stat-lbl { font-size: 12px; color: var(--text-muted); margin-top: 4px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.06em; }
    /* Recent orders mini */
    .mini-order { display: flex; align-items: center; gap: 12px; padding: 12px 0; border-bottom: 1px solid var(--border); }
    .mini-order:last-child { border-bottom: none; }
    .mini-order-id { font-family: var(--font-display); font-weight: 700; font-size: 14px; color: var(--text); }
    .mini-order-date { font-size: 12px; color: var(--text-muted); }
    .mini-order-total { margin-left: auto; font-weight: 700; color: var(--accent); font-size: 15px; }
    .mini-status { font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 50px; }
    .mini-status.Processing { background: #dbeafe; color: #1d4ed8; }
    .mini-status.Delivered  { background: #dcfce7; color: #15803d; }
    .mini-status.Shipped    { background: #fef9c3; color: #854d0e; }
    .mini-status.Cancelled  { background: #fee2e2; color: #b91c1c; }

    /* ── Order tracking ── */
    .orders-list { display: flex; flex-direction: column; gap: 16px; }
    .ord-card { border: 1.5px solid var(--border); border-radius: 14px; overflow: hidden; background: var(--card); box-shadow: var(--shadow); }
    .ord-head { display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; cursor: pointer; gap: 12px; flex-wrap: wrap; }
    .ord-id   { font-family: var(--font-display); font-weight: 900; font-size: 16px; color: var(--text); }
    .ord-date { font-size: 12px; color: var(--text-muted); margin-top: 2px; }
    .ord-pill { display: inline-flex; align-items: center; gap: 5px; padding: 4px 12px; border-radius: 50px; font-size: 12px; font-weight: 700; }
    .ord-pill.Processing { background:#dbeafe;color:#1d4ed8; }
    .ord-pill.Shipped    { background:#fef9c3;color:#854d0e; }
    .ord-pill.Delivered  { background:#dcfce7;color:#15803d; }
    .ord-pill.Cancelled  { background:#fee2e2;color:#b91c1c; }
    .ord-body { display: none; border-top: 1px solid var(--border); }
    .ord-card.open .ord-body { display: block; }
    /* Timeline */
    .track-wrap { padding: 24px 20px 16px; }
    .track-bar { display: flex; align-items: flex-start; position: relative; }
    .track-step { display: flex; flex-direction: column; align-items: center; flex: 1; position: relative; }
    .track-step::before { content:''; position:absolute; top:17px; left:-50%; right:50%; height:3px; background:var(--border); z-index:0; }
    .track-step:first-child::before { display:none; }
    .track-step.done::before, .track-step.active::before { background:var(--accent); }
    .track-dot { width:36px; height:36px; border-radius:50%; border:3px solid var(--border); background:var(--card); display:flex; align-items:center; justify-content:center; font-size:16px; z-index:1; position:relative; transition:all 0.3s; }
    .track-step.done   .track-dot { border-color:var(--accent); background:var(--accent); color:#fff; font-size:14px; }
    .track-step.active .track-dot { border-color:var(--accent); box-shadow:0 0 0 4px rgba(0,102,255,0.12); }
    .track-step.cancelled .track-dot { border-color:#e53e3e; background:#fee2e2; }
    .track-lbl { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.05em; margin-top:8px; color:var(--text-muted); text-align:center; }
    .track-step.done   .track-lbl { color:var(--accent); }
    .track-step.active .track-lbl { color:var(--accent); }
    .track-step.cancelled .track-lbl { color:#e53e3e; }
    .track-sublbl { font-size:10px; color:var(--text-muted); margin-top:2px; text-align:center; }
    /* Items inside order */
    .ord-items { padding: 0 20px 4px; }
    .ord-item-row { display:flex; align-items:center; gap:12px; padding:10px 0; border-bottom:1px solid var(--border); }
    .ord-item-row:last-child { border-bottom:none; }
    .ord-item-img { width:50px; height:50px; border-radius:8px; object-fit:cover; border:1px solid var(--border); background:var(--bg3); flex-shrink:0; }
    .ord-item-name { font-weight:700; font-size:14px; color:var(--text); }
    .ord-item-sub  { font-size:12px; color:var(--text-muted); margin-top:2px; }
    .ord-item-price { margin-left:auto; font-weight:800; color:var(--accent); font-size:15px; white-space:nowrap; }
    .ord-total-row { display:flex; justify-content:flex-end; gap:10px; align-items:center; padding:14px 20px; border-top:2px solid var(--border); background:var(--bg2); }
    .ord-total-lbl { font-size:13px; color:var(--text-muted); font-weight:600; }
    .ord-total-val { font-family:var(--font-display); font-weight:900; font-size:22px; color:var(--accent); }
    @media (max-width: 780px) { .profile-grid { grid-template-columns: 1fr; } .g2 { grid-template-columns: 1fr; } .stats-row { grid-template-columns: 1fr 1fr; } }
  </style>
</head>
<body>
<div id="navWrapper"></div>
<div class="page-hero" style="padding:22px 28px;">
  <div class="page-hero-inner">
    <div class="breadcrumb"><a href="index.html">Home</a><span>/</span><span>My Profile</span></div>
    <h1 class="page-title">My Account</h1>
  </div>
</div>

<div class="container">
  <div class="profile-grid">
    <!-- Sidebar -->
    <div class="profile-sidebar">
      <div class="profile-avatar-card">
        <div class="avatar-circle" id="avatarCircle"><?= htmlspecialchars(mb_substr($user['name'], 0, 1)) ?></div>
        <div class="avatar-name" id="avatarName"><?= htmlspecialchars($user['name']) ?></div>
        <div class="avatar-email"><?= htmlspecialchars($user['email']) ?></div>
        <div class="avatar-role role-<?= $user['role'] ?>"><?= ucfirst($user['role']) ?></div>
        <div style="font-size:12px;color:var(--text-muted);margin-top:10px;">Member since <?= date('M Y', strtotime($user['joined'])) ?></div>
      </div>
      <div class="profile-nav-card">
        <div class="pnav-item active" onclick="showSection('overview', this)"><span class="pnav-icon">🏠</span>Overview</div>
        <div class="pnav-item" onclick="showSection('edit', this)"><span class="pnav-icon">✏️</span>Edit Profile</div>
        <div class="pnav-item" onclick="showSection('orders', this)"><span class="pnav-icon">📦</span>My Orders</div>
        <a class="pnav-item" href="wishlist.php"><span class="pnav-icon">❤️</span>Wishlist</a>
        <div class="pnav-item" onclick="showSection('password', this)"><span class="pnav-icon">🔒</span>Change Password</div>
        <?php if ($user['role'] === 'admin'): ?>
        <a class="pnav-item" href="admin.php"><span class="pnav-icon">⚙️</span>Admin Panel</a>
        <?php endif; ?>
        <div class="pnav-item" style="color:var(--red,#e53e3e);" onclick="doLogout()"><span class="pnav-icon">🚪</span>Sign Out</div>
      </div>
    </div>

    <!-- Main sections -->
    <div>
      <!-- Overview -->
      <div class="section-card active" id="sec-overview">
        <div class="section-title">Overview</div>
        <div class="section-sub">Welcome back, <?= htmlspecialchars(explode(' ', $user['name'])[0]) ?>! Here's a summary of your account.</div>
        <div class="stats-row" id="statsRow">
          <div class="stat-card"><div class="stat-val" id="statOrders">—</div><div class="stat-lbl">Orders</div></div>
          <div class="stat-card"><div class="stat-val" id="statSpent">—</div><div class="stat-lbl">Total Spent</div></div>
          <div class="stat-card"><div class="stat-val" id="statWishlist">—</div><div class="stat-lbl">Wishlist</div></div>
        </div>
        <div style="font-family:var(--font-display);font-weight:800;font-size:16px;text-transform:uppercase;color:var(--text);margin-bottom:14px;">Recent Orders</div>
        <div id="recentOrders"><div style="color:var(--text-muted);font-size:14px;text-align:center;padding:20px;">Loading…</div></div>
        <a href="orders.php" class="btn btn-ghost btn-sm" style="margin-top:16px;">View All Orders →</a>
      </div>

      <!-- Edit Profile -->
      <div class="section-card" id="sec-edit">
        <div class="section-title">Edit Profile</div>
        <div class="section-sub">Update your name and email address.</div>
        <div class="msg-bar" id="editMsg"></div>
        <div class="g2">
          <div class="form-group">
            <label class="form-label">Full Name</label>
            <input class="form-input" type="text" id="editName" value="<?= htmlspecialchars($user['name']) ?>"/>
          </div>
          <div class="form-group">
            <label class="form-label">Email Address</label>
            <input class="form-input" type="email" id="editEmail" value="<?= htmlspecialchars($user['email']) ?>"/>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Role</label>
          <input class="form-input" value="<?= ucfirst($user['role']) ?>" disabled style="opacity:0.6;"/>
        </div>
        <button class="btn btn-primary" id="saveProfileBtn" onclick="saveProfile()">Save Changes</button>
      </div>

      <!-- Change Password -->
      <div class="section-card" id="sec-password">
        <div class="section-title">Change Password</div>
        <div class="section-sub">Choose a strong password with at least 6 characters.</div>
        <div class="msg-bar" id="passMsg"></div>
        <div class="form-group">
          <label class="form-label">Current Password</label>
          <input class="form-input" type="password" id="curPass" placeholder="Your current password"/>
        </div>
        <div class="g2">
          <div class="form-group">
            <label class="form-label">New Password</label>
            <input class="form-input" type="password" id="newPass" placeholder="Min 6 characters"/>
          </div>
          <div class="form-group">
            <label class="form-label">Confirm New Password</label>
            <input class="form-input" type="password" id="confirmPass" placeholder="Repeat new password"/>
          </div>
        </div>
        <button class="btn btn-primary" id="savePassBtn" onclick="savePassword()">Update Password</button>
      </div>

      <!-- My Orders with tracking -->
      <div class="section-card" id="sec-orders">
        <div class="section-title">My Orders</div>
        <div class="section-sub">Track your orders in real time.</div>
        <div id="ordersTrackList"><div style="text-align:center;padding:40px;color:var(--text-muted);">Loading orders…</div></div>
      </div>
    </div>
  </div>
</div>

<script src="app.js"></script>
<script src="navbar.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    if (typeof injectNav !== 'undefined') injectNav('');
  });


  // Order tracking help
  function buildTrack(status, date) {
    const STEPS = [
      { key: 'Processing', icon: '📋', label: 'Order Placed',   sub: 'Confirmed' },
      { key: 'Shipped',    icon: '🚚', label: 'Shipped',        sub: 'On the way' },
      { key: 'Delivered',  icon: '✅', label: 'Delivered',      sub: 'Received'  },
    ];
    const ORDER = ['Processing','Shipped','Delivered'];
    const idx = ORDER.indexOf(status);

    if (status === 'Cancelled') {
      return `<div class="track-bar">${STEPS.map(s=>`
        <div class="track-step cancelled">
          <div class="track-dot">✕</div>
          <div class="track-lbl">${s.label}</div>
        </div>`).join('')}</div>
        <div style="text-align:center;padding:8px 0 4px;font-size:13px;color:#e53e3e;font-weight:700;">Order Cancelled</div>`;
    }

    return `<div class="track-bar">${STEPS.map((s,i)=>{
      const done   = i < idx;
      const active = i === idx;
      const cls    = done ? 'done' : active ? 'active' : '';
      return `<div class="track-step ${cls}">
        <div class="track-dot">${done ? '✓' : s.icon}</div>
        <div class="track-lbl">${s.label}</div>
        ${active ? `<div class="track-sublbl">${new Date(date).toLocaleDateString('en-GB',{day:'numeric',month:'short'})}</div>` : `<div class="track-sublbl">${done ? 'Done' : 'Pending'}</div>`}
      </div>`;
    }).join('')}</div>`;
  }

  function renderOrdersSection(orders) {
    const el = document.getElementById('ordersTrackList');
    if (!orders.length) {
      el.innerHTML = `<div style="text-align:center;padding:50px 20px;color:var(--text-muted);">
        <div style="font-size:50px;opacity:0.15;margin-bottom:12px;">📦</div>
        <p>No orders yet. <a href="products.html" style="color:var(--accent);">Start shopping!</a></p>
      </div>`;
      return;
    }
    el.innerHTML = `<div class="orders-list">${orders.map(o => {
      const items = o.items || [];
      const pill = { Processing:'🔵',Shipped:'🟡',Delivered:'🟢',Cancelled:'🔴' }[o.status]||'⚪';
      const date  = new Date(o.date).toLocaleDateString('en-GB',{day:'numeric',month:'short',year:'numeric'});
      return `<div class="ord-card">
        <div class="ord-head" onclick="this.closest('.ord-card').classList.toggle('open')">
          <div>
            <div class="ord-id">${o.id}</div>
            <div class="ord-date">📅 ${date} &nbsp;·&nbsp; ${items.length} item${items.length!==1?'s':''}</div>
          </div>
          <span class="ord-pill ${o.status}">${pill} ${o.status}</span>
        </div>
        <div class="ord-body">
          <div class="track-wrap">${buildTrack(o.status, o.date)}</div>
          <div class="ord-items">${items.map(i=>`
            <div class="ord-item-row">
              <img class="ord-item-img" src="${i.product?.image||''}" alt="${i.product?.name||''}"
                   onerror="this.src='https://placehold.co/50x50/eef0f4/9ca3af?text=?'"/>
              <div>
                <div class="ord-item-name">${i.product?.name||'Product'}</div>
                <div class="ord-item-sub">${i.product?.category||''}${i.size?' · Size '+i.size:''} × ${i.qty}</div>
              </div>
              <div class="ord-item-price">$${((i.product?.price||0)*i.qty).toFixed(2)}</div>
            </div>`).join('')}
          </div>
          <div class="ord-total-row">
            <span class="ord-total-lbl">Order Total</span>
            <span class="ord-total-val">$${o.total.toFixed(2)}</span>
          </div>
        </div>
      </div>`;
    }).join('')}</div>`;
  }

  document.addEventListener('athlexReady', async () => {
    const [orders, wishlist] = await Promise.all([Store.fetchOrders(), Store.fetchWishlist()]);
    renderOrdersSection(orders);
    // Stats
    const totalSpent = orders.reduce((s, o) => s + o.total, 0);
    document.getElementById('statOrders').textContent   = orders.length;
    document.getElementById('statSpent').textContent    = '$' + totalSpent.toFixed(0);
    document.getElementById('statWishlist').textContent = (wishlist.ids || []).length;
    // Recent orders
    const recent = orders.slice(0, 4);
    const el = document.getElementById('recentOrders');
    if (!recent.length) {
      el.innerHTML = '<div style="color:var(--text-muted);font-size:14px;text-align:center;padding:20px;">No orders yet. <a href="products.html" style="color:var(--accent);">Start shopping!</a></div>';
    } else {
      el.innerHTML = recent.map(o => `
        <div class="mini-order">
          <div>
            <div class="mini-order-id">${o.id}</div>
            <div class="mini-order-date">${new Date(o.date).toLocaleDateString('en-GB',{day:'numeric',month:'short',year:'numeric'})}</div>
          </div>
          <span class="mini-status ${o.status}">${o.status}</span>
          <div class="mini-order-total">${fmt(o.total)}</div>
        </div>`).join('');
    }
  });

  function showSection(id, el) {
    document.querySelectorAll('.section-card').forEach(s => s.classList.remove('active'));
    document.querySelectorAll('.pnav-item').forEach(n => n.classList.remove('active'));
    document.getElementById('sec-' + id)?.classList.add('active');
    el.classList.add('active');
  }

  function showMsg(id, msg, type) {
    const el = document.getElementById(id);
    el.textContent = msg; el.className = 'msg-bar ' + type; el.style.display = 'block';
    setTimeout(() => el.style.display = 'none', 4000);
  }

  async function saveProfile() {
    const name  = document.getElementById('editName').value.trim();
    const email = document.getElementById('editEmail').value.trim();
    const btn   = document.getElementById('saveProfileBtn');
    if (!name || !email) { showMsg('editMsg', 'Name and email are required.', 'error'); return; }
    btn.textContent = 'Saving…'; btn.disabled = true;
    const res = await apiCall('php/profile_api.php', {
      method: 'PUT', body: JSON.stringify({ name, email })
    });
    btn.textContent = 'Save Changes'; btn.disabled = false;
    if (res.success) {
      showMsg('editMsg', '✅ Profile updated successfully!', 'success');
      document.getElementById('avatarName').textContent   = name;
      document.getElementById('avatarCircle').textContent = name.charAt(0).toUpperCase();
    } else {
      showMsg('editMsg', res.error || 'Update failed.', 'error');
    }
  }

  async function savePassword() {
    const current = document.getElementById('curPass').value;
    const newP    = document.getElementById('newPass').value;
    const confirm = document.getElementById('confirmPass').value;
    const btn     = document.getElementById('savePassBtn');
    if (!current || !newP) { showMsg('passMsg', 'Please fill all fields.', 'error'); return; }
    if (newP.length < 6)   { showMsg('passMsg', 'Password must be at least 6 characters.', 'error'); return; }
    if (newP !== confirm)  { showMsg('passMsg', 'Passwords do not match.', 'error'); return; }
    btn.textContent = 'Updating…'; btn.disabled = true;
    const res = await apiCall('php/profile_api.php?action=password', {
      method: 'PUT', body: JSON.stringify({ current, new: newP, confirm })
    });
    btn.textContent = 'Update Password'; btn.disabled = false;
    if (res.success) {
      showMsg('passMsg', '✅ Password changed successfully!', 'success');
      document.getElementById('curPass').value = '';
      document.getElementById('newPass').value = '';
      document.getElementById('confirmPass').value = '';
    } else {
      showMsg('passMsg', res.error || 'Failed to update password.', 'error');
    }
  }
</script>
</body>
</html>
