<?php
session_start();
$user = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8"/><meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Wishlist — Athlex</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="style.css"/>
  <style>
    .container { max-width: 1200px; margin: 0 auto; padding: 0 28px 80px; }
    .wish-head { display: flex; align-items: center; justify-content: space-between; padding: 28px 0 20px; }
    .wish-title { font-family: var(--font-display); font-weight: 900; font-size: 28px; text-transform: uppercase; color: var(--text); }
    .wish-count { font-size: 14px; color: var(--text-muted); margin-top: 4px; }
    .wish-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 20px; }
    .wish-card {
      background: var(--card); border: 1.5px solid var(--border); border-radius: 16px; overflow: hidden;
      box-shadow: var(--shadow); transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
    }
    .wish-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-lg); border-color: var(--accent); }
    .wish-img-wrap { position: relative; aspect-ratio: 1; overflow: hidden; background: var(--bg3); }
    .wish-img-wrap img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.35s; }
    .wish-card:hover .wish-img-wrap img { transform: scale(1.04); }
    .wish-remove {
      position: absolute; top: 10px; right: 10px;
      width: 32px; height: 32px; border-radius: 50%;
      background: rgba(0,0,0,0.55); color: #fff; border: none;
      cursor: pointer; font-size: 14px; display: flex; align-items: center; justify-content: center;
      transition: background 0.15s; backdrop-filter: blur(4px);
    }
    .wish-remove:hover { background: var(--red, #e53e3e); }
    .wish-badge { position: absolute; top: 10px; left: 10px; }
    .wish-info { padding: 16px 18px 18px; }
    .wish-cat { font-size: 11px; text-transform: uppercase; letter-spacing: 0.1em; color: var(--text-muted); font-weight: 700; margin-bottom: 5px; }
    .wish-name { font-family: var(--font-display); font-weight: 800; font-size: 16px; text-transform: uppercase; color: var(--text); line-height: 1.2; margin-bottom: 10px; }
    .wish-price-row { display: flex; align-items: center; gap: 8px; margin-bottom: 14px; }
    .wish-price { font-family: var(--font-display); font-weight: 900; font-size: 20px; color: var(--accent); }
    .wish-old-price { font-size: 13px; color: var(--text-muted); text-decoration: line-through; }
    .wish-actions { display: flex; gap: 8px; }
    .wish-actions .btn { flex: 1; justify-content: center; font-size: 13px; padding: 10px 12px; }
    .empty-wish { text-align: center; padding: 90px 20px; color: var(--text-muted); }
    .empty-wish .empty-icon { font-size: 72px; opacity: 0.12; margin-bottom: 18px; }
    .login-prompt { background: var(--accent-light, #e8f0fe); border: 1px solid rgba(0,102,255,0.2); border-radius: 10px; padding: 16px 20px; margin: 20px 0; font-size: 14px; display: flex; align-items: center; gap: 12px; }
    .login-prompt a { color: var(--accent); font-weight: 700; }
  </style>
</head>
<body>
<div id="navWrapper"></div>
<div class="page-hero" style="padding:22px 28px;">
  <div class="page-hero-inner">
    <div class="breadcrumb"><a href="index.html">Home</a><span>/</span><span>Wishlist</span></div>
    <h1 class="page-title">My Wishlist</h1>
  </div>
</div>

<div class="container">
  <?php if (!$user): ?>
  <div class="login-prompt">
    <span style="font-size:22px;">❤️</span>
    <div>Please <a href="login.php?redirect=wishlist.php">sign in</a> to see your saved wishlist items across devices.</div>
  </div>
  <?php endif; ?>

  <div class="wish-head">
    <div>
      <div class="wish-title">Saved Items</div>
      <div class="wish-count" id="wishCount">Loading…</div>
    </div>
    <button class="btn btn-ghost btn-sm" id="clearAllBtn" onclick="clearAll()" style="display:none;">Clear All</button>
  </div>

  <div id="wishGrid"><div style="text-align:center;padding:40px;color:var(--text-muted);">Loading your wishlist…</div></div>
</div>

<script src="cloudinary.js"></script>
<script src="app.js"></script>
<script src="navbar.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    if (typeof injectNav !== 'undefined') injectNav('');
  });

  document.addEventListener('athlexReady', async () => {
    const data = await Store.fetchWishlist();
    render(data.wishlist || []);
  });

  function render(items) {
    const grid  = document.getElementById('wishGrid');
    const count = document.getElementById('wishCount');
    const clear = document.getElementById('clearAllBtn');
    count.textContent = items.length + ' item' + (items.length !== 1 ? 's' : '') + ' saved';

    if (!items.length) {
      clear.style.display = 'none';
      grid.innerHTML = `<div class="empty-wish">
        <div class="empty-icon">❤️</div>
        <p style="font-size:20px;font-weight:600;margin-bottom:10px;">Your wishlist is empty.</p>
        <p style="margin-bottom:24px;">Browse products and tap the ❤️ to save your favourites.</p>
        <a href="products.html" class="btn btn-primary">Browse Products →</a>
      </div>`;
      return;
    }

    clear.style.display = 'inline-flex';
    grid.innerHTML = `<div class="wish-grid">${items.map(p => `
      <div class="wish-card fade-up" id="wc-${p.id}">
        <div class="wish-img-wrap">
          <a href="product.php?id=${p.id}">
            <img src="${p.image}" alt="${p.name}" loading="lazy" onerror="this.src='https://placehold.co/400x400/eef0f4/9ca3af?text=No+Image'"/>
          </a>
          ${p.badge ? `<span class="product-badge wish-badge">${p.badge}</span>` : ''}
          <button class="wish-remove" onclick="removeItem(${p.id})" title="Remove from wishlist">✕</button>
        </div>
        <div class="wish-info">
          <div class="wish-cat">${p.category} · ${p.brand || ''}</div>
          <a href="product.php?id=${p.id}" style="text-decoration:none;"><div class="wish-name">${p.name}</div></a>
          <div class="wish-price-row">
            <span class="wish-price">${fmt(p.price)}</span>
            ${p.oldPrice ? `<span class="wish-old-price">${fmt(p.oldPrice)}</span>` : ''}
          </div>
          <div class="wish-actions">
            <button class="btn btn-primary" onclick="addToCart(${p.id})">🛒 Add to Cart</button>
            <button class="btn btn-ghost" onclick="removeItem(${p.id})">✕</button>
          </div>
        </div>
      </div>`).join('')}</div>`;
  }

  async function removeItem(id) {
    const card = document.getElementById('wc-' + id);
    if (card) { card.style.opacity = '0.4'; card.style.pointerEvents = 'none'; }
    const res = await Store.toggleWishlist(id);
    if (res.success) {
      const data = await Store.fetchWishlist();
      render(data.wishlist || []);
      showToast('Removed from wishlist', 'info', '🤍');
    }
  }

  async function clearAll() {
    if (!confirm('Remove all items from your wishlist?')) return;
    // Fetch current wishlist IDs via public API, then remove all
    const data = await Store.fetchWishlist();
    const ids = (data.ids || []).slice();
    for (const id of ids) await Store.toggleWishlist(id);
    render([]);
    showToast('Wishlist cleared', 'info', '🗑️');
  }
</script>
</body>
</html>
