<?php
session_start();
$user = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Checkout — Athlex</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="style.css"/>
  <style>
    /* ── Layout ──────────────────────────────────────────── */
    .chk-page { background: var(--bg2); min-height: 100vh; }
    .chk-wrap  { max-width: 1140px; margin: 0 auto; padding: 0 28px 80px; }
    .chk-grid  { display: grid; grid-template-columns: 1fr 400px; gap: 28px; padding-top: 36px; }

    /* ── Step cards ──────────────────────────────────────── */
    .chk-card {
      background: var(--card); border: 1.5px solid var(--border);
      border-radius: 16px; padding: 28px 32px; box-shadow: var(--shadow);
      margin-bottom: 20px; transition: border-color 0.2s;
    }
    .chk-card:focus-within { border-color: var(--accent); }
    .chk-card-head {
      display: flex; align-items: center; gap: 14px;
      margin-bottom: 26px;
    }
    .chk-step-num {
      width: 32px; height: 32px; border-radius: 50%;
      background: var(--accent); color: #fff;
      display: flex; align-items: center; justify-content: center;
      font-family: var(--font-display); font-weight: 900; font-size: 15px;
      flex-shrink: 0;
    }
    .chk-step-title {
      font-family: var(--font-display); font-weight: 800;
      font-size: 19px; text-transform: uppercase;
      letter-spacing: 0.04em; color: var(--text);
    }
    .chk-step-sub { font-size: 13px; color: var(--text-muted); margin-top: 2px; }

    /* ── Form grid ───────────────────────────────────────── */
    .g2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .g3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px; }
    .form-label { font-size: 12px; font-weight: 700; text-transform: uppercase;
                  letter-spacing: 0.07em; color: var(--text-muted); display: block; margin-bottom: 6px; }
    .form-input, .form-select {
      width: 100%; padding: 12px 14px;
      border: 1.5px solid var(--border); border-radius: 10px;
      background: var(--bg2); color: var(--text); font-size: 15px;
      transition: border-color 0.2s, box-shadow 0.2s; outline: none;
      font-family: var(--font-body, sans-serif);
      box-sizing: border-box;
    }
    .form-input:focus, .form-select:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(0,102,255,0.1);
    }
    .form-input.error { border-color: var(--red, #e53e3e); }
    .form-group { margin-bottom: 16px; }
    .field-error { font-size: 12px; color: var(--red, #e53e3e); margin-top: 4px; display: none; }

    /* ── Payment method tiles ────────────────────────────── */
    .pay-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; margin-bottom: 24px; }
    .pay-tile {
      border: 2px solid var(--border); border-radius: 12px; padding: 16px 14px;
      cursor: pointer; text-align: center; transition: all 0.18s;
      background: var(--card);
    }
    .pay-tile:hover { border-color: var(--accent); background: var(--bg2); }
    .pay-tile.active { border-color: var(--accent); background: var(--accent-light, #e8f0fe); }
    .pay-tile-icon  { font-size: 26px; margin-bottom: 6px; }
    .pay-tile-label { font-size: 13px; font-weight: 700; color: var(--text); }
    .pay-tile-sub   { font-size: 11px; color: var(--text-muted); margin-top: 2px; }

    /* ── Card fields ──────────────────────────────────────── */
    #cardPanel { animation: fadeIn 0.2s ease; }
    @keyframes fadeIn { from { opacity:0; transform:translateY(4px); } to { opacity:1; transform:none; } }

    /* ── Order summary ────────────────────────────────────── */
    .sum-aside {
      background: var(--card); border: 1.5px solid var(--border);
      border-radius: 16px; padding: 24px 26px;
      box-shadow: var(--shadow); position: sticky; top: 90px;
    }
    .sum-title {
      font-family: var(--font-display); font-weight: 800; font-size: 18px;
      text-transform: uppercase; letter-spacing: 0.04em; color: var(--text);
      margin-bottom: 20px; padding-bottom: 14px; border-bottom: 1px solid var(--border);
    }
    .sum-item { display: flex; gap: 12px; padding: 13px 0; border-bottom: 1px solid var(--border); }
    .sum-item:last-of-type { border-bottom: none; }
    .sum-img { width: 58px; height: 58px; border-radius: 9px; object-fit: cover; background: var(--bg3); flex-shrink: 0; border: 1px solid var(--border); }
    .sum-item-name { font-family: var(--font-display); font-weight: 700; font-size: 13px; text-transform: uppercase; color: var(--text); line-height: 1.2; }
    .sum-item-meta { font-size: 12px; color: var(--text-muted); margin-top: 3px; }
    .sum-item-price { margin-left: auto; font-family: var(--font-display); font-weight: 800; font-size: 15px; color: var(--accent); white-space: nowrap; align-self: center; }
    .sum-qty-badge { display: inline-block; background: var(--accent); color: #fff; border-radius: 50%; width: 18px; height: 18px; font-size: 11px; font-weight: 700; text-align: center; line-height: 18px; margin-left: 4px; }
    .sum-totals { margin-top: 16px; border-top: 1px solid var(--border); padding-top: 14px; }
    .sum-row { display: flex; justify-content: space-between; align-items: center; padding: 6px 0; font-size: 14px; }
    .sum-row .lbl { color: var(--text-muted); }
    .sum-row .val { font-weight: 600; color: var(--text); }
    .sum-row.grand { padding-top: 14px; border-top: 2px solid var(--border); margin-top: 8px; }
    .sum-row.grand .lbl { font-family: var(--font-display); font-weight: 800; font-size: 16px; text-transform: uppercase; color: var(--text); }
    .sum-row.grand .val { font-family: var(--font-display); font-weight: 900; font-size: 24px; color: var(--accent); }
    .trust-badges { display: flex; gap: 10px; margin-top: 18px; padding-top: 16px; border-top: 1px solid var(--border); }
    .trust-item { display: flex; flex-direction: column; align-items: center; gap: 4px; flex: 1; font-size: 11px; color: var(--text-muted); text-align: center; line-height: 1.3; }
    .trust-item span:first-child { font-size: 20px; }
    .free-ship { background: #f0fff4; border: 1px solid #c6f6d5; border-radius: 9px; padding: 10px 14px; font-size: 13px; color: #276749; display: flex; align-items: center; gap: 8px; margin-top: 14px; }

    /* ── Promo code ──────────────────────────────────────── */
    .promo-row { display: flex; gap: 8px; margin-top: 12px; }
    .promo-row .form-input { margin: 0; }
    .promo-btn { flex-shrink: 0; padding: 12px 18px; background: var(--bg3); border: 1.5px solid var(--border);
                 border-radius: 10px; font-weight: 700; font-size: 13px; cursor: pointer; color: var(--text);
                 transition: all 0.2s; white-space: nowrap; }
    .promo-btn:hover { border-color: var(--accent); color: var(--accent); }
    .promo-msg { font-size: 12px; margin-top: 6px; }

    /* ── Place order button ──────────────────────────────── */
    .place-btn {
      width: 100%; padding: 18px; border-radius: 12px;
      background: var(--accent); color: #fff; border: none; cursor: pointer;
      font-family: var(--font-display); font-weight: 900; font-size: 18px;
      text-transform: uppercase; letter-spacing: 0.06em;
      transition: background 0.2s, transform 0.1s, box-shadow 0.2s;
      box-shadow: 0 4px 16px rgba(0,102,255,0.25);
      margin-top: 20px; display: flex; align-items: center; justify-content: center; gap: 10px;
    }
    .place-btn:hover { background: var(--accent-hover, #0050d0); transform: translateY(-1px); box-shadow: 0 6px 24px rgba(0,102,255,0.35); }
    .place-btn:active { transform: translateY(0); }
    .place-btn:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }
    .spinner-sm { width: 18px; height: 18px; border: 2px solid rgba(255,255,255,0.4); border-top-color: #fff; border-radius: 50%; animation: spin 0.7s linear infinite; }
    @keyframes spin { to { transform: rotate(360deg); } }
    .secure-note { text-align: center; font-size: 12px; color: var(--text-muted); margin-top: 10px; display: flex; align-items: center; justify-content: center; gap: 5px; }

    /* ── Success modal ───────────────────────────────────── */
    .modal-backdrop {
      display: none; position: fixed; inset: 0;
      background: rgba(0,0,0,0.65); z-index: 999;
      align-items: center; justify-content: center;
      backdrop-filter: blur(8px);
    }
    .modal-backdrop.show { display: flex; }
    .success-modal {
      background: var(--card); border-radius: 20px; padding: 52px 44px;
      text-align: center; max-width: 460px; width: 92%;
      box-shadow: 0 32px 80px rgba(0,0,0,0.28); animation: modalIn 0.3s ease;
    }
    @keyframes modalIn { from { transform: scale(0.92) translateY(20px); opacity: 0; } to { transform: none; opacity: 1; } }
    .success-anim { font-size: 72px; margin-bottom: 16px; animation: bounce 0.6s ease; }
    @keyframes bounce { 0%,100%{transform:scale(1)} 50%{transform:scale(1.18)} }
    .success-title { font-family: var(--font-display); font-weight: 900; font-size: 34px; text-transform: uppercase; color: var(--text); margin-bottom: 10px; }
    .success-sub { color: var(--text-muted); margin-bottom: 24px; line-height: 1.7; font-size: 15px; }
    .order-pill { display: inline-block; background: var(--accent-light, #e8f0fe); color: var(--accent); font-family: var(--font-display); font-weight: 800; font-size: 17px; padding: 10px 22px; border-radius: 50px; margin-bottom: 28px; border: 1px solid rgba(0,102,255,0.15); }
    .success-actions { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }

    /* ── Login prompt bar ────────────────────────────────── */
    .login-prompt {
      background: var(--accent-light, #e8f0fe); border: 1px solid rgba(0,102,255,0.2);
      border-radius: 10px; padding: 14px 18px; margin-bottom: 20px;
      display: flex; align-items: center; gap: 12px; font-size: 14px;
    }
    .login-prompt a { color: var(--accent); font-weight: 700; }

    /* ── Empty cart state ────────────────────────────────── */
    .empty-chk { text-align: center; padding: 80px 20px; color: var(--text-muted); }

    @media (max-width: 920px) {
      .chk-grid { grid-template-columns: 1fr; }
      .sum-aside { position: static; }
      .g2, .g3 { grid-template-columns: 1fr; }
      .pay-grid { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 480px) {
      .chk-card { padding: 20px 16px; }
      .pay-grid { grid-template-columns: 1fr 1fr; }
    }
  </style>
</head>
<body class="chk-page">
<div id="navWrapper"></div>

<div class="page-hero" style="padding:22px 28px;">
  <div class="page-hero-inner">
    <div class="breadcrumb">
      <a href="index.html">Home</a><span>/</span>
      <a href="products.html">Products</a><span>/</span>
      <span>Checkout</span>
    </div>
    <h1 class="page-title">Secure Checkout</h1>
  </div>
</div>

<div class="chk-wrap">
  <!-- Loading state -->
  <div id="loadingState" style="text-align:center;padding:80px;color:var(--text-muted);">
    <div style="font-size:40px;margin-bottom:12px;">⏳</div>Loading your cart…
  </div>

  <!-- Main checkout grid -->
  <div class="chk-grid" id="checkoutGrid" style="display:none;">

    <!-- ── LEFT: Forms  -->
    <div class="chk-main">

      <!-- Guest/Login prompt -->
      <?php if (!$user): ?>
      <div class="login-prompt">
        <span style="font-size:22px;">👤</span>
        <div>Already have an account? <a href="login.php?redirect=checkout.php">Sign in</a> to auto-fill your details and track your order.</div>
      </div>
      <?php endif; ?>

      <!-- Step 1: Contact -->
      <div class="chk-card">
        <div class="chk-card-head">
          <div class="chk-step-num">1</div>
          <div><div class="chk-step-title">Contact Information</div><div class="chk-step-sub">We'll use this to send your order confirmation.</div></div>
        </div>
        <div class="g2">
          <div class="form-group">
            <label class="form-label">First Name *</label>
            <input class="form-input" type="text" id="firstName" placeholder="John" value="<?= htmlspecialchars($user ? explode(' ', $user['name'])[0] : '') ?>" autocomplete="given-name"/>
            <div class="field-error" id="err-firstName">Please enter your first name.</div>
          </div>
          <div class="form-group">
            <label class="form-label">Last Name</label>
            <input class="form-input" type="text" id="lastName" placeholder="Doe" value="<?= htmlspecialchars($user ? (explode(' ', $user['name'], 2)[1] ?? '') : '') ?>" autocomplete="family-name"/>
          </div>
        </div>
        <div class="g2">
          <div class="form-group">
            <label class="form-label">Email Address *</label>
            <input class="form-input" type="email" id="chkEmail" placeholder="you@example.com" value="<?= htmlspecialchars($user['email'] ?? '') ?>" autocomplete="email"/>
            <div class="field-error" id="err-email">Please enter a valid email.</div>
          </div>
          <div class="form-group">
            <label class="form-label">Phone Number</label>
            <input class="form-input" type="tel" id="chkPhone" placeholder="+94 77 123 4567" autocomplete="tel"/>
          </div>
        </div>
      </div>

      <!-- Step 2: Shipping -->
      <div class="chk-card">
        <div class="chk-card-head">
          <div class="chk-step-num">2</div>
          <div><div class="chk-step-title">Shipping Address</div><div class="chk-step-sub">Where should we deliver your order?</div></div>
        </div>

        <!-- Country selector  -->
        <div class="form-group">
          <label class="form-label">Country *</label>
          <select class="form-select" id="country" autocomplete="country-name" onchange="updateAddressFields()">
            <option value="LK">Sri Lanka</option>
            <option value="IN">India</option>
            <option value="BD">Bangladesh</option>
            <option value="PK">Pakistan</option>
            <option value="GB">United Kingdom</option>
            <option value="US">United States</option>
            <option value="CA">Canada</option>
            <option value="AU">Australia</option>
            <option value="AE">United Arab Emirates</option>
            <option value="DE">Germany</option>
            <option value="FR">France</option>
            <option value="JP">Japan</option>
            <option value="SG">Singapore</option>
          </select>
        </div>

        <!-- Street -->
        <div class="form-group">
          <label class="form-label" id="lbl-street">House No. / Street Name *</label>
          <input class="form-input" type="text" id="addrStreet"
            placeholder="e.g. 45/B, Galle Road" autocomplete="address-line1"/>
          <div class="field-error" id="err-addrStreet">Please enter your street address.</div>
        </div>

        <!-- Street line 2 -->
        <div class="form-group">
          <label class="form-label" id="lbl-street2">Village / Suburb / Apartment <span style="font-weight:400;text-transform:none;letter-spacing:0;">(optional)</span></label>
          <input class="form-input" type="text" id="addrStreet2"
            placeholder="e.g. Bambalapitiya" autocomplete="address-line2"/>
        </div>

        <div class="g2">
          <!-- City / Town -->
          <div class="form-group">
            <label class="form-label" id="lbl-city">City / Town *</label>
            <input class="form-input" type="text" id="addrCity"
              placeholder="e.g. Colombo" autocomplete="address-level2"/>
            <div class="field-error" id="err-addrCity">Please enter your city.</div>
          </div>
          <!-- District -->
          <div class="form-group" id="grp-district">
            <label class="form-label" id="lbl-district">District</label>
            <input class="form-input" type="text" id="addrDistrict"
              placeholder="e.g. Colombo District" autocomplete="address-level3"/>
          </div>
        </div>

        <div class="g3">
          <!-- Province / State / Division -->
          <div class="form-group">
            <label class="form-label" id="lbl-province">Province / State *</label>
            <select class="form-select" id="addrProvince" onchange="updatePostOfficePlaceholder()">
              <option value="">— Select —</option>
            </select>
            <div class="field-error" id="err-addrProvince">Please select your province/state.</div>
          </div>
          <!-- Post Office -->
          <div class="form-group">
            <label class="form-label" id="lbl-postoffice">Post Office</label>
            <input class="form-input" type="text" id="addrPostOffice"
              placeholder="e.g. Colombo 03 Post Office"/>
          </div>
          <!-- Postal / ZIP code -->
          <div class="form-group">
            <label class="form-label" id="lbl-postcode">Postal Code *</label>
            <input class="form-input" type="text" id="addrPostcode"
              placeholder="e.g. 00300" autocomplete="postal-code" maxlength="10"/>
            <div class="field-error" id="err-addrPostcode">Please enter your postal code.</div>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Delivery Notes <span style="font-weight:400;text-transform:none;letter-spacing:0;">(optional)</span></label>
          <input class="form-input" type="text" id="deliveryNote" placeholder="Leave at door, landmarks, security gate code, etc."/>
        </div>
      </div>

      <!-- Step 3: Payment -->
      <div class="chk-card">
        <div class="chk-card-head">
          <div class="chk-step-num">3</div>
          <div><div class="chk-step-title">Payment Method</div><div class="chk-step-sub">All transactions are encrypted and secure.</div></div>
        </div>

        <div class="pay-grid">
          <div class="pay-tile active" data-method="card" onclick="selectPay(this)">
            <div class="pay-tile-icon">💳</div>
            <div class="pay-tile-label">Credit / Debit Card</div>
            <div class="pay-tile-sub">Visa, Mastercard, Amex</div>
          </div>
          <div class="pay-tile" data-method="paypal" onclick="selectPay(this)">
            <div class="pay-tile-icon">🅿️</div>
            <div class="pay-tile-label">PayPal</div>
            <div class="pay-tile-sub">Pay with PayPal balance</div>
          </div>
          <div class="pay-tile" data-method="bank" onclick="selectPay(this)">
            <div class="pay-tile-icon">🏦</div>
            <div class="pay-tile-label">Bank Transfer</div>
            <div class="pay-tile-sub">Direct bank payment</div>
          </div>
          <div class="pay-tile" data-method="cod" onclick="selectPay(this)">
            <div class="pay-tile-icon">💵</div>
            <div class="pay-tile-label">Cash on Delivery</div>
            <div class="pay-tile-sub">Pay when you receive</div>
          </div>
        </div>

        <!-- Card fields -->
        <div id="cardPanel">
          <div class="form-group">
            <label class="form-label">Card Number</label>
            <input class="form-input" type="text" id="cardNumber" placeholder="1234 5678 9012 3456" maxlength="19" oninput="fmtCard(this)" autocomplete="cc-number"/>
          </div>
          <div class="g3">
            <div class="form-group" style="grid-column:span 2;">
              <label class="form-label">Name on Card</label>
              <input class="form-input" type="text" id="cardName" placeholder="John Doe" autocomplete="cc-name"/>
            </div>
            <div class="form-group">
              <label class="form-label">Expiry</label>
              <input class="form-input" type="text" id="cardExpiry" placeholder="MM / YY" maxlength="7" oninput="fmtExpiry(this)" autocomplete="cc-exp"/>
            </div>
          </div>
          <div class="g2">
            <div class="form-group">
              <label class="form-label">CVV / CVC</label>
              <input class="form-input" type="password" id="cardCvv" placeholder="•••" maxlength="4" autocomplete="cc-csc"/>
            </div>
            <div style="display:flex;align-items:flex-end;padding-bottom:16px;">
              <div style="font-size:12px;color:var(--text-muted);line-height:1.5;">🔒 Your card details are encrypted with 256-bit SSL.</div>
            </div>
          </div>
        </div>

        <!-- Non-card notice -->
        <div id="altPayPanel" style="display:none;background:var(--bg2);border-radius:10px;padding:18px;text-align:center;border:1.5px dashed var(--border);">
          <p style="font-size:14px;color:var(--text-muted);margin:0;line-height:1.6;">
            You'll be redirected to complete payment after placing your order.<br/>
            <strong style="color:var(--text);">No card details required.</strong>
          </p>
        </div>
      </div>

      <!-- Place order -->
      <button class="place-btn" id="placeBtn" onclick="placeOrder()">
        🔒 Place Order Securely
      </button>
      <div class="secure-note">🛡️ 256-bit SSL encryption &nbsp;·&nbsp; 30-day returns &nbsp;·&nbsp; Secure checkout</div>
    </div>

    <!-- ── RIGHT: Order Summary ─────────────────────────── -->
    <div>
      <div class="sum-aside">
        <div class="sum-title">Order Summary</div>

        <!-- Cart items rendered by JS -->
        <div id="sumItems"><div style="text-align:center;padding:20px;color:var(--text-muted);font-size:13px;">Loading…</div></div>

        <!-- Promo code -->
        <div style="margin-top:16px;">
          <div class="promo-row">
            <input class="form-input" type="text" id="promoInput" placeholder="Promo / gift code" style="font-size:13px;padding:10px 12px;"/>
            <button class="promo-btn" onclick="applyPromo()">Apply</button>
          </div>
          <div class="promo-msg" id="promoMsg"></div>
        </div>

        <!-- Totals -->
        <div class="sum-totals" id="sumTotals"></div>

        <!-- Free shipping badge -->
        <div class="free-ship" id="freeShipNote" style="display:none;">
          🚚 <strong>Free delivery</strong> on this order!
        </div>

        <!-- Trust badges -->
        <div class="trust-badges">
          <div class="trust-item"><span>🔒</span><span>Secure Payment</span></div>
          <div class="trust-item"><span>↩️</span><span>30-Day Returns</span></div>
          <div class="trust-item"><span>📦</span><span>Fast Delivery</span></div>
          <div class="trust-item"><span>🏆</span><span>Quality Guarantee</span></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Empty cart state -->
  <div class="empty-chk" id="emptyState" style="display:none;">
    <div style="font-size:64px;opacity:0.15;margin-bottom:16px;">🛒</div>
    <p style="font-size:20px;margin-bottom:16px;">Your cart is empty!</p>
    <a href="products.html" class="btn btn-primary">Browse Products →</a>
  </div>
</div>

<!-- ── Success Modal  -->
<div class="modal-backdrop" id="successModal">
  <div class="success-modal">
    <div class="success-anim">🎉</div>
    <h2 class="success-title">Order Confirmed!</h2>
    <p class="success-sub">Thank you for shopping with Athlex! Your order has been placed and is being processed. You'll receive a confirmation email shortly.</p>
    <div class="order-pill" id="orderPill">Order #ATH-000000</div>
    <div class="success-actions">
      <a href="orders.php" class="btn btn-primary">View My Orders</a>
      <a href="products.html" class="btn btn-ghost">Continue Shopping</a>
    </div>
  </div>
</div>

<script src="app.js"></script>
<script src="navbar.js"></script>
<script>
  let cartData   = null;
  let discount   = 0;
  let activeMethod = 'card';

  // wait for app.js to finish loading data 
  document.addEventListener('DOMContentLoaded', () => {
    if (typeof injectNav !== 'undefined') injectNav('');
  });

  document.addEventListener('athlexReady', async () => {
    await loadCheckout();
  });

  async function loadCheckout() {
    document.getElementById('loadingState').style.display = 'block';
    document.getElementById('checkoutGrid').style.display = 'none';
    document.getElementById('emptyState').style.display = 'none';

    const data = await Store.fetchCart();
    cartData   = data;

    document.getElementById('loadingState').style.display = 'none';

    if (!data.cart || data.cart.length === 0) {
      document.getElementById('emptyState').style.display = 'block';
      return;
    }

    document.getElementById('checkoutGrid').style.display = 'grid';
    renderSummary();
  }

  // Render order summary 
  function renderSummary() {
    if (!cartData) return;
    const cart = cartData.cart || [];

    document.getElementById('sumItems').innerHTML = cart.map(item => {
      const p = item.product;
      return `<div class="sum-item">
        <img class="sum-img" src="${p.image}" alt="${p.name}" onerror="this.src='https://placehold.co/58x58/eef0f4/9ca3af?text=IMG'"/>
        <div style="flex:1;min-width:0;">
          <div class="sum-item-name">${p.name}</div>
          <div class="sum-item-meta">
            ${p.brand || p.category}${item.size ? ' · ' + item.size : ''}
            <span class="sum-qty-badge">${item.qty}</span>
          </div>
        </div>
        <div class="sum-item-price">${fmt(p.price * item.qty)}</div>
      </div>`;
    }).join('');

    updateTotals();
  }

  function updateTotals() {
    if (!cartData) return;
    const subtotal  = cartData.total || 0;
    const discounted = subtotal * (1 - discount / 100);
    const shipping  = discounted >= 50 ? 0 : 5.99;
    const total     = discounted + shipping;

    const freeNote = document.getElementById('freeShipNote');
    if (freeNote) freeNote.style.display = shipping === 0 ? 'flex' : 'none';

    document.getElementById('sumTotals').innerHTML = `
      <div class="sum-row"><span class="lbl">Subtotal</span><span class="val">${fmt(subtotal)}</span></div>
      ${discount > 0 ? `<div class="sum-row" style="color:var(--green,#276749);"><span class="lbl">Promo (${discount}% off)</span><span class="val">−${fmt(subtotal * discount / 100)}</span></div>` : ''}
      <div class="sum-row"><span class="lbl">Shipping</span><span class="val">${shipping === 0 ? '<span style="color:var(--green,#276749);font-weight:700;">FREE</span>' : fmt(shipping)}</span></div>
      <div class="sum-row grand"><span class="lbl">Total</span><span class="val">${fmt(total)}</span></div>`;
  }

  // ── Payment method ────────────────────────────────────────────
  function selectPay(tile) {
    document.querySelectorAll('.pay-tile').forEach(t => t.classList.remove('active'));
    tile.classList.add('active');
    activeMethod = tile.dataset.method;
    document.getElementById('cardPanel').style.display   = activeMethod === 'card' ? 'block' : 'none';
    document.getElementById('altPayPanel').style.display = activeMethod !== 'card' ? 'block' : 'none';
  }

  // ── Card formatters ───────────────────────────────────────────
  function fmtCard(input) {
    let v = input.value.replace(/\D/g, '').substring(0, 16);
    input.value = v.replace(/(.{4})/g, '$1 ').trim();
  }
  function fmtExpiry(input) {
    let v = input.value.replace(/\D/g, '').substring(0, 4);
    if (v.length >= 2) v = v.slice(0, 2) + ' / ' + v.slice(2);
    input.value = v;
  }

  // ── South Asian address field config ─────────────────────────
  const COUNTRY_CONFIG = {
    LK: {
      provinceLbl: 'Province *', districtLbl: 'District', cityLbl: 'City / Town *',
      streetLbl: 'House No. / Street Name *', street2Lbl: 'Village / Suburb',
      postOfficeLbl: 'Post Office', postcodeLbl: 'Postal Code *',
      postcodePattern: /^\d{5}$/, postcodePlaceholder: 'e.g. 10100',
      provinces: ['Western Province','Central Province','Southern Province','Northern Province',
        'Eastern Province','North Western Province','North Central Province',
        'Uva Province','Sabaragamuwa Province'],
    },
    IN: {
      provinceLbl: 'State *', districtLbl: 'District', cityLbl: 'City / Town *',
      streetLbl: 'House No. / Street / Area *', street2Lbl: 'Landmark / Locality',
      postOfficeLbl: 'Post Office', postcodeLbl: 'PIN Code *',
      postcodePattern: /^\d{6}$/, postcodePlaceholder: 'e.g. 400001',
      provinces: ['Andhra Pradesh','Arunachal Pradesh','Assam','Bihar','Chhattisgarh',
        'Goa','Gujarat','Haryana','Himachal Pradesh','Jharkhand','Karnataka','Kerala',
        'Madhya Pradesh','Maharashtra','Manipur','Meghalaya','Mizoram','Nagaland',
        'Odisha','Punjab','Rajasthan','Sikkim','Tamil Nadu','Telangana','Tripura',
        'Uttar Pradesh','Uttarakhand','West Bengal','Delhi','Jammu & Kashmir','Ladakh'],
    },
    BD: {
      provinceLbl: 'Division *', districtLbl: 'District / Upazila', cityLbl: 'City / Town *',
      streetLbl: 'House No. / Road / Area *', street2Lbl: 'Village / Mohalla',
      postOfficeLbl: 'Post Office', postcodeLbl: 'Postal Code *',
      postcodePattern: /^\d{4}$/, postcodePlaceholder: 'e.g. 1000',
      provinces: ['Dhaka','Chittagong','Rajshahi','Khulna','Barishal','Sylhet','Rangpur','Mymensingh'],
    },
    default: {
      provinceLbl: 'State / Province', districtLbl: 'County / Region', cityLbl: 'City *',
      streetLbl: 'Street Address *', street2Lbl: 'Apt / Suite / Unit',
      postOfficeLbl: 'Post Office', postcodeLbl: 'Postal / ZIP Code *',
      postcodePattern: null, postcodePlaceholder: 'Postal code',
      provinces: [],
    },
  };

  let _postcodePattern = null;

  function updateAddressFields() {
    const code   = document.getElementById('country').value;
    const cfg    = COUNTRY_CONFIG[code] || COUNTRY_CONFIG.default;
    _postcodePattern = cfg.postcodePattern;

    document.getElementById('lbl-street').textContent     = cfg.streetLbl;
    document.getElementById('lbl-street2').textContent    = cfg.street2Lbl + ' (optional)';
    document.getElementById('lbl-city').textContent       = cfg.cityLbl;
    document.getElementById('lbl-district').textContent   = cfg.districtLbl;
    document.getElementById('lbl-province').textContent   = cfg.provinceLbl;
    document.getElementById('lbl-postoffice').textContent = cfg.postOfficeLbl;
    document.getElementById('lbl-postcode').textContent   = cfg.postcodeLbl;
    document.getElementById('addrPostcode').placeholder   = cfg.postcodePlaceholder;

    // Rebuild province/state dropdown
    const sel = document.getElementById('addrProvince');
    sel.innerHTML = '<option value="">— Select —</option>';
    cfg.provinces.forEach(p => {
      const opt = document.createElement('option');
      opt.value = p; opt.textContent = p;
      sel.appendChild(opt);
    });

    // Show/hide district for simpler countries
    document.getElementById('grp-district').style.display =
      ['LK','IN','BD','PK'].includes(code) ? '' : 'none';
  }

  function updatePostOfficePlaceholder() {
    const code = document.getElementById('country').value;
    const prov = document.getElementById('addrProvince').value;
    if (code === 'LK' && prov) {
      document.getElementById('addrPostOffice').placeholder = `e.g. ${prov.replace(' Province','')} Main Post Office`;
    }
  }

  // Postcode live validation
  document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('addrPostcode').addEventListener('input', function() {
      if (_postcodePattern && this.value && !_postcodePattern.test(this.value)) {
        this.classList.add('error');
      } else {
        this.classList.remove('error');
      }
    });
    // Init fields for default country (Sri Lanka)
    updateAddressFields();
  });

  // ── Promo code ────────────────────────────────────────────────
  const PROMOS = { 'SPORT20': 20, 'ATHLEX10': 10, 'SAVE15': 15 };
  function applyPromo() {
    const code = document.getElementById('promoInput').value.trim().toUpperCase();
    const msg  = document.getElementById('promoMsg');
    if (PROMOS[code]) {
      discount = PROMOS[code];
      msg.style.color = 'var(--green, #276749)';
      msg.textContent = `✅ Code applied! ${discount}% off.`;
      updateTotals();
    } else {
      msg.style.color = 'var(--red, #e53e3e)';
      msg.textContent = '❌ Invalid promo code.';
    }
  }

  // ── Validation ────────────────────────────────────────────────
  function setErr(id, show, msg = '') {
    const input = document.getElementById(id);
    const err   = document.getElementById('err-' + id);
    if (!input) return true;
    if (show) {
      input.classList.add('error');
      if (err) { err.textContent = msg || err.textContent; err.style.display = 'block'; }
    } else {
      input.classList.remove('error');
      if (err) err.style.display = 'none';
    }
    return !show;
  }

  function validate() {
    let ok = true;
    ok &= setErr('firstName',     !document.getElementById('firstName').value.trim(),     'First name is required.');
    const email = document.getElementById('chkEmail').value.trim();
    ok &= setErr('email',         !email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email), 'Valid email required.');
    ok &= setErr('addrStreet',    !document.getElementById('addrStreet').value.trim(),    'Street address is required.');
    ok &= setErr('addrCity',      !document.getElementById('addrCity').value.trim(),      'City is required.');
    ok &= setErr('addrProvince',  !document.getElementById('addrProvince').value.trim(),  'Please select your province/state.');
    ok &= setErr('addrPostcode',  !document.getElementById('addrPostcode').value.trim(),  'Postal code is required.');
    return !!ok;
  }

  // ── Place order ───────────────────────────────────────────────
  async function placeOrder() {
    if (!validate()) {
      showToast('Please fill in all required fields.', 'error');
      document.querySelector('.form-input.error')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
      return;
    }

    if (!cartData || !cartData.cart.length) {
      showToast('Your cart is empty!', 'error');
      return;
    }

    const btn = document.getElementById('placeBtn');
    btn.disabled = true;
    btn.innerHTML = '<div class="spinner-sm"></div> Processing…';

    const firstName = document.getElementById('firstName').value.trim();
    const lastName  = document.getElementById('lastName').value.trim();
    const countryEl = document.getElementById('country');
    const countryName = countryEl.options[countryEl.selectedIndex].text;

    const addressPayload = {
      street:     document.getElementById('addrStreet').value.trim(),
      street2:    document.getElementById('addrStreet2').value.trim(),
      city:       document.getElementById('addrCity').value.trim(),
      district:   document.getElementById('addrDistrict').value.trim(),
      province:   document.getElementById('addrProvince').value.trim(),
      postOffice: document.getElementById('addrPostOffice').value.trim(),
      postcode:   document.getElementById('addrPostcode').value.trim(),
      country:    countryName,
      countryCode: countryEl.value,
      note:       document.getElementById('deliveryNote').value.trim(),
    };

    const contactPayload = {
      firstName, lastName,
      email: document.getElementById('chkEmail').value.trim(),
      phone: document.getElementById('chkPhone').value.trim(),
    };

    const subtotal   = cartData.total;
    const discounted = subtotal * (1 - discount / 100);
    const shipping   = discounted >= 50 ? 0 : 5.99;
    const total      = discounted + shipping;

    const res = await Store.placeOrder(
      addressPayload,
      cartData.cart.map(i => ({
        key: i.key, productId: i.productId, qty: i.qty, size: i.size,
        product: { name: i.product.name, price: i.product.price, image: i.product.image }
      })),
      parseFloat(total.toFixed(2)),
      contactPayload
    );

    btn.disabled = false;
    btn.innerHTML = '🔒 Place Order Securely';

    if (res.success) {
      document.getElementById('orderPill').textContent = 'Order ' + res.orderId;
      document.getElementById('successModal').classList.add('show');
      updateCartBadge();
    } else {
      showToast(res.error || 'Order failed. Please try again.', 'error');
    }
  }
</script>
</body>
</html>
