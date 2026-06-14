

// ── API BASE 
const API = {
  auth:     'php/auth.php',
  products: 'php/products.php',
  cart:     'php/cart_api.php',
  orders:   'php/orders.php',
  wishlist: 'php/wishlist_api.php',
  profile:  'php/profile_api.php',
};

// ── GENERIC FETCH HELPER 
async function apiCall(url, options = {}) {
  try {
    const res = await fetch(url, {
      headers: { 'Content-Type': 'application/json', ...(options.headers || {}) },
      ...options,
    });
    return await res.json();
  } catch (e) {
    console.error('API error:', url, e);
    return { success: false, error: 'Network error.' };
  }
}


//  STORE  — thin wrappers around the PHP APIs

const Store = {

  // ── Products 
  _productCache: null,

  async fetchProducts(filters = {}) {
    const params = new URLSearchParams(filters);
    const data   = await apiCall(`${API.products}?${params}`);
    if (data.success) {
      this._productCache = data.products;
      return data.products;
    }
    return [];
  },

  async fetchProduct(id) {
    const data = await apiCall(`${API.products}?id=${id}`);
    return data.success ? data.product : null;
  },

  // Synchronous fallback used by legacy inline scripts
  getProducts() { return this._productCache || []; },
  getProduct(id) { return (this._productCache || []).find(p => p.id === +id) || null; },

  // Pre-load products into cache (called on DOMContentLoaded)
  async preloadProducts() {
    if (!this._productCache) await this.fetchProducts();
  },

  // ── Auth 
  _currentUser: null,

  async fetchCurrentUser() {
    const data = await apiCall(`${API.auth}?action=me`);
    this._currentUser = data.success ? data.user : null;
    return this._currentUser;
  },

  getCurrentUser() { return this._currentUser; },

  async login(email, password) {
    const data = await apiCall(`${API.auth}?action=login`, {
      method: 'POST',
      body: JSON.stringify({ email, password }),
    });
    if (data.success) this._currentUser = data.user;
    return data;
  },

  async register(name, email, password, confirm) {
    const data = await apiCall(`${API.auth}?action=register`, {
      method: 'POST',
      body: JSON.stringify({ name, email, password, confirm }),
    });
    if (data.success) this._currentUser = data.user;
    return data;
  },

  async logout() {
    await apiCall(`${API.auth}?action=logout`, { method: 'POST' });
    this._currentUser = null;
    this._cartCache   = null;
    window.location.href = 'index.html';
  },

  // ── Cart 
  _cartCache: null,

  async fetchCart() {
    const data = await apiCall(API.cart);
    if (data.success) this._cartCache = data;
    return data.success ? data : { cart: [], count: 0, total: 0 };
  },

  getCart()      { return this._cartCache?.cart  || []; },
  getCartCount() { return this._cartCache?.count || 0; },
  getCartTotal() { return this._cartCache?.total || 0; },

  async addToCart(productId, qty = 1, size = '') {
    const data = await apiCall(`${API.cart}?action=add`, {
      method: 'POST',
      body: JSON.stringify({ productId: +productId, qty, size }),
    });
    if (data.success) this._cartCache = data;
    return data;
  },

  async updateCartQty(key, qty) {
    const data = await apiCall(`${API.cart}?action=update`, {
      method: 'POST',
      body: JSON.stringify({ key, qty }),
    });
    if (data.success) this._cartCache = data;
    return data;
  },

  async removeFromCart(key) {
    const data = await apiCall(`${API.cart}?action=remove`, {
      method: 'POST',
      body: JSON.stringify({ key }),
    });
    if (data.success) this._cartCache = data;
    return data;
  },

  async clearCart() {
    const data = await apiCall(`${API.cart}?action=clear`, { method: 'POST' });
    if (data.success) this._cartCache = { cart: [], count: 0, total: 0 };
    return data;
  },

  // ── Wishlist 
  _wishlistIds: [],

  async fetchWishlist() {
    const data = await apiCall(API.wishlist);
    if (data.success) this._wishlistIds = data.ids || [];
    return data.success ? data : { wishlist: [], ids: [] };
  },

  isWishlisted(pid) { return this._wishlistIds.includes(+pid); },

  async toggleWishlist(productId) {
    const data = await apiCall(`${API.wishlist}?action=toggle`, {
      method: 'POST',
      body: JSON.stringify({ productId: +productId }),
    });
    if (data.success) {
      if (data.added) {
        if (!this._wishlistIds.includes(+productId)) this._wishlistIds.push(+productId);
      } else {
        this._wishlistIds = this._wishlistIds.filter(id => id !== +productId);
      }
    }
    return data;
  },

  // ── Orders 
  async placeOrder(address, items, total, contact) {
    const data = await apiCall(API.orders, {
      method: 'POST',
      body: JSON.stringify({ address, items, total, ...contact }),
    });
    if (data.success) await this.clearCart();
    return data;
  },

  async fetchOrders() {
    const data = await apiCall(API.orders);
    return data.success ? data.orders : [];
  },
};


//  UI HELPERS


// ── Toast
function showToast(msg, type = 'info', icon = null) {
  let c = document.getElementById('toastContainer');
  if (!c) {
    c = document.createElement('div');
    c.id = 'toastContainer';
    c.className = 'toast-container';
    document.body.appendChild(c);
  }
  const icons = { success: '✅', error: '❌', info: 'ℹ️' };
  const t = document.createElement('div');
  t.className = `toast ${type}`;
  t.innerHTML = `<span class="toast-icon">${icon || icons[type] || 'ℹ️'}</span><span class="toast-msg">${msg}</span>`;
  c.appendChild(t);
  setTimeout(() => {
    t.style.cssText += 'opacity:0;transform:translateX(40px);transition:0.3s;';
    setTimeout(() => t.remove(), 300);
  }, 3000);
}

// ── Theme 
function initTheme() {
  const s   = localStorage.getItem('Athlex_theme') || 'light';
  document.documentElement.setAttribute('data-theme', s);
  const btn = document.getElementById('themeBtn');
  if (btn) btn.textContent = s === 'dark' ? '☀️' : '🌙';
}
function toggleTheme() {
  const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
  const next   = isDark ? 'light' : 'dark';
  document.documentElement.setAttribute('data-theme', next);
  localStorage.setItem('Athlex_theme', next);
  const btn = document.getElementById('themeBtn');
  if (btn) btn.textContent = next === 'dark' ? '☀️' : '🌙';
}

// ── Cart badge 
function updateCartBadge() {
  const count = Store.getCartCount();
  document.querySelectorAll('.cart-badge').forEach(el => {
    el.textContent = count;
    el.style.display = count ? 'flex' : 'none';
  });
}

// ── Nav auth state 
function updateNavAuth() {
  const user = Store.getCurrentUser();
  const ll   = document.getElementById('navLoginLink');
  const um   = document.getElementById('navUserMenu');
  const un   = document.getElementById('navUserName');
  if (ll) ll.style.display = user ? 'none' : 'flex';
  if (um) um.style.display = user ? 'flex' : 'none';
  if (un && user) un.textContent = user.name.split(' ')[0];
}

// ── Misc helpers 
function renderStars(rating, max = 5) {
  let h = '<div class="stars">';
  for (let i = 1; i <= max; i++)
    h += `<span class="star ${i <= Math.round(rating) ? 'filled' : ''}">★</span>`;
  return h + '</div>';
}
function fmt(n) { return '$' + Number(n).toFixed(2); }

// ── Logout 
async function doLogout() {
  await Store.logout();
}


//  SIZE PICKER MODAL  (product cards quick-add)

let selectedSize = '';

async function addToCart(productId) {
  // Ensure cache loaded
  if (!Store._productCache) await Store.preloadProducts();
  const p = Store.getProduct(productId);
  if (!p) return;

  if (!p.sizes || p.sizes.length === 0 || (p.sizes.length === 1 && p.sizes[0] === '')) {
    const res = await Store.addToCart(productId, 1, '');
    if (res.success) { updateCartBadge(); showToast('Added to cart!', 'success', '🛒'); }
    else showToast(res.error || 'Out of stock!', 'error');
    return;
  }
  showSizePicker(p);
}

function showSizePicker(product) {
  document.getElementById('sizePickerModal')?.remove();
  selectedSize = '';
  const modal = document.createElement('div');
  modal.id = 'sizePickerModal';
  modal.style.cssText = 'position:fixed;inset:0;background:rgba(0,0,0,0.55);z-index:900;display:flex;align-items:center;justify-content:center;backdrop-filter:blur(6px);';
  modal.innerHTML = `
    <div style="background:var(--card);border:1.5px solid var(--border);border-radius:18px;padding:32px;width:90%;max-width:420px;box-shadow:0 20px 60px rgba(0,0,0,0.2);animation:modalIn 0.25s ease;">
      <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:6px;">
        <div>
          <div style="font-family:var(--font-display);font-weight:900;font-size:22px;text-transform:uppercase;color:var(--text);">Select Size</div>
          <div style="font-size:13px;color:var(--text-muted);margin-top:2px;">${product.name} &nbsp;·&nbsp; ${product.brand || ''}</div>
        </div>
        <button onclick="document.getElementById('sizePickerModal').remove()" style="width:32px;height:32px;border-radius:7px;background:var(--bg3);border:1px solid var(--border);cursor:pointer;font-size:15px;color:var(--text-muted);">✕</button>
      </div>
      <div style="margin:20px 0 6px;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.1em;color:var(--text-muted);">Available Sizes</div>
      <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px;" id="sizeOptions">
        ${product.sizes.map(s => `
          <button onclick="selectSize(this,'${s}')" class="size-opt"
            style="min-width:56px;height:50px;border-radius:10px;border:2px solid var(--border);
                   background:var(--card);color:var(--text);font-family:var(--font-display);
                   font-weight:700;font-size:16px;cursor:pointer;transition:all 0.15s;padding:0 14px;">${s}</button>`).join('')}
      </div>
      <div style="display:flex;align-items:center;gap:14px;margin-bottom:8px;">
        <span style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;color:var(--text-muted);">Quantity</span>
        <div style="display:flex;align-items:center;border:1.5px solid var(--border);border-radius:8px;overflow:hidden;">
          <button onclick="changePQty(-1)" style="width:38px;height:38px;background:var(--bg3);border:none;cursor:pointer;font-size:18px;font-weight:700;color:var(--text);">−</button>
          <input id="pickerQty" type="number" value="1" min="1" max="${product.stock}"
                 style="width:50px;height:38px;border:none;border-left:1px solid var(--border);border-right:1px solid var(--border);background:var(--card);color:var(--text);text-align:center;font-size:15px;font-weight:700;outline:none;"/>
          <button onclick="changePQty(1)" style="width:38px;height:38px;background:var(--bg3);border:none;cursor:pointer;font-size:18px;font-weight:700;color:var(--text);">+</button>
        </div>
        <span style="font-size:12px;color:var(--text-muted);">${product.stock} in stock</span>
      </div>
      <div id="sizeError" style="display:none;background:var(--red-light,#fff1f1);color:var(--red,#e53e3e);border-radius:7px;padding:10px 14px;font-size:13px;margin-bottom:14px;">⚠️ Please select a size to continue</div>
      <button onclick="confirmAddToCart(${product.id})"
        style="width:100%;padding:15px;border-radius:10px;background:var(--accent);color:#fff;
               font-family:var(--font-display);font-weight:800;font-size:16px;text-transform:uppercase;
               letter-spacing:0.06em;border:none;cursor:pointer;transition:background 0.2s;margin-top:6px;"
        onmouseover="this.style.background='var(--accent-hover,#0050d0)'"
        onmouseout="this.style.background='var(--accent)'">
        🛒 &nbsp;Add to Cart — ${fmt(product.price)}
      </button>
    </div>`;
  document.body.appendChild(modal);
  modal.addEventListener('click', e => { if (e.target === modal) modal.remove(); });
}

function selectSize(btn, size) {
  selectedSize = size;
  document.getElementById('sizeError').style.display = 'none';
  document.querySelectorAll('.size-opt').forEach(b => {
    b.style.borderColor = 'var(--border)'; b.style.background = 'var(--card)'; b.style.color = 'var(--text)';
  });
  btn.style.borderColor = 'var(--accent)'; btn.style.background = 'var(--accent)'; btn.style.color = '#fff';
}
function changePQty(delta) {
  const input = document.getElementById('pickerQty'); if (!input) return;
  input.value = Math.max(1, Math.min(99, (+input.value || 1) + delta));
}
async function confirmAddToCart(productId) {
  if (!selectedSize) { document.getElementById('sizeError').style.display = 'block'; return; }
  const qty = parseInt(document.getElementById('pickerQty').value) || 1;
  const res = await Store.addToCart(productId, qty, selectedSize);
  if (res.success) {
    updateCartBadge();
    showToast(`Added! Size: ${selectedSize}`, 'success', '🛒');
    selectedSize = '';
    document.getElementById('sizePickerModal')?.remove();
  } else { showToast(res.error || 'Out of stock!', 'error'); }
}


//  WISHLIST

async function toggleWishlist(productId, btn) {
  if (!Store.getCurrentUser()) {
    showToast('Please login to save items to your wishlist.', 'info', '❤️');
    setTimeout(() => window.location.href = 'login.php?redirect=' + encodeURIComponent(location.href), 1200);
    return;
  }
  const res = await Store.toggleWishlist(productId);
  if (res.success) {
    if (btn) {
      const svg = btn.querySelector('svg');
      if (svg) {
        svg.setAttribute('fill', res.added ? 'var(--red,#e53e3e)' : 'none');
        svg.setAttribute('stroke', res.added ? 'var(--red,#e53e3e)' : 'currentColor');
      }
    }
    showToast(res.added ? 'Added to wishlist!' : 'Removed from wishlist', res.added ? 'success' : 'info', res.added ? '❤️' : '🤍');
  } else {
    showToast(res.error || 'Failed to update wishlist.', 'error');
  }
}


//  CART SIDEBAR

async function buildCartSidebar() {
  const sidebar = document.getElementById('cartSidebar'); if (!sidebar) return;
  const itemsEl = sidebar.querySelector('.cart-items');
  const footerEl = sidebar.querySelector('.cart-footer');
  if (!itemsEl) return;

  // Show loading
  itemsEl.innerHTML = '<div style="text-align:center;padding:40px;color:var(--text-muted);">Loading cart…</div>';

  const cartData = await Store.fetchCart();
  const cart     = cartData.cart || [];

  if (!cart.length) {
    itemsEl.innerHTML = `<div class="cart-empty-state">
      <div class="empty-icon">🛒</div>
      <p>Your cart is empty</p>
      <a href="products.html" class="btn btn-primary btn-sm" style="margin-top:8px;">Browse Products</a>
    </div>`;
    if (footerEl) footerEl.style.display = 'none';
    updateCartBadge();
    return;
  }

  if (footerEl) footerEl.style.display = 'block';
  itemsEl.innerHTML = cart.map(item => {
    const p = item.product;
    return `<div class="cart-item">
      <img class="cart-item-img" src="${p.image}" alt="${p.name}" onerror="this.onerror=null;this.src='https://placehold.co/70x70/eef0f4/9ca3af?text=IMG'"/>
      <div class="cart-item-info">
        <div class="cart-item-name">${p.name}</div>
        <div class="cart-item-cat">${p.brand || p.category}${item.size ? ' · <strong>' + item.size + '</strong>' : ''}</div>
        <div class="cart-item-controls">
          <button class="qty-btn" onclick="changeCartQty('${item.key}',${item.qty - 1})">−</button>
          <span class="qty-num">${item.qty}</span>
          <button class="qty-btn" onclick="changeCartQty('${item.key}',${item.qty + 1})">+</button>
          <button class="cart-item-remove" onclick="removeCartItem('${item.key}')">✕</button>
        </div>
      </div>
      <div class="cart-item-price">${fmt(p.price * item.qty)}</div>
    </div>`;
  }).join('');

  if (footerEl) {
    const total    = cartData.total || 0;
    const shipping = total >= 50 ? 0 : 5.99;
    footerEl.innerHTML = `
      <div class="cart-total-row"><span class="cart-total-label">Subtotal</span><span class="cart-total-price">${fmt(total)}</span></div>
      <a href="checkout.php" class="btn btn-primary btn-full" style="margin-bottom:10px;">Checkout →</a>
      <button class="btn btn-ghost btn-full btn-sm" onclick="toggleCart()">Continue Shopping</button>`;
  }
  updateCartBadge();
}

async function changeCartQty(key, qty) {
  await Store.updateCartQty(key, qty);
  buildCartSidebar();
}
async function removeCartItem(key) {
  await Store.removeFromCart(key);
  buildCartSidebar();
  showToast('Removed from cart', 'info', '🗑️');
}
function toggleCart() {
  document.getElementById('overlay')?.classList.toggle('open');
  const sidebar = document.getElementById('cartSidebar');
  if (sidebar) {
    sidebar.classList.toggle('open');
    if (sidebar.classList.contains('open')) buildCartSidebar();
  }
}


//  BOOT

document.addEventListener('DOMContentLoaded', async () => {
  initTheme();

  // Load user session, cart, and products in parallel
  await Promise.all([
    Store.fetchCurrentUser(),
    Store.fetchCart(),
    Store.preloadProducts(),
  ]);

  // If logged in, also load wishlist IDs for heart icons
  if (Store.getCurrentUser()) {
    Store.fetchWishlist().catch(() => {});
  }

  updateCartBadge();
  updateNavAuth();

  // Fire custom event so pages know data is ready
  document.dispatchEvent(new CustomEvent('athlexReady'));
});
