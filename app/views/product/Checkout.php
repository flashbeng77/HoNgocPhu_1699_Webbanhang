<?php include 'app/views/shares/header.php'; ?>
<?php
// Tính tổng giỏ hàng
$grandTotal = 0;
$cartItems  = $_SESSION['cart'] ?? [];
foreach ($cartItems as $item) {
    $grandTotal += (float)$item['price'] * (int)$item['quantity'];
}
$orderRef = 'DH-' . date('ymd') . '-' . rand(1000, 9999);

// Thông tin ngân hàng (tuỳ chỉnh tại đây)
$bankId      = '970436';          // Vietcombank
$bankAccount = '1234567890';
$bankName    = 'SHOP HANG HOA';
$bankBranch  = 'Vietcombank (VCB)';
$momoPhone   = '0901234567';
?>

<div class="page-header">
  <h1><i class="fas fa-credit-card" style="color:var(--gold);margin-right:10px;"></i>Thanh toán</h1>
</div>

<form method="POST" action="/Product/processCheckout" id="checkoutForm">
<input type="hidden" name="coupon_code"    id="appliedCode"    value="">
<input type="hidden" name="discount_amount" id="discountAmountInput" value="0">

<div class="co-layout">

  <!-- ══════════════ CỘT TRÁI ══════════════ -->
  <div class="co-left">

    <!-- ① Thông tin giao hàng -->
    <div class="co-card">
      <div class="co-card-header">
        <div class="co-card-icon"><i class="fas fa-map-marker-alt"></i></div>
        <span>Thông tin giao hàng</span>
      </div>
      <div class="co-card-body">
        <div class="co-field">
          <label for="name"><i class="fas fa-user"></i> Họ và tên <span class="req">*</span></label>
          <input type="text" id="name" name="name" class="form-control" placeholder="Nhập họ tên đầy đủ..." required>
        </div>
        <div class="co-row2">
          <div class="co-field">
            <label for="phone"><i class="fas fa-phone"></i> Số điện thoại <span class="req">*</span></label>
            <input type="text" id="phone" name="phone" class="form-control" placeholder="0xxx xxx xxx" required>
          </div>
          <div class="co-field">
            <label for="email"><i class="fas fa-envelope"></i> Email <span style="color:#aaa;font-weight:400;">(tuỳ chọn)</span></label>
            <input type="email" id="email" name="email" class="form-control" placeholder="email@example.com">
          </div>
        </div>
        <div class="co-field">
          <label for="address"><i class="fas fa-home"></i> Địa chỉ giao hàng <span class="req">*</span></label>
          <textarea id="address" name="address" class="form-control" placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành..." required></textarea>
        </div>
      </div>
    </div>

    <!-- ② Mã giảm giá -->
    <div class="co-card">
      <div class="co-card-header">
        <div class="co-card-icon" style="background:rgba(92,122,107,0.12);"><i class="fas fa-ticket-alt" style="color:var(--sage);"></i></div>
        <span>Mã giảm giá</span>
        <span class="co-badge-hint">Thử: GIAM10, SALE50K, WELCOME</span>
      </div>
      <div class="co-card-body">
        <div class="coupon-row">
          <input type="text" id="couponInput" class="form-control coupon-input"
                 placeholder="Nhập mã giảm giá..." autocomplete="off"
                 oninput="this.value=this.value.toUpperCase()">
          <button type="button" id="applyCouponBtn" class="btn btn-coupon" onclick="applyCoupon()">
            <i class="fas fa-tag"></i> Áp dụng
          </button>
        </div>
        <div id="couponMsg" class="coupon-msg" style="display:none;"></div>
        <div id="couponSuccess" class="coupon-success-bar" style="display:none;">
          <i class="fas fa-check-circle"></i>
          <span id="couponSuccessText"></span>
          <button type="button" class="coupon-remove" onclick="removeCoupon()"><i class="fas fa-times"></i></button>
        </div>
      </div>
    </div>

    <!-- ③ Phương thức thanh toán -->
    <div class="co-card">
      <div class="co-card-header">
        <div class="co-card-icon" style="background:rgba(201,168,76,0.12);"><i class="fas fa-wallet" style="color:var(--gold);"></i></div>
        <span>Phương thức thanh toán</span>
      </div>
      <div class="co-card-body">

        <!-- Các lựa chọn -->
        <div class="pm-list">

          <label class="pm-card active" id="pm-cash" onclick="selectPayment('cash')">
            <input type="radio" name="payment_method" value="cash" checked hidden>
            <div class="pm-icon" style="background:rgba(92,122,107,0.12);">
              <i class="fas fa-money-bill-wave" style="color:var(--sage);"></i>
            </div>
            <div class="pm-info">
              <div class="pm-title">Tiền mặt</div>
              <div class="pm-desc">Thanh toán khi nhận hàng hoặc tại quầy</div>
            </div>
            <div class="pm-check"><i class="fas fa-check-circle"></i></div>
          </label>

          <label class="pm-card" id="pm-bank" onclick="selectPayment('bank')">
            <input type="radio" name="payment_method" value="bank" hidden>
            <div class="pm-icon" style="background:rgba(201,168,76,0.12);">
              <i class="fas fa-university" style="color:var(--gold);"></i>
            </div>
            <div class="pm-info">
              <div class="pm-title">Chuyển khoản ngân hàng</div>
              <div class="pm-desc">Quét mã QR hoặc chuyển khoản thủ công</div>
            </div>
            <div class="pm-check"><i class="fas fa-check-circle"></i></div>
          </label>

          <label class="pm-card" id="pm-other" onclick="selectPayment('other')">
            <input type="radio" name="payment_method" value="other" hidden>
            <div class="pm-icon" style="background:rgba(192,98,106,0.12);">
              <i class="fas fa-mobile-alt" style="color:var(--rose);"></i>
            </div>
            <div class="pm-info">
              <div class="pm-title">Ví điện tử / Khác</div>
              <div class="pm-desc">MoMo, ZaloPay, VNPay và các ví điện tử</div>
            </div>
            <div class="pm-check"><i class="fas fa-check-circle"></i></div>
          </label>

        </div>

        <!-- ── PANEL: Tiền mặt ── -->
        <div id="panel-cash" class="pm-panel">
          <div class="cash-notice">
            <div class="cash-store-icon"><i class="fas fa-store"></i></div>
            <div>
              <div class="cash-title">Vui lòng đến quầy thanh toán</div>
              <div class="cash-desc">Đơn hàng sẽ được chuẩn bị sẵn khi bạn đến. Vui lòng mang mã đơn hàng khi thanh toán tại quầy.</div>
            </div>
          </div>
          <div class="store-grid">
            <div class="store-item"><i class="fas fa-map-marker-alt"></i> 123 Đường ABC, Quận 1, TP.HCM</div>
            <div class="store-item"><i class="fas fa-clock"></i> Thứ 2 – Chủ nhật: 08:00 – 22:00</div>
            <div class="store-item"><i class="fas fa-phone"></i> Hotline: <?= $momoPhone ?></div>
            <div class="store-item"><i class="fas fa-info-circle"></i> Thanh toán trong vòng 24h sau khi đặt</div>
          </div>
        </div>

        <!-- ── PANEL: Ngân hàng ── -->
        <div id="panel-bank" class="pm-panel" style="display:none;">
          <div class="bank-layout">
            <div class="qr-side">
              <div class="qr-label"><i class="fas fa-qrcode"></i> Quét mã QR để thanh toán</div>
              <div class="qr-img-wrap">
                <img id="bankQrImg" src="" alt="QR Ngân hàng" class="qr-img" onerror="this.style.opacity=0.3">
                <div class="qr-loading" id="bankQrLoading"><i class="fas fa-spinner fa-spin"></i></div>
              </div>
              <div class="qr-amount-tag" id="bankQrAmount"></div>
              <div style="font-size:0.75rem;color:#9090A8;margin-top:0.5rem;text-align:center;">
                Dùng app ngân hàng bất kỳ để quét
              </div>
            </div>
            <div class="bank-info-side">
              <div class="bank-info-title"><i class="fas fa-university"></i> Thông tin chuyển khoản</div>
              <div class="bank-info-row">
                <span class="bi-label">Ngân hàng</span>
                <span class="bi-val"><?= $bankBranch ?></span>
              </div>
              <div class="bank-info-row">
                <span class="bi-label">Số tài khoản</span>
                <span class="bi-val copyable" id="copyAccount" onclick="copyText('<?= $bankAccount ?>', 'copyAccount')">
                  <?= $bankAccount ?> <i class="fas fa-copy"></i>
                </span>
              </div>
              <div class="bank-info-row">
                <span class="bi-label">Chủ tài khoản</span>
                <span class="bi-val"><?= $bankName ?></span>
              </div>
              <div class="bank-info-row">
                <span class="bi-label">Số tiền</span>
                <span class="bi-val" id="bankAmountText" style="color:var(--gold);font-weight:700;"></span>
              </div>
              <div class="bank-info-row">
                <span class="bi-label">Nội dung CK</span>
                <span class="bi-val copyable" id="copyRef" onclick="copyText('<?= $orderRef ?>', 'copyRef')" style="color:var(--gold);font-weight:700;">
                  <?= $orderRef ?> <i class="fas fa-copy"></i>
                </span>
              </div>
              <div class="bank-note">
                <i class="fas fa-clock"></i>
                Đơn hàng xác nhận trong <strong>30 phút</strong> sau khi nhận được thanh toán.
              </div>
            </div>
          </div>
        </div>

        <!-- ── PANEL: Ví điện tử / Khác ── -->
        <div id="panel-other" class="pm-panel" style="display:none;">
          <div class="bank-layout">
            <div class="qr-side">
              <div class="qr-label"><i class="fas fa-qrcode"></i> Quét mã QR thanh toán</div>
              <div class="qr-img-wrap">
                <img id="otherQrImg" src="" alt="QR Ví điện tử" class="qr-img" onerror="this.style.opacity=0.3">
                <div class="qr-loading" id="otherQrLoading"><i class="fas fa-spinner fa-spin"></i></div>
              </div>
              <div class="qr-amount-tag" id="otherQrAmount"></div>
              <div class="wallet-logos">
                <span class="wallet-badge" style="background:#ae2070;color:#fff;"><i class="fas fa-circle"></i> MoMo</span>
                <span class="wallet-badge" style="background:#005bac;color:#fff;"><i class="fas fa-bolt"></i> ZaloPay</span>
                <span class="wallet-badge" style="background:#0063b1;color:#fff;"><i class="fas fa-shield-alt"></i> VNPay</span>
              </div>
            </div>
            <div class="bank-info-side">
              <div class="bank-info-title"><i class="fas fa-mobile-alt"></i> Thông tin ví điện tử</div>
              <div class="bank-info-row">
                <span class="bi-label">Tên tài khoản</span>
                <span class="bi-val"><?= $bankName ?></span>
              </div>
              <div class="bank-info-row">
                <span class="bi-label">Số điện thoại</span>
                <span class="bi-val copyable" id="copyMomo" onclick="copyText('<?= $momoPhone ?>', 'copyMomo')">
                  <?= $momoPhone ?> <i class="fas fa-copy"></i>
                </span>
              </div>
              <div class="bank-info-row">
                <span class="bi-label">Số tiền</span>
                <span class="bi-val" id="otherAmountText" style="color:var(--gold);font-weight:700;"></span>
              </div>
              <div class="bank-info-row">
                <span class="bi-label">Nội dung</span>
                <span class="bi-val" style="color:var(--gold);font-weight:700;"><?= $orderRef ?></span>
              </div>
              <div class="bank-note">
                <i class="fas fa-camera"></i>
                Chụp màn hình xác nhận và gửi qua Zalo: <strong><?= $momoPhone ?></strong>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>

    <!-- ④ Nút xác nhận -->
    <div class="co-submit-row">
      <button type="submit" class="btn btn-primary co-btn-submit" id="submitBtn">
        <i class="fas fa-check-circle"></i> Xác nhận đặt hàng
      </button>
      <a href="/Product/cart" class="btn btn-secondary co-btn-back">
        <i class="fas fa-arrow-left"></i> Giỏ hàng
      </a>
    </div>

  </div><!-- /.co-left -->

  <!-- ══════════════ CỘT PHẢI ══════════════ -->
  <div class="co-right">
    <div class="co-summary-card">
      <div class="co-summary-header">
        <i class="fas fa-receipt"></i> Tóm tắt đơn hàng
        <span class="co-item-count"><?= count($cartItems) ?> sản phẩm</span>
      </div>
      <div class="co-summary-items">
        <?php foreach ($cartItems as $item):
          $sub = (float)$item['price'] * (int)$item['quantity'];
        ?>
        <div class="co-sum-item">
          <div class="co-sum-img">
            <?php if (!empty($item['image'])): ?>
              <img src="/<?= htmlspecialchars($item['image'], ENT_QUOTES) ?>" alt="">
            <?php else: ?>
              <div class="co-sum-img-ph"><i class="fas fa-image"></i></div>
            <?php endif; ?>
            <span class="co-sum-qty"><?= (int)$item['quantity'] ?></span>
          </div>
          <div class="co-sum-name"><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></div>
          <div class="co-sum-price"><?= number_format($sub, 0, ',', '.') ?> ₫</div>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="co-summary-sep"></div>

      <div class="co-price-row">
        <span>Tạm tính</span>
        <span id="sideSubtotal"><?= number_format($grandTotal, 0, ',', '.') ?> ₫</span>
      </div>
      <div class="co-price-row discount-row" id="sideDiscountRow" style="display:none;">
        <span style="color:var(--sage);"><i class="fas fa-tag" style="font-size:.7rem;"></i> Giảm giá</span>
        <span style="color:var(--sage);" id="sideDiscount"></span>
      </div>
      <div class="co-price-row">
        <span>Phí vận chuyển</span>
        <span style="color:var(--sage);font-weight:600;">Miễn phí</span>
      </div>

      <div class="co-summary-sep"></div>

      <div class="co-price-total">
        <span>Tổng cộng</span>
        <span id="sideTotal"><?= number_format($grandTotal, 0, ',', '.') ?> ₫</span>
      </div>
    </div>

    <!-- Ghi chú bảo mật -->
    <div class="co-security">
      <div class="co-sec-item"><i class="fas fa-lock"></i> Thanh toán bảo mật SSL</div>
      <div class="co-sec-item"><i class="fas fa-shield-alt"></i> Thông tin được mã hoá</div>
      <div class="co-sec-item"><i class="fas fa-undo"></i> Đổi trả trong 7 ngày</div>
    </div>
  </div><!-- /.co-right -->

</div><!-- /.co-layout -->
</form>

<!-- ══════════════ STYLES ══════════════ -->
<style>
/* Layout */
.co-layout {
  display: grid;
  grid-template-columns: 1fr 360px;
  gap: 1.75rem;
  align-items: start;
}
.co-left  { display: flex; flex-direction: column; gap: 1.25rem; }
.co-right { position: sticky; top: 90px; }

/* Card chung */
.co-card {
  background: #fff;
  border-radius: 16px;
  border: 1px solid rgba(201,168,76,0.13);
  box-shadow: 0 4px 20px rgba(26,26,46,0.06);
  overflow: hidden;
  transition: box-shadow 0.2s;
}
.co-card:hover { box-shadow: 0 8px 30px rgba(26,26,46,0.1); }

.co-card-header {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 1.1rem 1.5rem;
  font-family: 'Playfair Display', serif;
  font-size: 1rem;
  font-weight: 700;
  color: var(--ink);
  background: linear-gradient(to right, rgba(201,168,76,0.05), transparent);
  border-bottom: 1px solid #F0EDE8;
}
.co-card-icon {
  width: 34px; height: 34px;
  background: rgba(201,168,76,0.12);
  border-radius: 8px;
  display: flex; align-items: center; justify-content: center;
  font-size: 0.85rem; color: var(--gold);
  flex-shrink: 0;
}
.co-badge-hint {
  margin-left: auto;
  font-family: 'DM Sans', sans-serif;
  font-size: 0.72rem; font-weight: 500;
  color: var(--sage);
  background: rgba(92,122,107,0.1);
  padding: 3px 10px; border-radius: 20px;
}

.co-card-body { padding: 1.4rem 1.5rem; display: flex; flex-direction: column; gap: 1rem; }

/* Fields */
.co-field { display: flex; flex-direction: column; gap: 0.4rem; }
.co-field label {
  font-size: 0.78rem; font-weight: 600; color: var(--ink-light);
  text-transform: uppercase; letter-spacing: 0.07em;
  display: flex; align-items: center; gap: 6px;
}
.co-field label i { color: var(--gold); font-size: 0.7rem; }
.req { color: var(--rose); }
.co-row2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

/* Coupon */
.coupon-row { display: flex; gap: 0.6rem; }
.coupon-input { flex: 1; letter-spacing: 0.08em; font-weight: 600; }
.btn-coupon {
  background: var(--ink);
  color: #fff;
  border-radius: 10px;
  padding: 0.65rem 1.2rem;
  font-size: 0.875rem;
  font-weight: 600;
  display: inline-flex; align-items: center; gap: 6px;
  cursor: pointer;
  border: none;
  transition: all 0.2s;
  white-space: nowrap;
}
.btn-coupon:hover { background: var(--ink-light); transform: translateY(-1px); }
.btn-coupon:disabled { background: #ccc; cursor: not-allowed; transform: none; }

.coupon-msg {
  font-size: 0.84rem;
  padding: 0.5rem 0.75rem;
  border-radius: 8px;
  display: flex; align-items: center; gap: 6px;
}
.coupon-success-bar {
  display: flex; align-items: center; gap: 8px;
  background: rgba(92,122,107,0.1);
  border: 1px solid rgba(92,122,107,0.25);
  color: var(--sage);
  font-size: 0.85rem; font-weight: 600;
  padding: 0.6rem 1rem;
  border-radius: 10px;
}
.coupon-remove {
  margin-left: auto;
  background: none; border: none; cursor: pointer;
  color: var(--rose); font-size: 0.85rem;
  padding: 0; line-height: 1;
}

/* Payment method cards */
.pm-list { display: flex; flex-direction: column; gap: 0.6rem; margin-bottom: 1.25rem; }
.pm-card {
  display: flex; align-items: center; gap: 1rem;
  padding: 0.9rem 1.1rem;
  border: 2px solid #EDEBE6;
  border-radius: 12px;
  cursor: pointer;
  transition: all 0.2s;
  user-select: none;
}
.pm-card:hover { border-color: rgba(201,168,76,0.35); background: rgba(201,168,76,0.02); }
.pm-card.active {
  border-color: var(--gold);
  background: rgba(201,168,76,0.05);
  box-shadow: 0 0 0 3px rgba(201,168,76,0.12);
}
.pm-icon {
  width: 42px; height: 42px; border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.1rem; flex-shrink: 0;
}
.pm-info { flex: 1; }
.pm-title { font-weight: 700; font-size: 0.9rem; color: var(--ink); }
.pm-desc  { font-size: 0.78rem; color: #8080A0; margin-top: 2px; }
.pm-check { color: #ddd; font-size: 1.2rem; transition: color 0.2s; }
.pm-card.active .pm-check { color: var(--gold); }

/* Panels */
.pm-panel {
  border-top: 1px dashed rgba(201,168,76,0.2);
  padding-top: 1.25rem;
  animation: fadeIn 0.25s ease;
}
@keyframes fadeIn { from { opacity:0; transform:translateY(6px); } to { opacity:1; transform:none; } }

/* Cash panel */
.cash-notice {
  display: flex; align-items: flex-start; gap: 1rem;
  background: linear-gradient(135deg, rgba(92,122,107,0.08), rgba(92,122,107,0.03));
  border: 1px solid rgba(92,122,107,0.2);
  border-radius: 12px;
  padding: 1.1rem 1.25rem;
  margin-bottom: 1rem;
}
.cash-store-icon {
  width: 44px; height: 44px; flex-shrink: 0;
  background: var(--sage);
  border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.2rem; color: #fff;
}
.cash-title { font-weight: 700; color: var(--ink); font-size: 0.95rem; margin-bottom: 0.3rem; }
.cash-desc  { font-size: 0.82rem; color: #5A5A75; line-height: 1.6; }
.store-grid {
  display: grid; grid-template-columns: 1fr 1fr;
  gap: 0.5rem;
}
.store-item {
  display: flex; align-items: center; gap: 8px;
  font-size: 0.8rem; color: #5A5A75;
  padding: 0.45rem 0.75rem;
  background: #FAFAF8;
  border-radius: 8px;
  border: 1px solid #F0EDE8;
}
.store-item i { color: var(--gold); font-size: 0.7rem; }

/* Bank / QR layout */
.bank-layout {
  display: grid; grid-template-columns: 200px 1fr; gap: 1.5rem;
  align-items: start;
}
.qr-side { display: flex; flex-direction: column; align-items: center; gap: 0.5rem; }
.qr-label { font-size: 0.78rem; font-weight: 600; color: #8080A0; text-align: center; }
.qr-label i { color: var(--ink); }
.qr-img-wrap {
  position: relative;
  width: 180px; height: 180px;
  border-radius: 12px;
  border: 2px solid rgba(201,168,76,0.2);
  overflow: hidden;
  background: #F8F4EE;
  display: flex; align-items: center; justify-content: center;
}
.qr-img { width: 100%; height: 100%; object-fit: contain; }
.qr-loading {
  position: absolute; inset: 0;
  display: flex; align-items: center; justify-content: center;
  background: rgba(248,244,238,0.8);
  font-size: 1.5rem; color: var(--gold);
}
.qr-amount-tag {
  background: linear-gradient(135deg, var(--gold), var(--gold-light));
  color: var(--ink);
  font-weight: 700; font-size: 0.85rem;
  padding: 5px 14px; border-radius: 20px;
  white-space: nowrap;
}
.wallet-logos { display: flex; gap: 6px; flex-wrap: wrap; justify-content: center; margin-top: 4px; }
.wallet-badge {
  font-size: 0.68rem; font-weight: 700;
  padding: 3px 8px; border-radius: 6px;
  display: flex; align-items: center; gap: 4px;
}

.bank-info-side { display: flex; flex-direction: column; gap: 0.1rem; }
.bank-info-title {
  font-family: 'Playfair Display', serif;
  font-size: 0.95rem; font-weight: 700; color: var(--ink);
  margin-bottom: 0.75rem;
  display: flex; align-items: center; gap: 8px;
}
.bank-info-row {
  display: flex; justify-content: space-between; align-items: center;
  padding: 0.55rem 0;
  border-bottom: 1px solid #F5F2ED;
  gap: 0.5rem;
}
.bi-label { font-size: 0.75rem; color: #9090A8; white-space: nowrap; }
.bi-val   { font-size: 0.85rem; font-weight: 600; color: var(--ink); text-align: right; }
.copyable {
  cursor: pointer; transition: color 0.2s;
  display: flex; align-items: center; gap: 5px;
}
.copyable:hover { color: var(--gold); }
.copyable i { font-size: 0.7rem; color: var(--gold); }
.bank-note {
  margin-top: 0.75rem;
  background: rgba(201,168,76,0.07);
  border-left: 3px solid var(--gold);
  padding: 0.6rem 0.85rem;
  font-size: 0.78rem; color: #5A5A75; line-height: 1.6;
  border-radius: 0 8px 8px 0;
}
.bank-note i { color: var(--gold); margin-right: 4px; }

/* Submit row */
.co-submit-row { display: flex; gap: 0.75rem; }
.co-btn-submit {
  flex: 1; justify-content: center;
  padding: 0.9rem 1.5rem; font-size: 1rem;
  border-radius: 12px;
  box-shadow: 0 6px 20px rgba(201,168,76,0.4);
}
.co-btn-submit:hover { box-shadow: 0 10px 30px rgba(201,168,76,0.55); }
.co-btn-back { justify-content: center; padding: 0.9rem 1.25rem; border-radius: 12px; }

/* Summary sidebar */
.co-summary-card {
  background: #fff;
  border-radius: 16px;
  border: 1px solid rgba(201,168,76,0.15);
  box-shadow: 0 8px 30px rgba(26,26,46,0.09);
  overflow: hidden;
}
.co-summary-header {
  background: var(--ink);
  color: #fff;
  padding: 1rem 1.25rem;
  font-family: 'Playfair Display', serif;
  font-size: 0.95rem;
  display: flex; align-items: center; gap: 8px;
}
.co-summary-header i { color: var(--gold); }
.co-item-count { margin-left: auto; font-size: 0.75rem; background: rgba(255,255,255,0.15); padding: 2px 8px; border-radius: 20px; }

.co-summary-items { padding: 0.75rem 1.25rem; max-height: 260px; overflow-y: auto; }
.co-sum-item {
  display: flex; align-items: center; gap: 0.75rem;
  padding: 0.6rem 0; border-bottom: 1px solid #F8F4EE;
}
.co-sum-item:last-child { border-bottom: none; }
.co-sum-img {
  position: relative; flex-shrink: 0;
  width: 44px; height: 44px;
}
.co-sum-img img {
  width: 44px; height: 44px;
  border-radius: 8px; object-fit: cover;
  border: 1px solid #F0EDE8;
}
.co-sum-img-ph {
  width: 44px; height: 44px; border-radius: 8px;
  background: linear-gradient(135deg, #F0EDE8, #E5DFD5);
  display: flex; align-items: center; justify-content: center;
  color: rgba(201,168,76,0.4); font-size: 1rem;
}
.co-sum-qty {
  position: absolute; top: -5px; right: -5px;
  background: var(--ink); color: #fff;
  font-size: 0.6rem; font-weight: 700;
  width: 16px; height: 16px; border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
}
.co-sum-name { flex: 1; font-size: 0.82rem; font-weight: 500; color: var(--ink); line-height: 1.4; }
.co-sum-price { font-size: 0.82rem; font-weight: 700; color: var(--gold); white-space: nowrap; }

.co-summary-sep { height: 1px; background: #F0EDE8; margin: 0 1.25rem; }

.co-price-row {
  display: flex; justify-content: space-between; align-items: center;
  padding: 0.55rem 1.25rem;
  font-size: 0.875rem; color: #5A5A75;
}
.co-price-total {
  display: flex; justify-content: space-between; align-items: center;
  padding: 1rem 1.25rem;
  font-weight: 700; font-size: 1rem; color: var(--ink);
  background: #FAFAF8;
}
.co-price-total span:last-child { color: var(--gold); font-size: 1.2rem; }

/* Security badges */
.co-security {
  display: flex; flex-direction: column; gap: 0.4rem;
  padding: 1rem;
  margin-top: 0.75rem;
}
.co-sec-item {
  display: flex; align-items: center; gap: 8px;
  font-size: 0.78rem; color: #9090A8;
}
.co-sec-item i { color: var(--sage); }

/* Copied feedback */
.copied-feedback { color: var(--sage) !important; }

/* Responsive */
@media (max-width: 1024px) {
  .co-layout { grid-template-columns: 1fr; }
  .co-right { position: static; }
}
@media (max-width: 640px) {
  .co-row2 { grid-template-columns: 1fr; }
  .bank-layout { grid-template-columns: 1fr; }
  .qr-side { align-items: flex-start; flex-direction: row; flex-wrap: wrap; }
  .store-grid { grid-template-columns: 1fr; }
}
</style>

<!-- ══════════════ JAVASCRIPT ══════════════ -->
<script>
(function() {
  const GRAND_TOTAL  = <?= (int)$grandTotal ?>;
  const BANK_ID      = '<?= $bankId ?>';
  const BANK_ACCOUNT = '<?= $bankAccount ?>';
  const BANK_NAME    = encodeURIComponent('<?= $bankName ?>');
  const ORDER_REF    = encodeURIComponent('<?= $orderRef ?>');
  const MOMO_PHONE   = '<?= $momoPhone ?>';

  let discountAmount  = 0;
  let currentMethod   = 'cash';

  /* ── Helpers ── */
  function fmt(n) {
    return new Intl.NumberFormat('vi-VN').format(Math.round(n)) + ' ₫';
  }
  function finalTotal() { return GRAND_TOTAL - discountAmount; }

  /* ── Cập nhật hiển thị giá ── */
  function updatePrices() {
    const total    = finalTotal();
    const fmtTotal = fmt(total);
    const fmtSub   = fmt(GRAND_TOTAL);

    document.getElementById('sideSubtotal').textContent = fmtSub;
    document.getElementById('sideTotal').textContent    = fmtTotal;

    const discRow = document.getElementById('sideDiscountRow');
    if (discountAmount > 0) {
      discRow.style.display = 'flex';
      document.getElementById('sideDiscount').textContent = '-' + fmt(discountAmount);
    } else {
      discRow.style.display = 'none';
    }

    // Cập nhật text số tiền trong panel bank/other
    document.getElementById('bankAmountText').textContent  = fmtTotal;
    document.getElementById('otherAmountText').textContent = fmtTotal;

    // Reload QR nếu đang hiện
    if (currentMethod === 'bank')  buildBankQR(total);
    if (currentMethod === 'other') buildOtherQR(total);
  }

  /* ── QR ngân hàng (VietQR) ── */
  function buildBankQR(amount) {
    const loading = document.getElementById('bankQrLoading');
    const img     = document.getElementById('bankQrImg');
    loading.style.display = 'flex';
    img.style.opacity = '0';

    const url = `https://img.vietqr.io/image/${BANK_ID}-${BANK_ACCOUNT}-compact2.png`
              + `?amount=${Math.round(amount)}&addInfo=${ORDER_REF}&accountName=${BANK_NAME}`;

    img.onload  = () => { loading.style.display = 'none'; img.style.opacity = '1'; };
    img.onerror = () => { loading.style.display = 'none'; img.style.opacity = '0.4'; };
    img.src = url;

    document.getElementById('bankQrAmount').textContent  = fmt(amount);
  }

  /* ── QR ví điện tử (generic QR server) ── */
  function buildOtherQR(amount) {
    const loading = document.getElementById('otherQrLoading');
    const img     = document.getElementById('otherQrImg');
    loading.style.display = 'flex';
    img.style.opacity = '0';

    const data = `MoMo: ${MOMO_PHONE} | ${fmt(amount)} | Noi dung: <?= $orderRef ?>`;
    const url  = `https://api.qrserver.com/v1/create-qr-code/?size=200x200&margin=10&data=${encodeURIComponent(data)}`;

    img.onload  = () => { loading.style.display = 'none'; img.style.opacity = '1'; };
    img.onerror = () => { loading.style.display = 'none'; img.style.opacity = '0.4'; };
    img.src = url;

    document.getElementById('otherQrAmount').textContent = fmt(amount);
  }

  /* ── Chọn phương thức thanh toán ── */
  window.selectPayment = function(method) {
    currentMethod = method;
    document.querySelectorAll('.pm-card').forEach(c => c.classList.remove('active'));
    document.getElementById('pm-' + method).classList.add('active');
    document.querySelectorAll('input[name=payment_method]').forEach(r => {
      r.checked = (r.value === method);
    });
    document.querySelectorAll('.pm-panel').forEach(p => p.style.display = 'none');
    const panel = document.getElementById('panel-' + method);
    panel.style.display = 'block';
    panel.style.animation = 'none';
    panel.offsetHeight; // reflow
    panel.style.animation = '';

    if (method === 'bank')  buildBankQR(finalTotal());
    if (method === 'other') buildOtherQR(finalTotal());
  };

  /* ── Coupon ── */
  window.applyCoupon = function() {
    const code = document.getElementById('couponInput').value.trim().toUpperCase();
    if (!code) return;

    const btn = document.getElementById('applyCouponBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang kiểm tra...';

    const msg = document.getElementById('couponMsg');
    msg.style.display = 'none';

    fetch(`/Product/checkCoupon?code=${encodeURIComponent(code)}&total=${GRAND_TOTAL}`)
      .then(r => r.json())
      .then(data => {
        btn.disabled = false;
        if (data.success) {
          discountAmount = data.discount_amount;
          document.getElementById('appliedCode').value         = code;
          document.getElementById('discountAmountInput').value = discountAmount;

          document.getElementById('couponInput').disabled = true;
          btn.style.display = 'none';

          const bar = document.getElementById('couponSuccess');
          document.getElementById('couponSuccessText').textContent = data.message;
          bar.style.display = 'flex';
          msg.style.display = 'none';

          updatePrices();
        } else {
          btn.innerHTML = '<i class="fas fa-tag"></i> Áp dụng';
          msg.style.display = 'flex';
          msg.style.color = 'var(--rose)';
          msg.style.background = 'rgba(192,98,106,0.07)';
          msg.innerHTML = `<i class="fas fa-times-circle"></i> ${data.message}`;
        }
      })
      .catch(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-tag"></i> Áp dụng';
      });
  };

  window.removeCoupon = function() {
    discountAmount = 0;
    document.getElementById('appliedCode').value         = '';
    document.getElementById('discountAmountInput').value = 0;
    document.getElementById('couponInput').value         = '';
    document.getElementById('couponInput').disabled      = false;

    const btn = document.getElementById('applyCouponBtn');
    btn.style.display = '';
    btn.innerHTML = '<i class="fas fa-tag"></i> Áp dụng';

    document.getElementById('couponSuccess').style.display = 'none';
    document.getElementById('couponMsg').style.display     = 'none';

    updatePrices();
  };

  /* ── Copy text ── */
  window.copyText = function(text, elId) {
    navigator.clipboard.writeText(text).catch(() => {});
    const el = document.getElementById(elId);
    el.classList.add('copied-feedback');
    const orig = el.innerHTML;
    el.innerHTML = '<i class="fas fa-check"></i> Đã sao chép!';
    setTimeout(() => { el.innerHTML = orig; el.classList.remove('copied-feedback'); }, 1500);
  };

  /* ── Submit form: thêm loading state ── */
  document.getElementById('checkoutForm').addEventListener('submit', function() {
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang xử lý...';
  });

  /* ── Init ── */
  updatePrices();
})();
</script>

<?php include 'app/views/shares/footer.php'; ?>