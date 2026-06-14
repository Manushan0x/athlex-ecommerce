<?php

session_start();


$productId   = (int)($_GET['id'] ?? 0);
$productName = 'Product — Athlex';
$productDesc = 'Buy premium sports equipment at Athlex.';
$productImg  = '';

if ($productId > 0) {
    
    require_once __DIR__ . '/php/db.php';
    startSession(); 
    try {
        $pdo  = getDB();
        $stmt = $pdo->prepare("SELECT name, description, image FROM products WHERE id = ? LIMIT 1");
        $stmt->execute([$productId]);
        $row  = $stmt->fetch();
        if ($row) {
            $productName = htmlspecialchars($row['name']) . ' — Athlex';
            $productDesc = htmlspecialchars(substr(strip_tags($row['description']), 0, 160));
            $productImg  = htmlspecialchars($row['image']);
        }
    } catch (Exception $e) {  }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= $productName ?></title>
  <meta name="description" content="<?= $productDesc ?>"/>
  <?php if ($productImg): ?><meta property="og:image" content="<?= $productImg ?>"/><?php endif; ?>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="style.css"/>
  <style>
    .container { max-width: 1300px; margin: 0 auto; padding: 0 40px; }
    .product-detail { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; padding: 48px 0; }
    .product-gallery { position: sticky; top: 100px; align-self: flex-start; }
    .main-image { width: 100%; aspect-ratio: 1; border-radius: var(--radius-lg); overflow: hidden; background: #ffffff; margin-bottom: 14px; border: 1.5px solid var(--border); }
    .main-image img { width: 100%; height: 100%; object-fit: contain; transition: transform 0.4s; }
    .main-image:hover img { transform: scale(1.04); }
    .thumb-row { display: flex; gap: 10px; }
    .thumb { width: 72px; height: 72px; border-radius: 10px; overflow: hidden; border: 2px solid var(--border); cursor: pointer; background: #fff; transition: border-color 0.2s; }
    .thumb.active { border-color: var(--accent); }
    .thumb img { width: 100%; height: 100%; object-fit: contain; background: #fff; }
    .detail-cat { font-size: 13px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 10px; }
    .detail-name { font-family: var(--font-display); font-weight: 900; font-size: clamp(26px, 4vw, 44px); text-transform: uppercase; letter-spacing: -0.01em; color: var(--text); line-height: 1.05; margin-bottom: 14px; }
    .detail-rating { display: flex; align-items: center; gap: 10px; margin-bottom: 20px; }
    .detail-price { display: flex; align-items: baseline; gap: 12px; margin-bottom: 24px; flex-wrap: wrap; }
    .detail-price-main { font-family: var(--font-display); font-weight: 900; font-size: 40px; color: var(--accent); }
    .detail-price-old { font-size: 18px; color: var(--text-muted); text-decoration: line-through; }
    .detail-price-save { background: #fff1f1; color: #e53e3e; font-size: 13px; font-weight: 700; padding: 3px 10px; border-radius: 5px; }
    .detail-description { font-size: 15px; color: var(--text-muted); line-height: 1.75; margin-bottom: 28px; white-space: pre-line; }
    .detail-meta { display: flex; flex-direction: column; gap: 10px; margin-bottom: 28px; padding: 18px; background: var(--bg2); border-radius: 10px; border: 1px solid var(--border); }
    .detail-meta-row { display: flex; justify-content: space-between; align-items: center; font-size: 14px; }
    .detail-meta-label { color: var(--text-muted) !important; font-weight: 500; }
    .detail-meta-value { color: var(--text) !important; font-weight: 600; }
    .size-grid { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 20px; }
    .detail-size-btn { min-width: 54px; height: 48px; border-radius: 10px; border: 2px solid var(--border); background: var(--card); color: var(--text); font-family: var(--font-display); font-weight: 700; font-size: 15px; cursor: pointer; transition: all 0.15s; padding: 0 14px; }
    .detail-size-btn:hover { border-color: var(--accent); }
    .detail-size-btn.selected { border-color: var(--accent); background: var(--accent); color: #fff; }
    .qty-selector { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; }
    .qty-label { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-muted); }
    .qty-control { display: flex; align-items: center; border: 1.5px solid var(--border); border-radius: 8px; overflow: hidden; }
    .qty-control button { width: 38px; height: 38px; background: var(--bg3); border: none; cursor: pointer; font-size: 18px; font-weight: 700; color: var(--text); transition: background 0.2s; }
    .qty-control button:hover { background: var(--border); }
    .qty-control input { width: 52px; height: 38px; border: none; border-left: 1px solid var(--border); border-right: 1px solid var(--border); background: var(--card); color: var(--text); text-align: center; font-size: 15px; font-weight: 700; outline: none; }
    .detail-actions { display: flex; gap: 12px; margin-bottom: 28px; flex-wrap: wrap; }
    .detail-actions .btn { flex: 1; justify-content: center; min-width: 140px; }
    .tabs { display: flex; gap: 0; border-bottom: 2px solid var(--border); margin-bottom: 28px; }
    .tab-btn { font-family: var(--font-display); font-weight: 700; font-size: 14px; text-transform: uppercase; letter-spacing: 0.06em; color: var(--text-muted); padding: 12px 22px; border: none; background: none; cursor: pointer; border-bottom: 2px solid transparent; margin-bottom: -2px; transition: color 0.2s; }
    .tab-btn.active { color: var(--text); border-bottom-color: var(--accent); }
    .tab-panel { display: none; }
    .tab-panel.active { display: block; }
    .review-item { padding: 20px 0; border-bottom: 1px solid var(--border); }
    .review-item:last-child { border-bottom: none; }
    .review-header { display: flex; align-items: center; gap: 12px; margin-bottom: 8px; }
    .reviewer-avatar { width: 36px; height: 36px; border-radius: 50%; background: var(--accent-light, #e8f0fe); display: flex; align-items: center; justify-content: center; font-weight: 700; color: var(--accent); font-size: 14px; }
    .review-date { font-size: 12px; color: var(--text-muted); margin-left: auto; }
    .review-text { font-size: 14px; color: var(--text-muted); line-height: 1.65; }
    .loading-placeholder { text-align: center; padding: 80px; color: var(--text-muted); }
    .size-err { display: none; margin-top: 8px; font-size: 13px; color: #e53e3e; }
    @media (max-width: 900px) { .product-detail { grid-template-columns: 1fr; gap: 32px; } .product-gallery { position: static; } .container { padding: 0 20px; } }
  </style>
</head>
<body>
<div id="navWrapper"></div>

<div class="page-hero" style="padding:24px 40px;">
  <div class="page-hero-inner">
    <div class="breadcrumb" id="breadcrumb">
      <a href="index.html">Home</a><span>/</span>
      <a href="products.html">Products</a><span>/</span>
      <span id="breadcrumbName">Loading…</span>
    </div>
  </div>
</div>

<div class="container">
  <div id="productContent">
    <div class="loading-placeholder">
      <div style="font-size:40px;margin-bottom:12px;">⏳</div>
      Loading product…
    </div>
  </div>
</div>

<script src="cloudinary.js"></script>
<script src="app.js"></script>
<script src="navbar.js"></script>
<script>
  let currentProduct    = null;
  let detailSelectedSize = '';
  let detailQty          = 1;

  document.addEventListener('DOMContentLoaded', () => {
    if (typeof injectNav !== 'undefined') injectNav('products');
  });


  document.addEventListener('athlexReady', () => {
    loadProduct();
  });


  async function loadProduct() {
    const id = new URLSearchParams(location.search).get('id');
    if (!id) { showNotFound(); return; }

    
    const data = await apiCall(`php/products.php?id=${encodeURIComponent(id)}`);
    if (data.success && data.product) {
      renderProduct(data.product);
    } else {
      showNotFound();
    }
  }

  function showNotFound() {
    document.getElementById('productContent').innerHTML = `
      <div class="loading-placeholder">
        <div style="font-size:56px;opacity:0.15;margin-bottom:16px;">😕</div>
        <p style="font-size:18px;margin-bottom:20px;">Product not found.</p>
        <a href="products.html" class="btn btn-primary">Browse Products</a>
      </div>`;
  }


  function renderProduct(p) {
    currentProduct = p;
    document.title = p.name + ' — Athlex';
    document.getElementById('breadcrumbName').textContent = p.name;

    const isLiked    = Store.isWishlisted(p.id);
    const outOfStock = p.stock < 1;
    const savings    = p.oldPrice ? (p.oldPrice - p.price) : 0;
    const sizes      = Array.isArray(p.sizes) ? p.sizes.filter(s => s !== '') : [];
    const hasSizes   = sizes.length > 0;

    
    const related = Store.getProducts().filter(r => r.category === p.category && r.id !== p.id).slice(0, 4);

    document.getElementById('productContent').innerHTML = `
      <div class="product-detail">
        <!-- Gallery -->
        <div class="product-gallery">
          <div class="main-image">
            <img id="mainImg" src="${resolveImg(p.image)}" alt="${p.name}"
                 onerror="this.onerror=null;this.src='https://placehold.co/600x600/eef0f4/9ca3af?text=No+Image'"/>
          </div>
          <div class="thumb-row" id="thumbRow">
            ${buildThumbs(p)}
          </div>
        </div>

        <!-- Info -->
        <div class="product-detail-info fade-up">
          <div class="detail-cat">${p.category} &nbsp;·&nbsp; <strong>${p.brand || ''}</strong></div>
          <h1 class="detail-name">${p.name}</h1>
          <div class="detail-rating">
            ${renderStars(p.rating)}
            <span style="font-size:14px;color:var(--text-muted);">${p.rating} (${p.reviews} reviews)</span>
          </div>
          <div class="detail-price">
            <span class="detail-price-main">${fmt(p.price)}</span>
            ${p.oldPrice ? `<span class="detail-price-old">${fmt(p.oldPrice)}</span><span class="detail-price-save">Save ${fmt(savings)}</span>` : ''}
          </div>
          <p class="detail-description">${p.description}</p>
          <div class="detail-meta">
            <div class="detail-meta-row"><span class="detail-meta-label">Category</span><span class="detail-meta-value">${p.category}</span></div>
            <div class="detail-meta-row">
              <span class="detail-meta-label">Availability</span>
              <span class="detail-meta-value" style="color:${outOfStock ? '#e53e3e' : '#276749'}">
                ${outOfStock ? 'Out of Stock' : `✓ In Stock (${p.stock} left)`}
              </span>
            </div>
            <div class="detail-meta-row"><span class="detail-meta-label">SKU</span><span class="detail-meta-value">SPT-${String(p.id).padStart(4,'0')}</span></div>
          </div>

          ${hasSizes && !outOfStock ? `
          <div style="margin-bottom:20px;">
            <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.1em;color:var(--text-muted);margin-bottom:10px;">
              Select Size
              <span id="selectedSizeLabel" style="color:var(--accent);margin-left:8px;font-weight:900;"></span>
            </div>
            <div class="size-grid">
              ${sizes.map(s => `<button class="detail-size-btn" onclick="selectDetailSize(this,'${s}')">${s}</button>`).join('')}
            </div>
            <div class="size-err" id="detailSizeError">⚠️ Please select a size first.</div>
          </div>` : ''}

          ${!outOfStock ? `
          <div class="qty-selector">
            <span class="qty-label">Qty</span>
            <div class="qty-control">
              <button onclick="changeDetailQty(-1)">−</button>
              <input type="number" id="qtyInput" value="1" min="1" max="${p.stock}" oninput="detailQty=Math.max(1,Math.min(${p.stock},+this.value||1))"/>
              <button onclick="changeDetailQty(1)">+</button>
            </div>
            <span style="font-size:12px;color:var(--text-muted);">${p.stock} in stock</span>
          </div>` : ''}

          <div class="detail-actions">
            ${!outOfStock
              ? `<button class="btn btn-primary" onclick="addDetailToCart(${p.id})">
                  <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                  Add to Cart
                </button>
                <button class="btn btn-ghost" onclick="buyNow()">Buy Now →</button>`
              : `<button class="btn btn-ghost" disabled style="flex:1;opacity:0.5;cursor:not-allowed;">Out of Stock</button>`
            }
            <button class="btn btn-ghost" onclick="toggleWishlist(${p.id}, this)"
                    style="width:50px;padding:11px;flex:0 0 auto;" title="Wishlist">
              <svg width="18" height="18" fill="${isLiked ? '#e53e3e' : 'none'}" viewBox="0 0 24 24"
                   stroke="${isLiked ? '#e53e3e' : 'currentColor'}" stroke-width="2">
                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
              </svg>
            </button>
          </div>

          <div style="display:flex;align-items:center;gap:10px;font-size:13px;color:var(--text-muted);">
            <span>Share:</span>
            <button onclick="navigator.clipboard.writeText(location.href).then(()=>showToast('Link copied!','success','🔗'))"
              style="padding:6px 14px;border-radius:6px;border:1px solid var(--border);background:var(--card);font-size:12px;color:var(--text-muted);cursor:pointer;">
              Copy Link
            </button>
          </div>
        </div>
      </div>

      <!-- Tabs -->
      <div style="padding:0 0 60px;">
        <div class="tabs">
          <button class="tab-btn active" onclick="setTab('desc',this)">Description</button>
          <button class="tab-btn" onclick="setTab('reviews',this)">Reviews (${p.reviews})</button>
          <button class="tab-btn" onclick="setTab('delivery',this)">Delivery & Returns</button>
        </div>
        <div id="tab-desc" class="tab-panel active">
          <p style="font-size:15px;color:var(--text-muted);line-height:1.8;max-width:720px;">${p.description}</p>
        </div>
        <div id="tab-reviews" class="tab-panel">
          ${[
            {name:'Alex M.',  rating:5, text:'Outstanding quality — exactly as described. Arrived fast and well-packaged.', date:'2 weeks ago'},
            {name:'Sarah K.', rating:4, text:'Great value for money. Really happy with my purchase. Would definitely recommend.', date:'1 month ago'},
            {name:'Tom R.',   rating:Math.min(5,Math.round(p.rating)), text:'Been using it for a month now. Solid build quality, performs exactly as expected.', date:'3 weeks ago'},
          ].map(r => `<div class="review-item">
            <div class="review-header">
              <div class="reviewer-avatar">${r.name[0]}</div>
              <div><strong style="font-size:14px;">${r.name}</strong><br/>${renderStars(r.rating)}</div>
              <div class="review-date">${r.date}</div>
            </div>
            <p class="review-text">${r.text}</p>
          </div>`).join('')}
        </div>
        <div id="tab-delivery" class="tab-panel">
          <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:16px;max-width:700px;">
            ${[
              {icon:'🚚',title:'Free Delivery',   text:'Free on orders over $50. Standard 2–4 working days.'},
              {icon:'↩️',title:'30-Day Returns',  text:'Not happy? Return within 30 days for a full refund.'},
              {icon:'📦',title:'Secure Packaging',text:'All items packed carefully to arrive in perfect condition.'},
            ].map(i=>`<div class="card" style="padding:20px;text-align:center;"><div style="font-size:32px;margin-bottom:10px;">${i.icon}</div><h4 style="font-family:var(--font-display);font-weight:700;text-transform:uppercase;margin-bottom:8px;">${i.title}</h4><p style="font-size:13px;color:var(--text-muted);">${i.text}</p></div>`).join('')}
          </div>
        </div>
      </div>

      ${related.length ? `
      <div style="padding:60px 0;border-top:1px solid var(--border);">
        <div style="margin-bottom:24px;">
          <div class="section-label">More Like This</div>
          <h2 class="section-title">Related Products</h2>
        </div>
        <div class="products-grid-4">
          ${related.map(r => `
            <div class="product-card">
              <a href="product.php?id=${r.id}">
                <div class="product-img-wrap">
                  <img src="${resolveImg(r.image)}" alt="${r.name}" loading="lazy"
                       onerror="this.onerror=null;this.src='https://placehold.co/400x400/eef0f4/9ca3af?text=No+Image'"/>
                  ${r.badge ? `<span class="product-badge">${r.badge}</span>` : ''}
                </div>
              </a>
              <div class="product-info">
                <div class="product-cat">${r.category}</div>
                <a href="product.php?id=${r.id}"><div class="product-name">${r.name}</div></a>
                <div class="product-footer">
                  <span class="product-price">${fmt(r.price)}</span>
                  <button class="add-to-cart-btn" onclick="addToCart(${r.id})">Add</button>
                </div>
              </div>
            </div>`).join('')}
        </div>
      </div>` : ''}
    `;
  }

  // ── Helpers ─────────────────────────────────────────────────────
  function buildThumbs(p) {
    const colorImages = Array.isArray(p.colorImages) && p.colorImages.length
      ? p.colorImages.filter(v => v.image)
      : [];

    const placeholder72  = 'https://placehold.co/72x72/eef0f4/9ca3af?text=IMG';
    const placeholder700 = 'https://placehold.co/600x600/eef0f4/9ca3af?text=No+Image';

    const mainSrc = resolveImg(p.image);

    const firstThumb = `<div class="thumb active" onclick="setThumb(this,'${mainSrc}')" title="Default">
      <img src="${mainSrc}" onerror="this.onerror=null;this.src='${placeholder72}'"/>
    </div>`;

    if (!colorImages.length) return firstThumb;

    const colorThumbs = colorImages.map(v => {
      const src = resolveImg(v.image);
      return `<div class="thumb" onclick="setThumb(this,'${src}')" title="${v.color || ''}">
        <img src="${src}" onerror="this.onerror=null;this.src='${placeholder72}'" alt="${v.color || ''}"/>
      </div>`;
    }).join('');

    return firstThumb + colorThumbs;
  }

  function setThumb(thumb, src) {
    const mainImg = document.getElementById('mainImg');
    mainImg.src = src;
    mainImg.onerror = function() {
      this.onerror = null;
      this.src = 'https://placehold.co/600x600/eef0f4/9ca3af?text=No+Image';
    };
    mainImg.style.filter = '';
    document.querySelectorAll('.thumb').forEach(t => t.classList.remove('active'));
    thumb.classList.add('active');
  }

  function setTab(id, btn) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('tab-' + id)?.classList.add('active');
  }

  function changeDetailQty(delta) {
    const input = document.getElementById('qtyInput');
    if (!input) return;
    const max = currentProduct?.stock || 1;
    detailQty = Math.max(1, Math.min(max, detailQty + delta));
    input.value = detailQty;
  }

  function selectDetailSize(btn, size) {
    detailSelectedSize = size;
    document.getElementById('detailSizeError')?.style && (document.getElementById('detailSizeError').style.display = 'none');
    const lbl = document.getElementById('selectedSizeLabel'); if(lbl) lbl.textContent = size;
    document.querySelectorAll('.detail-size-btn').forEach(b => b.classList.remove('selected'));
    btn.classList.add('selected');
  }

  // FIX 2: addDetailToCart is now properly async
  async function addDetailToCart(productId) {
    if (!currentProduct) return;
    const hasSizes = Array.isArray(currentProduct.sizes) && currentProduct.sizes.filter(s => s).length > 0;
    if (hasSizes && !detailSelectedSize) {
      const errEl = document.getElementById('detailSizeError');
      if (errEl) errEl.style.display = 'block';
      showToast('Please select a size first.', 'error');
      return;
    }
    const qty = parseInt(document.getElementById('qtyInput')?.value) || detailQty || 1;
    const res = await Store.addToCart(productId, qty, detailSelectedSize);
    if (res.success) {
      updateCartBadge();
      showToast(`Added to cart!${detailSelectedSize ? ' (Size: ' + detailSelectedSize + ')' : ''}`, 'success', '🛒');
    } else {
      showToast(res.error || 'Could not add to cart.', 'error');
    }
  }

  // FIX 3: buyNow is async and redirects to checkout.php
  async function buyNow() {
    if (!currentProduct) return;
    const res = await Store.addToCart(currentProduct.id, detailQty || 1, detailSelectedSize);
    if (res.success) {
      updateCartBadge();
      window.location.href = 'checkout.php';
    } else {
      showToast(res.error || 'Could not add to cart.', 'error');
    }
  }
  // resolveImg: use Cloudinary only if it's already a full CDN URL;
  // otherwise serve the local path directly (works on localhost and shared hosting
  // where images live in /public/).
  function resolveImg(imageField) {
    if (!imageField) return '';
    if (imageField.includes('res.cloudinary.com')) return imageField;
    return imageField;
  }

</script>
</body>
</html>
