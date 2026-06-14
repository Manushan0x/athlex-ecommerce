/* navbar.js — injects shared nav; login link → login.php */
function injectNav(activePage) {
  const nav = `
  <div class="announcement-bar">
    🎉 Free shipping on orders over $50 <span>|</span> Use code <strong>SPORT20</strong> for 20% off
  </div>
  <nav>
    <div class="nav-top">
      <a href="index.html" class="logo">Ath<em>lex</em></a>
      <div class="nav-search">
        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
        <input type="text" placeholder="Search products…" id="navSearchInput" onkeydown="handleNavSearch(event)" />
      </div>
      <div class="nav-actions">
        <button class="icon-btn" onclick="toggleTheme()" id="themeBtn" title="Toggle dark mode">🌙</button>
        <a href="wishlist.php" class="nav-btn" title="Wishlist">
          <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
          Wishlist
        </a>
        <a href="login.php" class="nav-btn" id="navLoginLink">
          <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          Login
        </a>
        <div class="nav-btn" id="navUserMenu" style="display:none; position:relative; cursor:pointer;" onclick="toggleUserDropdown()">
          <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          <span id="navUserName">User</span> ▾
          <div id="userDropdown" style="display:none; position:absolute; top:110%; right:0; background:var(--card); border:1px solid var(--border); border-radius:10px; padding:8px; min-width:160px; box-shadow:var(--shadow-lg); z-index:300;">
            <a href="profile.php" style="display:flex;align-items:center;gap:8px;padding:10px 12px;border-radius:7px;font-size:14px;color:var(--text);transition:background 0.2s;" onmouseover="this.style.background='var(--bg3)'" onmouseout="this.style.background=''">👤 My Profile</a>
            <a href="orders.php" style="display:flex;align-items:center;gap:8px;padding:10px 12px;border-radius:7px;font-size:14px;color:var(--text);transition:background 0.2s;" onmouseover="this.style.background='var(--bg3)'" onmouseout="this.style.background=''">📦 My Orders</a>
            <hr style="border:none;border-top:1px solid var(--border);margin:6px 0;">
            <a href="#" onclick="doLogout()" style="display:flex;align-items:center;gap:8px;padding:10px 12px;border-radius:7px;font-size:14px;color:var(--red,#e53e3e);transition:background 0.2s;" onmouseover="this.style.background='var(--red-light,#fff1f1)'" onmouseout="this.style.background=''">🚪 Logout</a>
          </div>
        </div>
        <button class="icon-btn cart-btn" onclick="toggleCart()" title="Cart" style="position:relative;">
          <svg width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
          <span class="cart-badge" id="cartBadge" style="display:none;">0</span>
        </button>
      </div>
    </div>
    <div class="sub-nav">
      <a href="products.html" class="${activePage==='products'?'active':''}">All Products</a>
      <a href="products.html?cat=Football"  class="${activePage==='football' ?'active':''}">Football</a>
      <a href="products.html?cat=Cricket"   class="${activePage==='cricket'  ?'active':''}">Cricket</a>
      <a href="products.html?cat=Running"   class="${activePage==='running'  ?'active':''}">Running</a>
      <a href="products.html?cat=Lifestyle" class="${activePage==='lifestyle'?'active':''}">Life Style</a>
      <a href="products.html?sale=1" class="deals">🔥 Deals</a>
    </div>
  </nav>
  <div class="overlay" id="overlay" onclick="closeAll()"></div>
  <div class="cart-sidebar" id="cartSidebar">
    <div class="sidebar-header">
      <h3>Your Cart</h3>
      <button class="sidebar-close" onclick="toggleCart()">✕</button>
    </div>
    <div class="cart-items"></div>
    <div class="cart-footer"></div>
  </div>`;

  const wrapper = document.getElementById('navWrapper');
  if (wrapper) {
    wrapper.innerHTML = nav;
    
    if (typeof updateNavAuth !== 'undefined') updateNavAuth();
    if (typeof updateCartBadge !== 'undefined') updateCartBadge();
  } else {
    
    initTheme();
    if (typeof updateNavAuth !== 'undefined') updateNavAuth();
    if (typeof updateCartBadge !== 'undefined') updateCartBadge();
    return;
  }

  initTheme();
  updateCartBadge();
  updateNavAuth();
}


function toggleUserDropdown() {
  const d = document.getElementById('userDropdown');
  if (d) d.style.display = d.style.display === 'none' ? 'block' : 'none';
}
function closeAll() {
  document.getElementById('overlay')?.classList.remove('open');
  document.getElementById('cartSidebar')?.classList.remove('open');
  const d = document.getElementById('userDropdown');
  if (d) d.style.display = 'none';
}
function handleNavSearch(e) {
  if (e.key === 'Enter') {
    const q = document.getElementById('navSearchInput')?.value.trim();
    if (q) window.location.href = 'products.html?q=' + encodeURIComponent(q);
  }
}
