<?php

require_once __DIR__ . '/php/db.php';
startSession();

$user = getCurrentUser();
if (!$user || $user['role'] !== 'admin') {
    header('Location: login.php?redirect=admin.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8"/><meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Panel — Athlex</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="style.css"/>
  <style>
    body { display: flex; min-height: 100vh; }
    .admin-sidebar {
      width: 240px; min-height: 100vh; background: var(--bg2);
      border-right: 1px solid var(--border); flex-shrink: 0;
      display: flex; flex-direction: column; position: sticky; top: 0; height: 100vh;
      transition: background 0.3s, border-color 0.3s;
    }
    .admin-logo { padding: 24px 20px; border-bottom: 1px solid var(--border); }
    .admin-logo .logo { font-size: 22px; }
    .admin-logo .role-tag { font-size: 11px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.1em; margin-top: 2px; }
    .admin-nav { flex: 1; padding: 12px; overflow-y: auto; }
    .admin-nav-item {
      display: flex; align-items: center; gap: 10px; padding: 11px 14px;
      border-radius: 8px; font-size: 14px; font-weight: 600; color: var(--text-muted);
      cursor: pointer; transition: background 0.2s, color 0.2s; margin-bottom: 2px;
      border: none; background: none; width: 100%; text-align: left;
    }
    .admin-nav-item:hover { background: var(--bg3); color: var(--text); }
    .admin-nav-item.active { background: var(--accent-light); color: var(--accent); }
    .admin-nav-item .icon { font-size: 18px; width: 22px; text-align: center; }
    .admin-nav-item .badge-count { margin-left: auto; background: var(--accent); color: #fff; font-size: 10px; padding: 1px 7px; border-radius: 10px; font-weight: 700; }
    .admin-nav-section { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.12em; color: var(--text-light); padding: 14px 14px 6px; }
    .admin-bottom { padding: 12px; border-top: 1px solid var(--border); }
    .admin-main { flex: 1; overflow: auto; }
    .admin-topbar { display: flex; align-items: center; justify-content: space-between; padding: 18px 32px; border-bottom: 1px solid var(--border); background: var(--nav-bg); position: sticky; top: 0; z-index: 50; }
    .admin-topbar-title { font-family: var(--font-display); font-weight: 800; font-size: 22px; text-transform: uppercase; letter-spacing: 0.02em; color: var(--text); }
    .admin-topbar-actions { display: flex; align-items: center; gap: 10px; }
    .admin-content { padding: 28px 32px; }
    /* Sections */
    .admin-section { display: none; }
    .admin-section.active { display: block; }
    /* Stats */
    .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 28px; }
    .stat-box { background: var(--card); border: 1.5px solid var(--border); border-radius: var(--radius); padding: 22px; box-shadow: var(--shadow); transition: background 0.3s; }
    .stat-box-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; }
    .stat-box-label { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-muted); }
    .stat-box-icon { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .stat-box-num { font-family: var(--font-display); font-weight: 900; font-size: 32px; color: var(--text); line-height: 1; }
    .stat-box-sub { font-size: 12px; color: var(--text-muted); margin-top: 4px; }
    /* Table toolbar */
    .table-toolbar { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; flex-wrap: wrap; }
    .table-search { display: flex; align-items: center; gap: 8px; background: var(--bg2); border: 1px solid var(--border); border-radius: 8px; padding: 0 14px; height: 38px; flex: 1; max-width: 300px; }
    .table-search input { background: none; border: none; outline: none; color: var(--text); font-size: 14px; width: 100%; }
    .table-wrap { background: var(--card); border: 1.5px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow); }
    .table-wrap table { min-width: 600px; }
    .product-thumb { width: 48px; height: 48px; border-radius: 8px; object-fit: cover; background: var(--bg3); }
    .action-btns { display: flex; gap: 6px; }
    .action-btn { width: 32px; height: 32px; border-radius: 7px; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 15px; transition: background 0.2s; border: 1px solid var(--border); background: var(--bg3); }
    .action-btn:hover { background: var(--border); }
    .action-btn.del:hover { background: var(--red-light); border-color: var(--red); }
    /* Product Form Modal */
    .form-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .img-preview { width: 100%; aspect-ratio: 16/9; object-fit: cover; border-radius: 8px; background: var(--bg3); border: 2px dashed var(--border); margin-top: 8px; display: flex; align-items: center; justify-content: center; overflow: hidden; }
    .img-preview img { width: 100%; height: 100%; object-fit: cover; }
    /* Order status */
    .status-select { padding: 5px 10px; border-radius: 6px; border: 1px solid var(--border); background: var(--card); color: var(--text); font-size: 13px; font-weight: 600; cursor: pointer; outline: none; }
    /* Confirm dialog */
    .confirm-modal { max-width: 380px; text-align: center; }
    .confirm-icon { font-size: 48px; margin-bottom: 12px; }
    /* Order detail modal */
    .order-modal-backdrop {
      display:none; position:fixed; inset:0; background:rgba(0,0,0,0.6);
      z-index:999; align-items:center; justify-content:center; backdrop-filter:blur(6px);
    }
    .order-modal-backdrop.show { display:flex; }
    .order-modal {
      background:var(--card); border-radius:18px; width:96%; max-width:680px;
      max-height:88vh; overflow-y:auto; box-shadow:0 32px 80px rgba(0,0,0,0.3);
      animation:modalIn 0.25s ease;
    }
    @keyframes modalIn { from{transform:scale(0.94) translateY(16px);opacity:0} to{transform:none;opacity:1} }
    .omd-head {
      display:flex; align-items:center; justify-content:space-between;
      padding:22px 28px; border-bottom:1px solid var(--border); position:sticky; top:0;
      background:var(--card); z-index:2; border-radius:18px 18px 0 0;
    }
    .omd-title { font-family:var(--font-display); font-weight:900; font-size:20px; text-transform:uppercase; }
    .omd-close { width:34px;height:34px;border-radius:50%;border:1px solid var(--border);background:var(--bg3);cursor:pointer;font-size:18px;display:flex;align-items:center;justify-content:center; }
    .omd-section { padding:20px 28px; border-bottom:1px solid var(--border); }
    .omd-section:last-child { border-bottom:none; }
    .omd-section h4 { font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);margin:0 0 12px; }
    .omd-grid2 { display:grid;grid-template-columns:1fr 1fr;gap:16px; }
    .omd-field label { font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-muted);display:block;margin-bottom:4px; }
    .omd-field p { font-size:14px;color:var(--text);margin:0;line-height:1.6; }
    .omd-item-row { display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--border); }
    .omd-item-row:last-child { border-bottom:none; }
    .omd-item-img { width:50px;height:50px;border-radius:8px;object-fit:cover;background:var(--bg3);border:1px solid var(--border);flex-shrink:0; }
    .omd-item-name { font-family:var(--font-display);font-weight:700;font-size:14px;text-transform:uppercase;color:var(--text); }
    .omd-item-sub { font-size:12px;color:var(--text-muted);margin-top:2px; }
    .omd-item-price { margin-left:auto;font-family:var(--font-display);font-weight:800;font-size:15px;color:var(--accent);white-space:nowrap; }
    .omd-status-row { display:flex;align-items:center;gap:14px;flex-wrap:wrap; }
    .omd-total { font-family:var(--font-display);font-weight:900;font-size:28px;color:var(--accent); }
    .track-timeline { display:flex;align-items:flex-start;gap:0;padding:8px 0; }
    .tt-step { display:flex;flex-direction:column;align-items:center;flex:1;position:relative; }
    .tt-step::before { content:'';position:absolute;top:14px;left:-50%;right:50%;height:3px;background:var(--border);z-index:0; }
    .tt-step:first-child::before { display:none; }
    .tt-step.done::before,.tt-step.active::before { background:var(--accent); }
    .tt-dot { width:30px;height:30px;border-radius:50%;border:3px solid var(--border);background:var(--card);display:flex;align-items:center;justify-content:center;font-size:13px;z-index:1;position:relative;transition:all 0.3s; }
    .tt-step.done .tt-dot { border-color:var(--accent);background:var(--accent);color:#fff; }
    .tt-step.active .tt-dot { border-color:var(--accent);box-shadow:0 0 0 4px rgba(0,102,255,0.15); }
    .tt-step.cancelled .tt-dot { border-color:#e53e3e;background:#fee2e2; }
    .tt-label { font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-muted);margin-top:6px;text-align:center; }
    .tt-step.done .tt-label,.tt-step.active .tt-label { color:var(--accent); }
    .tt-step.cancelled .tt-label { color:#e53e3e; }
    /* Image upload box */
    .img-upload-box {
      width: 100%; height: 180px; border: 2px dashed var(--border);
      border-radius: 12px; display: flex; align-items: center; justify-content: center;
      flex-direction: column; cursor: pointer; transition: all 0.2s;
      background: var(--bg2); position: relative; overflow: hidden;
    }
    .img-upload-box:hover, .img-upload-box.drag-over {
      border-color: var(--accent); background: var(--accent-light, #e8f0fe);
    }
    .img-upload-box.has-image { border-style: solid; border-color: var(--accent); }
    .img-upload-progress {
      position: absolute; bottom: 0; left: 0; height: 3px;
      background: var(--accent); transition: width 0.3s; width: 0;
    }
    /* Color Variants */
    .color-variants-list { display: flex; flex-direction: column; gap: 10px; margin-top: 10px; }
    .color-variant-row {
      display: grid; grid-template-columns: 130px 1fr 48px 48px; gap: 8px;
      align-items: center; background: var(--bg2); border: 1px solid var(--border);
      border-radius: 10px; padding: 10px 12px;
    }
    .color-variant-row input { font-size: 13px; }
    .color-swatch-preview {
      width: 44px; height: 44px; border-radius: 8px; object-fit: cover;
      border: 1.5px solid var(--border); background: var(--bg3);
      display: flex; align-items: center; justify-content: center;
      font-size: 18px; overflow: hidden; flex-shrink: 0;
    }
    .color-swatch-preview img { width: 100%; height: 100%; object-fit: cover; }
    .add-color-btn {
      display: flex; align-items: center; gap: 8px; padding: 9px 16px;
      border-radius: 8px; border: 2px dashed var(--border); background: none;
      color: var(--text-muted); font-size: 13px; font-weight: 600; cursor: pointer;
      transition: all 0.2s; margin-top: 8px; width: 100%;
      justify-content: center;
    }
    .add-color-btn:hover { border-color: var(--accent); color: var(--accent); background: var(--accent-light); }
    .remove-color-btn {
      width: 32px; height: 32px; border-radius: 7px; border: 1px solid var(--border);
      background: var(--bg3); color: var(--text-muted); cursor: pointer; font-size: 16px;
      display: flex; align-items: center; justify-content: center; transition: all 0.2s;
      flex-shrink: 0;
    }
    .remove-color-btn:hover { background: var(--red-light, #fff0f0); border-color: #e53e3e; color: #e53e3e; }
    @media (max-width: 900px) {
      .admin-sidebar { width: 60px; }
      .admin-nav-item span:not(.icon) { display: none; }
      .admin-nav-section { display: none; }
      .admin-logo .role-tag { display: none; }
      .stats-grid { grid-template-columns: repeat(2, 1fr); }
    }
  </style>
</head>
<body>

<!-- Sidebar -->
<aside class="admin-sidebar">
  <div class="admin-logo">
    <div class="logo">ATH<em>LEX</em></div>
    <div class="role-tag">Admin Panel</div>
  </div>
  <nav class="admin-nav">
    <div class="admin-nav-section">Overview</div>
    <button class="admin-nav-item active" onclick="showAdminSection('dashboard', this)"><span class="icon">🏠</span><span>Dashboard</span></button>
    <div class="admin-nav-section">Manage</div>
    <button class="admin-nav-item" onclick="showAdminSection('products', this)"><span class="icon">📦</span><span>Products</span></button>
    <button class="admin-nav-item" onclick="showAdminSection('orders', this)"><span class="icon">🛒</span><span>Orders</span><span class="badge-count" id="ordersBadge">0</span></button>
    <button class="admin-nav-item" onclick="showAdminSection('users', this)"><span class="icon">👥</span><span>Users</span></button>
    <div class="admin-nav-section">Settings</div>
    <button class="admin-nav-item" onclick="toggleTheme()"><span class="icon">🎨</span><span>Toggle Theme</span></button>
  </nav>
  <div class="admin-bottom">
    <button class="admin-nav-item" onclick="window.location.href='index.html'"><span class="icon">🌐</span><span>View Store</span></button>
    <button class="admin-nav-item" onclick="doLogout()"><span class="icon">🚪</span><span>Logout</span></button>
  </div>
</aside>

<!-- Main -->
<div class="admin-main">
  <div class="admin-topbar">
    <h1 class="admin-topbar-title" id="adminTitle">Dashboard</h1>
    <div class="admin-topbar-actions">
      <button class="icon-btn" onclick="toggleTheme()" id="themeBtn">🌙</button>
      <button class="btn btn-primary btn-sm" onclick="openProductModal()">+ Add Product</button>
    </div>
  </div>
  <div class="admin-content">

    <!-- Dashboard -->
    <div class="admin-section active" id="sec-dashboard">
      <div class="stats-grid">
        <div class="stat-box"><div class="stat-box-top"><span class="stat-box-label">Total Products</span><div class="stat-box-icon" style="background:var(--accent-light);">📦</div></div><div class="stat-box-num" id="ds-products">0</div><div class="stat-box-sub">in catalogue</div></div>
        <div class="stat-box"><div class="stat-box-top"><span class="stat-box-label">Total Orders</span><div class="stat-box-icon" style="background:var(--green-light);">🛒</div></div><div class="stat-box-num" id="ds-orders">0</div><div class="stat-box-sub">all time</div></div>
        <div class="stat-box"><div class="stat-box-top"><span class="stat-box-label">Revenue</span><div class="stat-box-icon" style="background:var(--yellow-light);">💰</div></div><div class="stat-box-num" id="ds-revenue">$0</div><div class="stat-box-sub">total earned</div></div>
        <div class="stat-box"><div class="stat-box-top"><span class="stat-box-label">Customers</span><div class="stat-box-icon" style="background:var(--red-light);">👥</div></div><div class="stat-box-num" id="ds-users">0</div><div class="stat-box-sub">registered</div></div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
        <div class="table-wrap">
          <div style="padding:18px 20px;border-bottom:1px solid var(--border);font-family:var(--font-display);font-weight:800;font-size:16px;text-transform:uppercase;">Recent Orders</div>
          <table><thead><tr><th>Order ID</th><th>Total</th><th>Status</th></tr></thead><tbody id="dashRecentOrders"></tbody></table>
        </div>
        <div class="table-wrap">
          <div style="padding:18px 20px;border-bottom:1px solid var(--border);font-family:var(--font-display);font-weight:800;font-size:16px;text-transform:uppercase;">Low Stock</div>
          <table><thead><tr><th>Product</th><th>Stock</th></tr></thead><tbody id="dashLowStock"></tbody></table>
        </div>
      </div>
    </div>

    <!-- Products -->
    <div class="admin-section" id="sec-products">
      <div class="table-toolbar">
        <div class="table-search"><svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg><input type="text" placeholder="Search products…" oninput="filterProductsTable(this.value)" /></div>
        <select class="form-select" style="width:auto;padding:8px 14px;border-radius:8px;font-size:14px;" onchange="filterProductsTable(document.querySelector('.table-search input').value, this.value)">
          <option value="">All Categories</option>
          <option>Football</option><option>Cricket</option><option>Running</option><option>Lifestyle</option>
        </select>
        <button class="btn btn-primary btn-sm" onclick="openProductModal()">+ Add Product</button>
      </div>
      <div class="table-wrap" style="overflow-x:auto;">
        <table>
          <thead><tr><th>Image</th><th>Name</th><th>Brand</th><th>Category</th><th>Price</th><th>Stock</th><th>Sizes</th><th>Actions</th></tr></thead>
          <tbody id="productsTableBody"></tbody>
        </table>
      </div>
    </div>

    <!-- Orders -->
    <div class="admin-section" id="sec-orders">
      <div class="table-toolbar">
        <div class="table-search"><svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg><input type="text" placeholder="Search orders…" oninput="filterOrdersTable(this.value)"/></div>
        <select class="form-select" style="width:auto;padding:8px 14px;border-radius:8px;font-size:14px;" onchange="filterOrdersTable('',this.value)">
          <option value="">All Statuses</option><option>Processing</option><option>Shipped</option><option>Delivered</option><option>Cancelled</option>
        </select>
      </div>
      <div class="table-wrap" style="overflow-x:auto;">
        <table>
          <thead><tr><th>Order ID</th><th>Date</th><th>Items</th><th>Total</th><th>Status</th><th>Actions</th></tr></thead>
          <tbody id="ordersTableBody"></tbody>
        </table>
      </div>
    </div>

    <!-- Users -->
    <div class="admin-section" id="sec-users">
      <div class="table-wrap" style="overflow-x:auto;">
        <table>
          <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Orders</th></tr></thead>
          <tbody id="usersTableBody"></tbody>
        </table>
      </div>
    </div>

  </div>
</div>

<!-- Product Modal -->
<div class="modal-overlay" id="productModal">
  <div class="modal modal-lg">
    <div class="modal-header">
      <h3 class="modal-title" id="modalTitle">Add Product</h3>
      <button class="modal-close" onclick="closeProductModal()">✕</button>
    </div>
    <div class="form-row-2">
      <div class="form-group" style="grid-column:1/-1;"><label class="form-label">Product Name *</label><input class="form-input" type="text" id="fName" placeholder="e.g. Pro Strike Football Boots"/></div>
    </div>
    <div class="form-row-2">
      <div class="form-group"><label class="form-label">Category *</label><select class="form-select form-input" id="fCat"><option>Football</option><option>Cricket</option><option>Running</option><option>Lifestyle</option></select></div>
      <div class="form-group"><label class="form-label">Brand *</label><select class="form-select form-input" id="fBrand"><option>Nike</option><option>Adidas</option><option>Puma</option><option>Under Armour</option><option>Sareen Sports</option><option>VertiMax</option><option>WILSON</option></select></div>
    </div>
    <div class="form-row-2">
      <div class="form-group"><label class="form-label">Badge</label><select class="form-select form-input" id="fBadge"><option value="">None</option><option>New</option><option>Sale</option><option>Hot</option><option>Best Seller</option></select></div>
      <div class="form-group">
        <label class="form-label">Available Sizes</label>
        <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:4px;" id="sizePicker">
          <button type="button" onclick="toggleAdminSize(this,'XS')"  class="admin-size-btn" style="min-width:44px;height:38px;border-radius:8px;border:2px solid var(--border);background:var(--card);color:var(--text-muted);font-family:var(--font-display);font-weight:700;font-size:13px;cursor:pointer;padding:0 10px;transition:all 0.15s;">XS</button>
          <button type="button" onclick="toggleAdminSize(this,'S')"   class="admin-size-btn" style="min-width:44px;height:38px;border-radius:8px;border:2px solid var(--border);background:var(--card);color:var(--text-muted);font-family:var(--font-display);font-weight:700;font-size:13px;cursor:pointer;padding:0 10px;transition:all 0.15s;">S</button>
          <button type="button" onclick="toggleAdminSize(this,'M')"   class="admin-size-btn" style="min-width:44px;height:38px;border-radius:8px;border:2px solid var(--border);background:var(--card);color:var(--text-muted);font-family:var(--font-display);font-weight:700;font-size:13px;cursor:pointer;padding:0 10px;transition:all 0.15s;">M</button>
          <button type="button" onclick="toggleAdminSize(this,'L')"   class="admin-size-btn" style="min-width:44px;height:38px;border-radius:8px;border:2px solid var(--border);background:var(--card);color:var(--text-muted);font-family:var(--font-display);font-weight:700;font-size:13px;cursor:pointer;padding:0 10px;transition:all 0.15s;">L</button>
          <button type="button" onclick="toggleAdminSize(this,'XL')"  class="admin-size-btn" style="min-width:44px;height:38px;border-radius:8px;border:2px solid var(--border);background:var(--card);color:var(--text-muted);font-family:var(--font-display);font-weight:700;font-size:13px;cursor:pointer;padding:0 10px;transition:all 0.15s;">XL</button>
          <button type="button" onclick="toggleAdminSize(this,'XXL')" class="admin-size-btn" style="min-width:44px;height:38px;border-radius:8px;border:2px solid var(--border);background:var(--card);color:var(--text-muted);font-family:var(--font-display);font-weight:700;font-size:13px;cursor:pointer;padding:0 10px;transition:all 0.15s;">XXL</button>
        </div>
      </div>
    </div>
    <div class="form-row-2">
      <div class="form-group"><label class="form-label">Price ($) *</label><input class="form-input" type="number" id="fPrice" placeholder="49.99" min="0" step="0.01"/></div>
      <div class="form-group"><label class="form-label">Original Price ($)</label><input class="form-input" type="number" id="fOldPrice" placeholder="69.99 (optional)" min="0" step="0.01"/></div>
    </div>
    <div class="form-row-2">
      <div class="form-group"><label class="form-label">Stock Quantity *</label><input class="form-input" type="number" id="fStock" placeholder="25" min="0"/></div>
      <div class="form-group"><label class="form-label">Rating (1–5)</label><input class="form-input" type="number" id="fRating" placeholder="4.5" min="1" max="5" step="0.1"/></div>
    </div>
    <div class="form-group">
      <label class="form-label">Image URL</label>
      <!-- Upload box -->
      <div class="img-upload-box" id="imgUploadBox" onclick="document.getElementById('imgFileInput').click()"
           ondragover="event.preventDefault();this.classList.add('drag-over')"
           ondragleave="this.classList.remove('drag-over')"
           ondrop="event.preventDefault();this.classList.remove('drag-over');handleImgDrop(event)">
        <div id="imgUploadPlaceholder">
          <svg width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" style="opacity:0.3;margin-bottom:8px;"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
          <div style="font-weight:700;font-size:14px;color:var(--text-muted);">Click or drag image here</div>
          <div style="font-size:12px;color:var(--text-muted);margin-top:4px;">JPG, PNG, WebP — auto-uploaded to Cloudinary</div>
        </div>
        <img id="imgUploadPreviewImg" src="" alt="" style="display:none;width:100%;height:100%;object-fit:contain;border-radius:10px;"/>
        <input type="file" id="imgFileInput" accept="image/*" style="display:none" onchange="handleImgFile(this.files[0])"/>
      </div>
      <!-- Hidden field stores the final URL  -->
      <input type="hidden" id="fImage"/>
      <div id="imgUploadStatus" style="font-size:12px;margin-top:6px;color:var(--text-muted);"></div>
      <!-- Manual URL fallback -->
      <details style="margin-top:8px;">
        <summary style="font-size:12px;color:var(--text-muted);cursor:pointer;">Or enter URL manually</summary>
        <input class="form-input" type="text" id="fImageManual" placeholder="https://… or public/image.jpg"
               style="margin-top:8px;" oninput="setImageManual(this.value)"/>
      </details>
      <div class="img-preview" id="imgPreview">
        <img id="imgPreviewImg" src="" alt="" style="display:none;" onerror="this.style.display='none';document.getElementById('imgPlaceholder').style.display='flex'"/>
        <div id="imgPlaceholder" style="display:flex;flex-direction:column;align-items:center;gap:8px;color:var(--text-muted);font-size:13px;">🖼️<span>Image preview</span></div>
      </div>
    </div>
    <!-- Color Variants -->
    <div class="form-group">
      <label class="form-label">Color Variants <span style="color:var(--text-muted);font-weight:400;font-size:11px;">— optional, each gets its own thumbnail</span></label>
      <div class="color-variants-list" id="colorVariantsList"></div>
      <button type="button" class="add-color-btn" onclick="addColorVariant()">
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
        Add Color Variant
      </button>
    </div>

    <div class="form-group"><label class="form-label">Description</label><textarea class="form-textarea form-input" id="fDesc" placeholder="Describe the product…"></textarea></div>
    <div style="display:flex;gap:12px;justify-content:flex-end;margin-top:8px;">
      <button class="btn btn-ghost" onclick="closeProductModal()">Cancel</button>
      <button class="btn btn-primary" onclick="saveProduct()">Save Product</button>
    </div>
  </div>
</div>

<!-- Confirm Modal -->
<div class="modal-overlay" id="confirmModal">
  <div class="modal confirm-modal">
    <div class="confirm-icon">🗑️</div>
    <h3 class="modal-title" style="margin-bottom:10px;">Delete Product</h3>
    <p style="color:var(--text-muted);font-size:14px;margin-bottom:24px;">Are you sure you want to delete this product? This cannot be undone.</p>
    <div style="display:flex;gap:12px;justify-content:center;">
      <button class="btn btn-ghost" onclick="closeConfirm()">Cancel</button>
      <button class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
    </div>
  </div>
</div>

<!-- ── Order Detail Modal ─────────────────────────────────── -->
<div class="order-modal-backdrop" id="orderModal" onclick="closeOrderModal(event)">
  <div class="order-modal" id="orderModalInner">
    <div class="omd-head">
      <div class="omd-title" id="omdTitle">Order Details</div>
      <button class="omd-close" onclick="document.getElementById('orderModal').classList.remove('show')">✕</button>
    </div>
    <div id="omdBody"></div>
  </div>
</div>

<script src="cloudinary.js"></script>
<script src="app.js"></script>
<script>
  // ── CDN CONFIG (cloudinary.js) ──────────────────────
  const CDN_CLOUD  = CLOUDINARY_CLOUD;   // from cloudinary.js
  const CDN_PRESET = 'athlex_products';  // your Cloudinary unsigned upload preset
  const CDN_FOLDER = 'athlex/products';  // folder in Cloudinary Media Library
  // ───────────────────────────────────────────────────────────────

  let editingId    = null;
  let deletingId   = null;
  let allProducts  = [];
  let allOrders    = [];
  let allUsers     = [];
  let colorVariants = []; 

  // ── BOOT
  document.addEventListener('athlexReady', async () => {
    if (typeof injectNav !== 'undefined') injectNav('');
    await Promise.all([loadDashboard(), loadProductsTable(), loadOrdersTable(), loadUsersTable()]);
  });

  // ── SECTION NAVIGATION 
  function showAdminSection(id, btn) {
    document.querySelectorAll('.admin-section').forEach(s => s.classList.remove('active'));
    document.getElementById('sec-' + id).classList.add('active');
    document.querySelectorAll('.admin-nav-item').forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');
    const titles = { dashboard:'Dashboard', products:'Products', orders:'Orders', users:'Users' };
    document.getElementById('adminTitle').textContent = titles[id] || id;
  }

  // ── DASHBOARD 
  async function loadDashboard() {
    const [pData, oData, uData] = await Promise.all([
      apiCall('php/products.php'),
      apiCall('php/orders.php?all=1'),
      apiCall('php/users_api.php'),
    ]);
    const products = pData.products  || [];
    const orders   = oData.orders    || [];
    const users    = uData.users     || [];
    const revenue  = orders.reduce((s, o) => s + o.total, 0);

    document.getElementById('ds-products').textContent = products.length;
    document.getElementById('ds-orders').textContent   = orders.length;
    document.getElementById('ds-revenue').textContent  = fmt(revenue);
    document.getElementById('ds-users').textContent    = users.filter(u => u.role !== 'admin').length;
    document.getElementById('ordersBadge').textContent = orders.length;

    const recentTbody = document.getElementById('dashRecentOrders');
    if (!orders.length) {
      recentTbody.innerHTML = '<tr><td colspan="3" style="text-align:center;color:var(--text-muted);">No orders yet</td></tr>';
    } else {
      recentTbody.innerHTML = orders.slice(0,5).map(o => `
        <tr>
          <td style="font-family:var(--font-display);font-weight:700;">${o.id}</td>
          <td>${fmt(o.total)}</td>
          <td><span class="badge ${o.status==='Delivered'?'badge-green':o.status==='Processing'?'badge-blue':'badge-yellow'}">${o.status}</span></td>
        </tr>`).join('');
    }

    const lowStock = products.filter(p => p.stock <= 5).sort((a,b) => a.stock - b.stock);
    const lowTbody = document.getElementById('dashLowStock');
    if (!lowStock.length) {
      lowTbody.innerHTML = '<tr><td colspan="2" style="text-align:center;color:var(--text-muted);">All products well stocked ✅</td></tr>';
    } else {
      lowTbody.innerHTML = lowStock.map(p => `
        <tr>
          <td><div style="font-weight:600;">${p.name}</div></td>
          <td><span class="badge ${p.stock===0?'badge-red':'badge-yellow'}">${p.stock===0?'Out of Stock':'Low: '+p.stock}</span></td>
        </tr>`).join('');
    }
  }

  // ── PRODUCTS TABLE 
  async function loadProductsTable() {
    const data = await apiCall('php/products.php');
    allProducts = data.products || [];
    renderProductsTable(allProducts);
  }
  function renderProductsTable(products) {
    const tbody = document.getElementById('productsTableBody');
    if (!products.length) {
      tbody.innerHTML = '<tr><td colspan="8" style="text-align:center;padding:40px;color:var(--text-muted);">No products found</td></tr>';
      return;
    }
    tbody.innerHTML = products.map(p => `
      <tr>
        <td><img class="product-thumb" src="${p.image}" alt="${p.name}" onerror="this.src='https://placehold.co/48x48/eef0f4/9ca3af?text=?'"/></td>
        <td><div style="font-weight:600;max-width:160px;">${p.name}</div><div style="font-size:12px;color:var(--text-muted);">ID: ${p.id}</div></td>
        <td><span class="badge badge-blue">${p.brand||'—'}</span></td>
        <td>${p.category}</td>
        <td><strong>${fmt(p.price)}</strong>${p.oldPrice?`<div style="font-size:12px;color:var(--text-muted);text-decoration:line-through;">${fmt(p.oldPrice)}</div>`:''}</td>
        <td><span class="badge ${p.stock===0?'badge-red':p.stock<=5?'badge-yellow':'badge-green'}">${p.stock===0?'Out':p.stock}</span></td>
        <td style="font-size:12px;">${(p.sizes||[]).filter(s=>s).join(', ')||'—'}</td>
        <td>
          <div class="action-btns">
            <button class="action-btn" onclick="openProductModal(${p.id})" title="Edit">✏️</button>
            <button class="action-btn del" onclick="confirmDelete(${p.id})" title="Delete">🗑️</button>
          </div>
        </td>
      </tr>`).join('');
  }
  function filterProductsTable(search, cat) {
    let products = allProducts;
    if (search) products = products.filter(p => p.name.toLowerCase().includes(search.toLowerCase()));
    if (cat)    products = products.filter(p => p.category === cat);
    renderProductsTable(products);
  }

  // ── PRODUCT MODAL ──────────────────────────────────────────────
  function openProductModal(id = null) {
    editingId = id;
    document.getElementById('modalTitle').textContent = id ? 'Edit Product' : 'Add Product';
    if (id) {
      const p = allProducts.find(x => x.id === id);
      if (!p) return;
      document.getElementById('fName').value     = p.name;
      document.getElementById('fCat').value      = p.category;
      document.getElementById('fBrand').value    = p.brand || 'Nike';
      document.getElementById('fBadge').value    = p.badge || '';
      document.getElementById('fPrice').value    = p.price;
      document.getElementById('fOldPrice').value = p.oldPrice || '';
      document.getElementById('fStock').value    = p.stock;
      document.getElementById('fRating').value   = p.rating;
      document.getElementById('fImage').value    = p.image;
      document.getElementById('fDesc').value     = p.description;
      setAdminSizes(p.sizes || []);
      previewImg(p.image);
      // Also fill manual URL field
      const manualEl = document.getElementById('fImageManual');
      if (manualEl) manualEl.value = p.image || '';
      setColorVariants(p.colorImages || []);
    } else {
      document.getElementById('fName').value     = '';
      document.getElementById('fCat').value      = 'Football';
      document.getElementById('fBrand').value    = 'Nike';
      document.getElementById('fBadge').value    = '';
      document.getElementById('fPrice').value    = '';
      document.getElementById('fOldPrice').value = '';
      document.getElementById('fStock').value    = '';
      document.getElementById('fRating').value   = '4.5';
      document.getElementById('fImage').value    = '';
      document.getElementById('fDesc').value     = '';
      setAdminSizes([]);
      previewImg('');
      const manualElN = document.getElementById('fImageManual');
      if (manualElN) manualElN.value = '';
      setStatus('');
      setColorVariants([]);
      // Reset file input so same file can be re-selected
      const fileInput = document.getElementById('imgFileInput');
      if (fileInput) fileInput.value = '';
    }
    document.getElementById('productModal').classList.add('open');
  }
  function closeProductModal() { document.getElementById('productModal').classList.remove('open'); }

  function previewImg(src) {
    // Lower preview panel
    const img = document.getElementById('imgPreviewImg');
    const ph  = document.getElementById('imgPlaceholder');
    if (src) { if(img){img.src=src;img.style.display='block';} if(ph)ph.style.display='none'; }
    else      { if(img)img.style.display='none'; if(ph)ph.style.display='flex'; }
    // Upload box inset preview
    const boxImg = document.getElementById('imgUploadPreviewImg');
    const box    = document.getElementById('imgUploadBox');
    if (boxImg && src) { boxImg.src = src; boxImg.style.display = 'block'; if(box)box.classList.add('has-image'); }
    else if (boxImg)   { boxImg.style.display = 'none'; if(box)box.classList.remove('has-image'); }
  }

  async function saveProduct() {
    const name  = document.getElementById('fName').value.trim();
    const price = parseFloat(document.getElementById('fPrice').value);
    const stock = parseInt(document.getElementById('fStock').value);
    if (!name)                        { showToast('Product name is required', 'error'); return; }
    if (isNaN(price) || price < 0)    { showToast('Valid price is required', 'error');  return; }
    if (isNaN(stock) || stock < 0)    { showToast('Valid stock is required', 'error');  return; }

    const oldPrice = parseFloat(document.getElementById('fOldPrice').value) || null;
    const selectedSizesAdmin = Array.from(document.querySelectorAll('.admin-size-btn.selected')).map(b => b.textContent.trim());
    const productData = {
      name,
      category:    document.getElementById('fCat').value,
      brand:       document.getElementById('fBrand').value,
      badge:       document.getElementById('fBadge').value,
      sizes:       selectedSizesAdmin.length ? selectedSizesAdmin : [],
      price,
      oldPrice:    (oldPrice && oldPrice > price) ? oldPrice : null,
      stock,
      rating:      parseFloat(document.getElementById('fRating').value) || 4.5,
      image:       document.getElementById('fImage').value || 'https://placehold.co/400x400/eef0f4/9ca3af?text=' + encodeURIComponent(name),
      description: document.getElementById('fDesc').value || `Premium ${document.getElementById('fCat').value} product from Athlex.`,
      colorImages: colorVariants.filter(v => v.color && v.image),
    };

    let res;
    if (editingId) {
      res = await apiCall(`php/products.php?id=${editingId}`, {
        method: 'PUT',
        body: JSON.stringify(productData),
      });
    } else {
      res = await apiCall('php/products.php', {
        method: 'POST',
        body: JSON.stringify(productData),
      });
    }

    if (res.success) {
      showToast(editingId ? 'Product updated!' : 'Product added!', 'success');
      closeProductModal();
      await loadProductsTable();
      await loadDashboard();
    } else {
      showToast(res.error || 'Failed to save product', 'error');
    }
  }

  // ── COLOR VARIANTS ────────────────────────────────────────────
  function setColorVariants(variants) {
    colorVariants = variants.map(v => ({ color: v.color || '', image: v.image || '' }));
    renderColorVariants();
  }

  function renderColorVariants() {
    const list = document.getElementById('colorVariantsList');
    if (!colorVariants.length) {
      list.innerHTML = '<div style="font-size:13px;color:var(--text-muted);padding:6px 0;">No color variants yet. Click below to add one.</div>';
      return;
    }
    list.innerHTML = colorVariants.map((v, i) => `
      <div class="color-variant-row">
        <input class="form-input" type="text" placeholder="Color name (e.g. Red)"
          value="${v.color}" oninput="colorVariants[${i}].color=this.value"
          style="font-size:13px;"/>
        <div style="display:flex;gap:6px;flex:1;">
          <input class="form-input" type="text" placeholder="Image URL or upload →"
            value="${v.image}" id="cv-url-${i}"
            oninput="colorVariants[${i}].image=this.value; updateSwatchPreview(${i}, this.value)"
            style="font-size:13px;flex:1;"/>
          <label style="width:36px;height:36px;border-radius:8px;border:1px solid var(--border);
            background:var(--bg3);display:flex;align-items:center;justify-content:center;
            cursor:pointer;flex-shrink:0;font-size:16px;" title="Upload image">
            📁
            <input type="file" accept="image/*" style="display:none"
              onchange="uploadColorVariantImage(${i}, this.files[0])"/>
          </label>
        </div>
        <div class="color-swatch-preview" id="swatch-${i}">
          ${v.image
            ? `<img src="${v.image}" onerror="this.parentElement.innerHTML='🖼️'" alt="${v.color}"/>`
            : '🖼️'}
        </div>
        <button type="button" class="remove-color-btn" onclick="removeColorVariant(${i})" title="Remove">✕</button>
      </div>`).join('');
  }

  function updateSwatchPreview(index, src) {
    const el = document.getElementById('swatch-' + index);
    if (!el) return;
    if (src) {
      el.innerHTML = `<img src="${src}" onerror="this.parentElement.innerHTML='🖼️'" alt="preview"/>`;
    } else {
      el.innerHTML = '🖼️';
    }
  }

  async function uploadColorVariantImage(index, file) {
    if (!file) return;
    // Show local preview first
    const reader = new FileReader();
    reader.onload = e => updateSwatchPreview(index, e.target.result);
    reader.readAsDataURL(file);

    if (CDN_CLOUD === 'YOUR_CLOUD_NAME') {
      showToast('Cloudinary not configured. Set CDN_CLOUD first.', 'error');
      return;
    }

    const formData = new FormData();
    formData.append('file',          file);
    formData.append('upload_preset', CDN_PRESET);
    formData.append('folder',        CDN_FOLDER);

    try {
      const res  = await fetch(`https://api.cloudinary.com/v1_1/${CDN_CLOUD}/image/upload`, { method:'POST', body:formData });
      const data = await res.json();
      colorVariants[index].image = data.secure_url;
      document.getElementById(`cv-url-${index}`).value = data.secure_url;
      updateSwatchPreview(index, data.secure_url);
      showToast('Color variant image uploaded!', 'success', '✅');
    } catch(err) {
      showToast('Upload failed: ' + err.message, 'error');
    }
  }

  function addColorVariant() {
    colorVariants.push({ color: '', image: '' });
    renderColorVariants();
    // Focus the new color name input
    const inputs = document.querySelectorAll('.color-variant-row input');
    if (inputs.length) inputs[inputs.length - 2].focus();
  }

  function removeColorVariant(index) {
    colorVariants.splice(index, 1);
    renderColorVariants();
  }

  // ── DELETE ─────────────────────────────────────────────────────
  function confirmDelete(id) {
    deletingId = id;
    document.getElementById('confirmModal').classList.add('open');
    document.getElementById('confirmDeleteBtn').onclick = async () => {
      const res = await apiCall(`php/products.php?id=${id}`, { method: 'DELETE' });
      if (res.success) {
        closeConfirm();
        await loadProductsTable();
        await loadDashboard();
        showToast('Product deleted', 'success', '🗑️');
      } else {
        showToast(res.error || 'Failed to delete', 'error');
      }
    };
  }
  function closeConfirm() { document.getElementById('confirmModal').classList.remove('open'); }

  // ── ORDERS TABLE ───────────────────────────────────────────────
  async function loadOrdersTable() {
    const data = await apiCall('php/orders.php?all=1');
    allOrders = data.orders || [];
    renderOrdersTable(allOrders);
  }
  function renderOrdersTable(orders) {
    const tbody = document.getElementById('ordersTableBody');
    if (!orders.length) {
      tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:40px;color:var(--text-muted);">No orders yet</td></tr>';
      return;
    }
    tbody.innerHTML = orders.map(o => {
      const c = o.contact || {};
      const customerName = c.firstName ? `${c.firstName} ${c.lastName||''}`.trim() : (o.userId ? `User #${o.userId}` : 'Guest');
      const statusColor = {Delivered:'var(--green,#276749)',Processing:'var(--accent)',Shipped:'var(--yellow,#d97706)',Cancelled:'#e53e3e'}[o.status]||'var(--border)';
      return `<tr>
        <td><strong style="font-family:var(--font-display);">${o.id}</strong></td>
        <td>${new Date(o.date).toLocaleDateString('en-GB')}</td>
        <td>${customerName}</td>
        <td>${(o.items||[]).length} item(s)</td>
        <td><strong>${fmt(o.total)}</strong></td>
        <td>
          <select class="status-select" onchange="updateOrderStatus('${o.id}', this.value)"
            style="border-color:${statusColor}">
            ${['Processing','Shipped','Delivered','Cancelled'].map(s => `<option ${s===o.status?'selected':''}>${s}</option>`).join('')}
          </select>
        </td>
        <td>
          <button class="action-btn" onclick="viewOrder('${o.id}')" title="View Details">👁️</button>
        </td>
      </tr>`;}).join('');
  }
  // search input: filterOrdersTable(val) — status select: filterOrdersTable('', val)
  function filterOrdersTable(searchOrStatus, status) {
    let search = '';
    // If called from search input (1 arg) the first arg is the search string
    // If called from status select (2 args) first arg is '' and second is status
    if (status === undefined) {
      search = searchOrStatus || '';
      // preserve current status filter from select
      const sel = document.querySelector('#sec-orders select.form-select');
      status = sel ? sel.value : '';
    } else {
      search = searchOrStatus || '';
    }
    let orders = allOrders;
    if (search) orders = orders.filter(o =>
      o.id.toLowerCase().includes(search.toLowerCase()) ||
      ((o.contact?.firstName||'') + ' ' + (o.contact?.lastName||'')).toLowerCase().includes(search.toLowerCase()) ||
      (o.contact?.email||'').toLowerCase().includes(search.toLowerCase())
    );
    if (status) orders = orders.filter(o => o.status === status);
    renderOrdersTable(orders);
  }
  async function updateOrderStatus(orderId, status) {
    const res = await apiCall(`php/orders.php?id=${encodeURIComponent(orderId)}`, {
      method: 'PUT',
      body: JSON.stringify({ status }),
    });
    if (res.success) {
      showToast('Order status updated', 'success');
      await loadDashboard();
    } else {
      showToast(res.error || 'Failed to update status', 'error');
    }
  }
  function viewOrder(orderId) {
    const order = allOrders.find(o => o.id === orderId);
    if (!order) return;

    const STEPS = ['Processing','Shipped','Delivered'];
    const statusIcon = {Processing:'🔵',Shipped:'🟡',Delivered:'🟢',Cancelled:'🔴'};
    const currentIdx = STEPS.indexOf(order.status);

    // Tracking timeline
    let timelineHtml = '';
    if (order.status === 'Cancelled') {
      timelineHtml = `<div class="track-timeline">
        ${['Order Placed','Shipped','Delivered'].map(l =>
          `<div class="tt-step cancelled"><div class="tt-dot">❌</div><div class="tt-label">${l}</div></div>`
        ).join('')}
      </div>`;
    } else {
      timelineHtml = `<div class="track-timeline">
        ${['Order Placed','Shipped','Delivered'].map((l,i) => {
          const done=i<currentIdx, active=i===currentIdx;
          return `<div class="tt-step ${done?'done':active?'active':''}">
            <div class="tt-dot">${done?'✓':['📋','🚚','✅'][i]}</div>
            <div class="tt-label">${l}</div>
          </div>`;
        }).join('')}
      </div>`;
    }

    // Address block
    const c = order.contact || {};
    const a = order.addressFull || {};
    const hasAddr = Object.keys(a).length > 0;
    let addrLines = hasAddr
      ? [a.street,a.street2,a.city,a.district,a.province,a.postcode,a.country].filter(Boolean).join(', ')
      : (order.address || '—');
    if (hasAddr && a.postOffice) addrLines += ' | PO: ' + a.postOffice;
    if (hasAddr && a.note)       addrLines += ' | Note: ' + a.note;

    const contactHtml = c.email
      ? `${c.firstName||''} ${c.lastName||''}<br/>${c.email}${c.phone?'<br/>'+c.phone:''}`
      : '—';

    // Items
    const itemsHtml = (order.items||[]).map(i => `
      <div class="omd-item-row">
        <img class="omd-item-img" src="${typeof cdnThumb!=='undefined'?cdnThumb(i.product?.image||'',50):i.product?.image||''}" alt="${i.product?.name||''}"
             data-local="${i.product?.image||''}" onerror="this.onerror=null;this.src=this.dataset.local||'https://placehold.co/50x50/eef0f4/9ca3af?text=?'"/>
        <div>
          <div class="omd-item-name">${i.product?.name||'Product #'+i.productId}</div>
          <div class="omd-item-sub">${i.size?'Size '+i.size+' · ':''}Qty: ${i.qty}</div>
        </div>
        <div class="omd-item-price">${fmt((i.product?.price||0)*i.qty)}</div>
      </div>`).join('');

    document.getElementById('omdTitle').textContent = order.id;
    document.getElementById('omdBody').innerHTML = `
      <!-- Status + timeline -->
      <div class="omd-section">
        <h4>Order Tracking</h4>
        ${timelineHtml}
        <div class="omd-status-row" style="margin-top:16px;">
          <span class="status-pill ${order.status}">${statusIcon[order.status]||'⚪'} ${order.status}</span>
          <span style="font-size:13px;color:var(--text-muted);">Placed: ${new Date(order.date).toLocaleString('en-GB')}</span>
        </div>
      </div>

      <!-- Update status -->
      <div class="omd-section">
        <h4>Update Status</h4>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
          ${['Processing','Shipped','Delivered','Cancelled'].map(s => `
            <button onclick="updateOrderStatus('${order.id}','${s}');document.getElementById('orderModal').classList.remove('show');"
              style="padding:9px 18px;border-radius:8px;border:2px solid var(--border);background:${s===order.status?'var(--accent)':'var(--card)'};
              color:${s===order.status?'#fff':'var(--text)'};font-weight:700;font-size:13px;cursor:pointer;transition:all 0.2s;"
              onmouseover="this.style.borderColor='var(--accent)'" onmouseout="this.style.borderColor='var(--border)'">${s}</button>`).join('')}
        </div>
      </div>

      <!-- Customer + Address -->
      <div class="omd-section">
        <div class="omd-grid2">
          <div class="omd-field"><label>👤 Customer</label><p>${contactHtml}</p></div>
          <div class="omd-field"><label>📍 Delivery Address</label><p>${addrLines}</p></div>
        </div>
      </div>

      <!-- Items -->
      <div class="omd-section">
        <h4>Items Ordered</h4>
        ${itemsHtml}
      </div>

      <!-- Total -->
      <div class="omd-section" style="text-align:right;">
        <div style="font-size:13px;color:var(--text-muted);margin-bottom:4px;">Order Total</div>
        <div class="omd-total">${fmt(order.total)}</div>
      </div>`;

    document.getElementById('orderModal').classList.add('show');
  }

  function closeOrderModal(e) {
    if (e.target === document.getElementById('orderModal'))
      document.getElementById('orderModal').classList.remove('show');
  }

  // ── USERS TABLE ────────────────────────────────────────────────
  async function loadUsersTable() {
    const [uData, oData] = await Promise.all([
      apiCall('php/users_api.php'),
      apiCall('php/orders.php?all=1'),
    ]);
    allUsers = uData.users   || [];
    const orders = oData.orders || [];
    const tbody = document.getElementById('usersTableBody');
    tbody.innerHTML = allUsers.map(u => {
      const userOrders = orders.filter(o => o.userId == u.id).length;
      return `<tr>
        <td><div style="display:flex;align-items:center;gap:10px;">
          <div style="width:34px;height:34px;border-radius:50%;background:var(--accent-light,#e8f0fe);display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--accent);">${u.name[0]}</div>
          <strong>${u.name}</strong></div></td>
        <td>${u.email}</td>
        <td><span class="badge ${u.role==='admin'?'badge-blue':'badge-green'}">${u.role}</span></td>
        <td>${userOrders} order${userOrders!==1?'s':''}</td>
      </tr>`;
    }).join('');
  }

  // ── SIZE HELPER ────────────────────────────────────────────────
  function toggleAdminSize(btn, size) {
    btn.classList.toggle('selected');
    if (btn.classList.contains('selected')) {
      btn.style.borderColor = 'var(--accent)'; btn.style.background = 'var(--accent)'; btn.style.color = '#fff';
    } else {
      btn.style.borderColor = 'var(--border)'; btn.style.background = 'var(--card)'; btn.style.color = 'var(--text-muted)';
    }
  }
  function setAdminSizes(sizes) {
    document.querySelectorAll('.admin-size-btn').forEach(btn => {
      const active = sizes.includes(btn.textContent.trim());
      btn.classList.toggle('selected', active);
      btn.style.borderColor = active ? 'var(--accent)' : 'var(--border)';
      btn.style.background  = active ? 'var(--accent)' : 'var(--card)';
      btn.style.color       = active ? '#fff'          : 'var(--text-muted)';
    });
  }

  // ── MODALS CLOSE ───────────────────────────────────────────────
  document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', (e) => {
      if (e.target === overlay) overlay.classList.remove('open');
    });
  });

  function doLogout() { Store.logout(); }

  // ── setStatus (clears upload status message) ───────────────────
  function setStatus(msg, color) {
    const el = document.getElementById('imgUploadStatus');
    if (!el) return;
    el.textContent  = msg;
    el.style.color  = color || 'var(--text-muted)';
  }

  // ── Image upload helpers ───────────────────────────────────────
  function handleImgDrop(event) {
    const file = event.dataTransfer?.files?.[0];
    if (file && file.type.startsWith('image/')) handleImgFile(file);
  }

  async function handleImgFile(file) {
    if (!file) return;

    // Show a local preview immediately
    const reader = new FileReader();
    reader.onload = e => {
      const src = e.target.result;
      const previewImg = document.getElementById('imgUploadPreviewImg');
      if (previewImg) { previewImg.src = src; previewImg.style.display = 'block'; }
      const box = document.getElementById('imgUploadBox');
      if (box) box.classList.add('has-image');
      // Also update the lower preview panel
      previewImg2(src);
    };
    reader.readAsDataURL(file);

    // Upload to Cloudinary
    if (CDN_CLOUD === 'YOUR_CLOUD_NAME') {
      setStatus('⚠️ Cloudinary not configured — image stored locally only.', '#d97706');
      return;
    }

    setStatus('⏫ Uploading to Cloudinary…', 'var(--accent)');

    const formData = new FormData();
    formData.append('file',          file);
    formData.append('upload_preset', CDN_PRESET);
    formData.append('folder',        CDN_FOLDER);

    try {
      const res  = await fetch(`https://api.cloudinary.com/v1_1/${CDN_CLOUD}/image/upload`, {
        method: 'POST',
        body:   formData,
      });
      const data = await res.json();

      if (data.secure_url) {
        document.getElementById('fImage').value = data.secure_url;
        // Update manual URL field
        const manualEl = document.getElementById('fImageManual');
        if (manualEl) manualEl.value = data.secure_url;
        // Update both previews with the CDN URL
        const previewImg = document.getElementById('imgUploadPreviewImg');
        if (previewImg) previewImg.src = data.secure_url;
        previewImg2(data.secure_url);
        setStatus('✅ Uploaded to Cloudinary', '#276749');
      } else {
        const errMsg = data.error?.message || 'Upload failed';
        setStatus('❌ ' + errMsg, '#e53e3e');
      }
    } catch (err) {
      setStatus('❌ Upload error: ' + err.message, '#e53e3e');
    }
  }

  // Update the larger image preview panel below the upload box
  function previewImg2(src) {
    const img = document.getElementById('imgPreviewImg');
    const ph  = document.getElementById('imgPlaceholder');
    if (!img) return;
    if (src) {
      img.src = src;
      img.style.display = 'block';
      if (ph) ph.style.display = 'none';
    } else {
      img.style.display = 'none';
      if (ph) ph.style.display = 'flex';
    }
  }

  // Called when admin manually types a URL into the fallback text field
  function setImageManual(url) {
    document.getElementById('fImage').value = url;
    previewImg2(url);
    previewImg(url); // sync upload box preview too
  }
</script>
</body>
</html>
