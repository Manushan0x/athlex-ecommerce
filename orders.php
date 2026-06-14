<?php
session_start();
$user = $_SESSION['user'] ?? null;
if (!$user) {
    header('Location: login.php?redirect=orders.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8"/><meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>My Orders — Athlex</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="style.css"/>
  <style>
    .container { max-width: 980px; margin: 0 auto; padding: 0 28px 80px; }

    /* ── Filter bar ── */
    .filter-bar { display: flex; gap: 10px; margin: 28px 0 20px; flex-wrap: wrap; }
    .filter-chip {
      padding: 8px 18px; border-radius: 50px; border: 1.5px solid var(--border);
      background: var(--card); font-size: 13px; font-weight: 600; cursor: pointer;
      color: var(--text-muted); transition: all 0.18s;
    }
    .filter-chip.active, .filter-chip:hover { border-color: var(--accent); color: var(--accent); background: var(--accent-light, #e8f0fe); }

    /* ── Order card ── */
    .order-card {
      background: var(--card); border: 1.5px solid var(--border);
      border-radius: 16px; margin-bottom: 18px;
      box-shadow: var(--shadow); transition: border-color 0.2s, box-shadow 0.2s;
      overflow: hidden;
    }
    .order-card:hover { border-color: var(--accent); box-shadow: var(--shadow-lg); }
    .order-card-head {
      display: flex; align-items: flex-start; justify-content: space-between;
      padding: 22px 28px; flex-wrap: wrap; gap: 12px; cursor: pointer;
      user-select: none;
    }
    .order-id   { font-family: var(--font-display); font-weight: 900; font-size: 20px; color: var(--text); }
    .order-meta { font-size: 13px; color: var(--text-muted); margin-top: 4px; display: flex; gap: 16px; flex-wrap: wrap; }
    .chevron    { font-size: 18px; transition: transform 0.25s; margin-left: 8px; align-self: center; color: var(--text-muted); }
    .order-card.open .chevron { transform: rotate(180deg); }

    /* ── Status pill ── */
    .status-pill {
      display: inline-flex; align-items: center; gap: 6px;
      padding: 5px 14px; border-radius: 50px; font-size: 13px; font-weight: 700;
    }
    .status-pill.Processing { background: #dbeafe; color: #1d4ed8; }
    .status-pill.Shipped    { background: #fef9c3; color: #854d0e; }
    .status-pill.Delivered  { background: #dcfce7; color: #15803d; }
    .status-pill.Cancelled  { background: #fee2e2; color: #b91c1c; }

    /* ── Tracking timeline ── */
    .tracking-bar {
      display: flex; align-items: flex-start; justify-content: center;
      gap: 0; padding: 20px 28px 0; position: relative;
    }
    .track-step { display: flex; flex-direction: column; align-items: center; flex: 1; position: relative; }
    .track-step::before {
      content: ''; position: absolute; top: 16px; left: -50%; right: 50%;
      height: 3px; background: var(--border); z-index: 0;
    }
    .track-step:first-child::before { display: none; }
    .track-step.done::before  { background: var(--accent); }
    .track-step.active::before { background: var(--accent); }
    .track-dot {
      width: 34px; height: 34px; border-radius: 50%;
      border: 3px solid var(--border); background: var(--card);
      display: flex; align-items: center; justify-content: center;
      font-size: 15px; z-index: 1; position: relative; transition: all 0.3s;
    }
    .track-step.done   .track-dot { border-color: var(--accent); background: var(--accent); }
    .track-step.active .track-dot { border-color: var(--accent); background: var(--card); box-shadow: 0 0 0 4px rgba(0,102,255,0.15); }
    .track-step.cancelled .track-dot { border-color: #e53e3e; background: #fee2e2; }
    .track-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; margin-top: 7px; color: var(--text-muted); text-align: center; }
    .track-step.done   .track-label  { color: var(--accent); }
    .track-step.active .track-label  { color: var(--accent); }
    .track-step.cancelled .track-label { color: #e53e3e; }
    .track-date { font-size: 11px; color: var(--text-muted); margin-top: 3px; text-align: center; }

    /* ── Collapsible body ── */
    .order-body { display: none; border-top: 1px solid var(--border); }
    .order-card.open .order-body { display: block; }

    /* ── Items list ── */
    .order-items { padding: 18px 28px 0; }
    .oi-row { display: flex; align-items: center; gap: 14px; padding: 11px 0; border-bottom: 1px solid var(--border); }
    .oi-row:last-child { border-bottom: none; }
    .oi-img  { width: 58px; height: 58px; border-radius: 9px; object-fit: cover; background: var(--bg3); flex-shrink: 0; border: 1px solid var(--border); }
    .oi-name { font-family: var(--font-display); font-weight: 700; font-size: 15px; text-transform: uppercase; color: var(--text); }
    .oi-sub  { font-size: 12px; color: var(--text-muted); margin-top: 2px; }
    .oi-price { margin-left: auto; font-family: var(--font-display); font-weight: 800; font-size: 16px; color: var(--accent); white-space: nowrap; }

    /* ── Footer row: address + total ── */
    .order-foot {
      display: grid; grid-template-columns: 1fr 1fr; gap: 20px;
      padding: 20px 28px; border-top: 1px solid var(--border); margin-top: 4px;
      background: var(--bg2);
    }
    .addr-block h4, .contact-block h4 { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.07em; color: var(--text-muted); margin: 0 0 8px; }
    .addr-block p, .contact-block p { font-size: 13px; color: var(--text); margin: 0; line-height: 1.7; }
    .order-total-row { display: flex; justify-content: flex-end; align-items: center; gap: 10px; padding: 16px 28px; border-top: 2px solid var(--border); }
    .order-total-lbl { font-size: 14px; color: var(--text-muted); font-weight: 600; }
    .order-total-val { font-family: var(--font-display); font-weight: 900; font-size: 26px; color: var(--accent); }

    /* ── Empty / skeleton ── */
    .empty-state { text-align: center; padding: 90px 20px; color: var(--text-muted); }
    .skeleton { background: var(--bg3); border-radius: 16px; animation: pulse 1.5s infinite; height: 150px; margin-bottom: 18px; }
    @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:0.5} }

    @media (max-width: 640px) {
      .order-foot { grid-template-columns: 1fr; }
      .tracking-bar { padding: 16px 12px 0; }
      .track-label { font-size: 10px; }
    }
  </style>
</head>
<body>
<div id="navWrapper"></div>
<div class="page-hero" style="padding:22px 28px;">
  <div class="page-hero-inner">
    <div class="breadcrumb"><a href="index.html">Home</a><span>/</span><a href="profile.php">Profile</a><span>/</span><span>My Orders</span></div>
    <h1 class="page-title">My Orders</h1>
  </div>
</div>

<div class="container">
  <div class="filter-bar">
    <button class="filter-chip active" onclick="filterOrders('all', this)">All Orders</button>
    <button class="filter-chip" onclick="filterOrders('Processing', this)">🔵 Processing</button>
    <button class="filter-chip" onclick="filterOrders('Shipped', this)">🟡 Shipped</button>
    <button class="filter-chip" onclick="filterOrders('Delivered', this)">🟢 Delivered</button>
    <button class="filter-chip" onclick="filterOrders('Cancelled', this)">🔴 Cancelled</button>
  </div>
  <div id="ordersWrap">
    <div class="skeleton"></div>
    <div class="skeleton" style="height:120px;opacity:0.6;"></div>
    <div class="skeleton" style="height:100px;opacity:0.3;"></div>
  </div>
</div>

<script src="app.js"></script>
<script src="navbar.js"></script>
<script>
  let allOrders = [];

  document.addEventListener('DOMContentLoaded', () => {
    if (typeof injectNav !== 'undefined') injectNav('');
  });

  document.addEventListener('athlexReady', async () => {
    const data = await Store.fetchOrders();
    allOrders  = Array.isArray(data) ? data : [];
    renderOrders(allOrders);
  });

  function filterOrders(status, btn) {
    document.querySelectorAll('.filter-chip').forEach(c => c.classList.remove('active'));
    btn.classList.add('active');
    renderOrders(status === 'all' ? allOrders : allOrders.filter(o => o.status === status));
  }

  // Toggle expand/collapse
  function toggleCard(el) {
    el.closest('.order-card').classList.toggle('open');
  }

  // Build tracking timeline HTML
  function buildTracking(status, orderDate) {
    const STEPS = [
      { key: 'Processing', icon: '📋', label: 'Order Placed' },
      { key: 'Shipped',    icon: '🚚', label: 'Shipped'      },
      { key: 'Delivered',  icon: '✅', label: 'Delivered'    },
    ];
    const ORDER = ['Processing', 'Shipped', 'Delivered'];
    const currentIdx = ORDER.indexOf(status);

    if (status === 'Cancelled') {
      return `<div class="tracking-bar">
        ${STEPS.map(s => `<div class="track-step cancelled">
          <div class="track-dot">❌</div>
          <div class="track-label">${s.label}</div>
        </div>`).join('')}
      </div>
      <div style="text-align:center;padding:10px 0 18px;font-size:13px;color:#e53e3e;font-weight:600;">Order Cancelled</div>`;
    }

    return `<div class="tracking-bar">
      ${STEPS.map((s, i) => {
        const done   = i < currentIdx;
        const active = i === currentIdx;
        const cls    = done ? 'done' : active ? 'active' : '';
        return `<div class="track-step ${cls}">
          <div class="track-dot">${done ? '✓' : s.icon}</div>
          <div class="track-label">${s.label}</div>
          ${active ? `<div class="track-date">${new Date(orderDate).toLocaleDateString('en-GB',{day:'numeric',month:'short'})}</div>` : ''}
        </div>`;
      }).join('')}
    </div>`;
  }

  // Build address block from structured or legacy address
  function buildAddress(order) {
    const c = order.contact || {};
    const a = order.addressFull || {};
    const hasStructured = Object.keys(a).length > 0;

    let addrHtml = '';
    if (hasStructured) {
      const parts = [a.street, a.street2, a.city, a.district, a.province, a.postcode, a.country].filter(Boolean);
      addrHtml = parts.join('<br/>');
      if (a.postOffice) addrHtml += '<br/>PO: ' + a.postOffice;
      if (a.note) addrHtml += '<br/><em style="color:var(--text-muted);">Note: ' + a.note + '</em>';
    } else {
      addrHtml = order.address || '—';
    }

    const contactHtml = c.email
      ? `${c.firstName||''} ${c.lastName||''}<br/>${c.email}${c.phone ? '<br/>' + c.phone : ''}`
      : '—';

    return `
      <div class="addr-block">
        <h4>📍 Delivery Address</h4>
        <p>${addrHtml}</p>
      </div>
      <div class="contact-block">
        <h4>👤 Contact</h4>
        <p>${contactHtml}</p>
      </div>`;
  }

  function renderOrders(orders) {
    const el = document.getElementById('ordersWrap');
    if (!orders.length) {
      el.innerHTML = `<div class="empty-state">
        <div style="font-size:72px;opacity:0.12;margin-bottom:18px;">📦</div>
        <p style="font-size:20px;font-weight:600;margin-bottom:10px;">No orders found.</p>
        <p style="margin-bottom:24px;">Looks like you haven't placed any orders in this category.</p>
        <a href="products.html" class="btn btn-primary">Start Shopping →</a>
      </div>`;
      return;
    }

    el.innerHTML = orders.map(order => {
      const date  = new Date(order.date).toLocaleDateString('en-GB', { weekday:'short', day:'numeric', month:'long', year:'numeric' });
      const items = order.items || [];
      const statusIcon = { Processing:'🔵', Shipped:'🟡', Delivered:'🟢', Cancelled:'🔴' }[order.status] || '⚪';

      return `<div class="order-card">

        <!-- ── Clickable header ── -->
        <div class="order-card-head" onclick="toggleCard(this)">
          <div>
            <div class="order-id">${order.id}</div>
            <div class="order-meta">
              <span>📅 ${date}</span>
              <span>📦 ${items.length} item${items.length !== 1 ? 's' : ''}</span>
            </div>
          </div>
          <div style="display:flex;align-items:center;gap:12px;">
            <span class="status-pill ${order.status}">${statusIcon} ${order.status}</span>
            <span class="chevron">⌄</span>
          </div>
        </div>

        <!-- ── Tracking timeline (always visible) ── -->
        ${buildTracking(order.status, order.date)}

        <!-- ── Expandable body ── -->
        <div class="order-body">
          <!-- Items -->
          <div class="order-items">
            ${items.map(i => `
              <div class="oi-row">
                <img class="oi-img" src="${i.product?.image||''}" alt="${i.product?.name||''}"
                     onerror="this.onerror=null;this.src='https://placehold.co/58x58/eef0f4/9ca3af?text=?'">
                <div>
                  <div class="oi-name">${i.product?.name || 'Product'}</div>
                  <div class="oi-sub">${i.product?.category||''}${i.size?' · Size '+i.size:''}  ×  ${i.qty}</div>
                </div>
                <div class="oi-price">${fmt((i.product?.price||0)*i.qty)}</div>
              </div>`).join('')}
          </div>

          <!-- Address + Contact -->
          <div class="order-foot">${buildAddress(order)}</div>

          <!-- Total -->
          <div class="order-total-row">
            <span class="order-total-lbl">Order Total</span>
            <span class="order-total-val">${fmt(order.total)}</span>
          </div>
        </div>

      </div>`;
    }).join('');
  }
</script>
</body>
</html>
