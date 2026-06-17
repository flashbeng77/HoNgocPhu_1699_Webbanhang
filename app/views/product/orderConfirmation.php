<?php include 'app/views/shares/header.php'; ?>
<?php
// Lấy thông tin đơn hàng cuối từ session
$order = $_SESSION['last_order'] ?? null;

if (!$order) {
    // Nếu truy cập trực tiếp mà không có đơn hàng nào vừa đặt
    ?>
    <div class="confirmation-container" style="max-width:600px;margin:4rem auto;text-align:center;">
      <div class="confirm-card error-card">
        <div class="confirm-icon error"><i class="fas fa-exclamation-triangle"></i></div>
        <h2>Không tìm thấy đơn hàng</h2>
        <p>Không có thông tin đơn hàng vừa đặt trong phiên làm việc của bạn.</p>
        <div class="confirm-actions" style="margin-top:2rem;">
          <a href="/Product/" class="btn btn-primary"><i class="fas fa-shopping-bag"></i> Quay về cửa hàng</a>
        </div>
      </div>
    </div>
    <?php
    include 'app/views/shares/footer.php';
    return;
}

$orderId        = $order['id'];
$name           = htmlspecialchars($order['name'], ENT_QUOTES, 'UTF-8');
$phone          = htmlspecialchars($order['phone'], ENT_QUOTES, 'UTF-8');
$address        = htmlspecialchars($order['address'], ENT_QUOTES, 'UTF-8');
$paymentMethod  = $order['payment_method'];
$couponCode     = htmlspecialchars($order['coupon_code'] ?? '', ENT_QUOTES, 'UTF-8');
$discountAmount = (float)($order['discount_amount'] ?? 0);
$grandTotal     = (float)($order['grand_total'] ?? 0);
$finalTotal     = (float)($order['final_total'] ?? 0);
$items          = $order['items'] ?? [];

// Cấu hình ngân hàng & ví
$bankId      = '970436';          // Vietcombank
$bankAccount = '1234567890';
$bankName    = 'SHOP HANG HOA';
$bankBranch  = 'Vietcombank (VCB)';
$momoPhone   = '0901234567';

$orderRef = 'DH-' . date('ymd') . '-' . $orderId;
?>

<div class="confirmation-container">
  
  <!-- Trạng thái đơn hàng thành công -->
  <div class="success-banner">
    <div class="success-icon"><i class="fas fa-check"></i></div>
    <div class="success-content">
      <h1>Đặt hàng thành công!</h1>
      <p>Cảm ơn bạn, <strong><?= $name ?></strong>. Đơn hàng của bạn đã được ghi nhận vào hệ thống.</p>
      <span class="order-id-badge">Mã đơn hàng: #<?= $orderId ?></span>
    </div>
  </div>

  <div class="conf-grid">
    
    <!-- CỘT TRÁI: Hướng dẫn thanh toán & Thông tin nhận hàng -->
    <div class="conf-left">
      
      <!-- CARD HƯỚNG DẪN THANH TOÁN THEO PHƯƠNG THỨC -->
      <div class="confirm-card payment-instructions">
        <div class="card-header-accent">
          <i class="fas fa-wallet"></i> Hướng dẫn thanh toán
        </div>
        <div class="card-body">
          
          <!-- THẾ CHẤP PHƯƠNG THỨC: TIỀN MẶT -->
          <?php if ($paymentMethod === 'cash'): ?>
            <div class="instruction-panel active-panel">
              <div class="panel-intro green-intro">
                <div class="intro-icon"><i class="fas fa-store"></i></div>
                <div>
                  <h3 class="panel-title">Vui lòng thanh toán tại quầy</h3>
                  <p class="panel-desc">Đơn hàng của bạn đã được lưu hệ thống. Quý khách vui lòng đến quầy giao dịch gần nhất của chúng tôi để thanh toán và nhận sản phẩm.</p>
                </div>
              </div>
              <div class="store-info-grid">
                <div class="store-card">
                  <i class="fas fa-map-marker-alt"></i>
                  <strong>Địa chỉ cửa hàng</strong>
                  <span>123 Đường ABC, Quận 1, TP.HCM</span>
                </div>
                <div class="store-card">
                  <i class="fas fa-clock"></i>
                  <strong>Giờ mở cửa</strong>
                  <span>08:00 – 22:00 (Tất cả các ngày)</span>
                </div>
                <div class="store-card">
                  <i class="fas fa-phone-alt"></i>
                  <strong>Số điện thoại hỗ trợ</strong>
                  <span><?= $momoPhone ?></span>
                </div>
                <div class="store-card">
                  <i class="fas fa-hourglass-half"></i>
                  <strong>Thời gian giữ hàng</strong>
                  <span>Tối đa 24 giờ kể từ khi đặt đơn</span>
                </div>
              </div>
            </div>

          <!-- THẾ CHẤP PHƯƠNG THỨC: NGÂN HÀNG -->
          <?php elseif ($paymentMethod === 'bank'): 
            $bankQrUrl = "https://img.vietqr.io/image/{$bankId}-{$bankAccount}-compact2.png?amount=" . round($finalTotal) . "&addInfo=" . urlencode($orderRef) . "&accountName=" . urlencode($bankName);
          ?>
            <div class="instruction-panel active-panel">
              <div class="panel-intro gold-intro">
                <div class="intro-icon"><i class="fas fa-university"></i></div>
                <div>
                  <h3 class="panel-title">Chuyển khoản Ngân hàng (VietQR)</h3>
                  <p class="panel-desc">Quét mã QR hoặc thực hiện chuyển khoản thủ công theo thông tin chi tiết phía dưới để hoàn thành đơn hàng.</p>
                </div>
              </div>
              
              <div class="transfer-layout">
                <div class="qr-column">
                  <div class="qr-container">
                    <img src="<?= $bankQrUrl ?>" alt="Mã VietQR" class="vietqr-img">
                    <div class="qr-loading-placeholder"><i class="fas fa-spinner fa-spin"></i></div>
                  </div>
                  <div class="qr-badge-total"><?= number_format($finalTotal, 0, ',', '.') ?> ₫</div>
                  <span class="qr-subtext"><i class="fas fa-mobile-alt"></i> Quét bằng ứng dụng Ngân hàng bất kỳ</span>
                </div>
                <div class="details-column">
                  <div class="detail-row">
                    <span class="row-label">Tên Ngân hàng</span>
                    <span class="row-value"><?= $bankBranch ?></span>
                  </div>
                  <div class="detail-row">
                    <span class="row-label">Số tài khoản</span>
                    <span class="row-value copyable" id="copyAcc" onclick="copyText('<?= $bankAccount ?>', 'copyAcc')">
                      <?= $bankAccount ?> <i class="fas fa-copy"></i>
                    </span>
                  </div>
                  <div class="detail-row">
                    <span class="row-label">Chủ tài khoản</span>
                    <span class="row-value"><?= $bankName ?></span>
                  </div>
                  <div class="detail-row">
                    <span class="row-label">Số tiền cần CK</span>
                    <span class="row-value highlight"><?= number_format($finalTotal, 0, ',', '.') ?> ₫</span>
                  </div>
                  <div class="detail-row">
                    <span class="row-label">Nội dung CK</span>
                    <span class="row-value copyable highlight" id="copyContent" onclick="copyText('<?= $orderRef ?>', 'copyContent')">
                      <?= $orderRef ?> <i class="fas fa-copy"></i>
                    </span>
                  </div>
                  <div class="info-alert">
                    <i class="fas fa-info-circle"></i>
                    Quý khách vui lòng nhập chính xác <strong>Nội dung CK</strong> để hệ thống tự động duyệt nhanh nhất trong vòng 5-10 phút.
                  </div>
                </div>
              </div>
            </div>

          <!-- THẾ CHẤP PHƯƠNG THỨC: VÍ ĐIỆN TỬ -->
          <?php else: 
            $momoQrData = "MoMo: {$momoPhone} | " . number_format($finalTotal, 0, ',', '.') . " | DH: {$orderRef}";
            $momoQrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&margin=10&data=" . urlencode($momoQrData);
          ?>
            <div class="instruction-panel active-panel">
              <div class="panel-intro rose-intro">
                <div class="intro-icon"><i class="fas fa-wallet"></i></div>
                <div>
                  <h3 class="panel-title">Thanh toán qua Ví điện tử (MoMo / Khác)</h3>
                  <p class="panel-desc">Mở ứng dụng ví điện tử của bạn và quét mã QR hoặc gửi trực tiếp tới số điện thoại ví dưới đây.</p>
                </div>
              </div>
              
              <div class="transfer-layout">
                <div class="qr-column">
                  <div class="qr-container">
                    <img src="<?= $momoQrUrl ?>" alt="Mã MoMo QR" class="vietqr-img">
                  </div>
                  <div class="qr-badge-total"><?= number_format($finalTotal, 0, ',', '.') ?> ₫</div>
                  <div class="wallet-pills" style="margin-top:8px;">
                    <span class="wallet-pill momo">MoMo</span>
                    <span class="wallet-pill zalopay">ZaloPay</span>
                    <span class="wallet-pill vnpay">VNPay</span>
                  </div>
                </div>
                <div class="details-column">
                  <div class="detail-row">
                    <span class="row-label">Tên tài khoản</span>
                    <span class="row-value"><?= $bankName ?></span>
                  </div>
                  <div class="detail-row">
                    <span class="row-label">Số điện thoại Ví</span>
                    <span class="row-value copyable" id="copyMomoPhone" onclick="copyText('<?= $momoPhone ?>', 'copyMomoPhone')">
                      <?= $momoPhone ?> <i class="fas fa-copy"></i>
                    </span>
                  </div>
                  <div class="detail-row">
                    <span class="row-label">Số tiền</span>
                    <span class="row-value highlight"><?= number_format($finalTotal, 0, ',', '.') ?> ₫</span>
                  </div>
                  <div class="detail-row">
                    <span class="row-label">Nội dung ghi chú</span>
                    <span class="row-value highlight"><?= $orderRef ?></span>
                  </div>
                  <div class="info-alert" style="background:rgba(192,98,106,0.06);border-left-color:var(--rose);">
                    <i class="fas fa-camera"></i>
                    Quý khách chụp ảnh giao dịch thành công và gửi qua Zalo: <strong><?= $momoPhone ?></strong> để hoàn thành duyệt đơn hàng.
                  </div>
                </div>
              </div>
            </div>
          <?php endif; ?>

        </div>
      </div>

      <!-- CARD THÔNG TIN GIAO HÀNG -->
      <div class="confirm-card">
        <div class="card-header-accent" style="border-left-color:var(--sage);">
          <i class="fas fa-truck"></i> Thông tin nhận hàng
        </div>
        <div class="card-body customer-summary">
          <div class="c-info-grid">
            <div class="c-info-item">
              <span class="c-label">Người nhận hàng</span>
              <span class="c-value"><i class="fas fa-user-circle"></i> <?= $name ?></span>
            </div>
            <div class="c-info-item">
              <span class="c-label">Số điện thoại</span>
              <span class="c-value"><i class="fas fa-phone"></i> <?= $phone ?></span>
            </div>
            <div class="c-info-item" style="grid-column: span 2;">
              <span class="c-label">Địa chỉ nhận hàng</span>
              <span class="c-value"><i class="fas fa-map-marked-alt"></i> <?= $address ?></span>
            </div>
          </div>
        </div>
      </div>

    </div>

    <!-- CỘT PHẢI: Chi tiết sản phẩm & Tổng kết tài chính -->
    <div class="conf-right">
      
      <!-- HÓA ĐƠN TÓM TẮT -->
      <div class="invoice-box">
        <div class="invoice-header">
          <div class="inv-title"><i class="fas fa-file-invoice"></i> CHI TIẾT ĐƠN HÀNG</div>
          <div class="inv-date"><?= date('H:i, d/m/Y') ?></div>
        </div>
        
        <div class="invoice-items">
          <?php foreach ($items as $item): 
            $sub = (float)$item['price'] * (int)$item['quantity'];
          ?>
            <div class="inv-item">
              <div class="inv-item-img-wrap">
                <?php if (!empty($item['image'])): ?>
                  <img src="/<?= htmlspecialchars($item['image'], ENT_QUOTES) ?>" alt="Sản phẩm">
                <?php else: ?>
                  <div class="placeholder"><i class="fas fa-image"></i></div>
                <?php endif; ?>
                <span class="inv-item-qty"><?= (int)$item['quantity'] ?></span>
              </div>
              <div class="inv-item-info">
                <span class="inv-item-name"><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></span>
                <span class="inv-item-price"><?= number_format((float)$item['price'], 0, ',', '.') ?> ₫</span>
              </div>
              <div class="inv-item-subtotal">
                <?= number_format($sub, 0, ',', '.') ?> ₫
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="invoice-divider"></div>

        <div class="invoice-pricing">
          <div class="price-row">
            <span>Tạm tính</span>
            <span><?= number_format($grandTotal, 0, ',', '.') ?> ₫</span>
          </div>
          
          <?php if ($discountAmount > 0): ?>
            <div class="price-row discount">
              <span><i class="fas fa-tag"></i> Giảm giá (<?= $couponCode ?>)</span>
              <span>-<?= number_format($discountAmount, 0, ',', '.') ?> ₫</span>
            </div>
          <?php endif; ?>

          <div class="price-row">
            <span>Phí vận chuyển</span>
            <span style="color:var(--sage);font-weight:600;">Miễn phí</span>
          </div>

          <div class="invoice-divider"></div>

          <div class="price-row grand-total">
            <span>Tổng số tiền cần trả</span>
            <span><?= number_format($finalTotal, 0, ',', '.') ?> ₫</span>
          </div>
        </div>
      </div>

      <!-- HÀNH ĐỘNG HỖ TRỢ -->
      <div class="invoice-actions no-print">
        <button onclick="window.print()" class="btn btn-secondary btn-print"><i class="fas fa-print"></i> In hóa đơn này</button>
        <a href="/Product/" class="btn btn-primary btn-continue-shopping"><i class="fas fa-shopping-bag"></i> Mua thêm sản phẩm</a>
      </div>

    </div>

  </div>
</div>

<!-- ══════════════ PHONG CÁCH CSS CHI TIẾT ══════════════ -->
<style>
/* Reset, In ấn và Cấu trúc chung */
.confirmation-container {
  max-width: 1100px;
  margin: 1.5rem auto 4rem;
  padding: 0 1rem;
  animation: pageFadeIn 0.4s ease-out;
}
@keyframes pageFadeIn {
  from { opacity: 0; transform: translateY(15px); }
  to { opacity: 1; transform: none; }
}

/* Success Banner */
.success-banner {
  background: #fff;
  border-radius: 16px;
  border: 1px solid rgba(92,122,107,0.2);
  box-shadow: 0 4px 20px rgba(92,122,107,0.06);
  padding: 1.75rem 2rem;
  display: flex;
  align-items: center;
  gap: 1.5rem;
  margin-bottom: 2rem;
  background: linear-gradient(135deg, #FAFDFB, #FFF);
}
.success-icon {
  width: 60px; height: 60px;
  background: linear-gradient(135deg, var(--sage), #759283);
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.8rem; color: #fff;
  flex-shrink: 0;
  box-shadow: 0 4px 15px rgba(92,122,107,0.3);
}
.success-content h1 {
  font-family: 'Playfair Display', serif;
  font-size: 1.75rem; font-weight: 700;
  color: var(--ink); margin: 0 0 0.25rem;
}
.success-content p {
  font-size: 0.9rem; color: #5A5A75; margin: 0 0 0.5rem;
}
.order-id-badge {
  background: rgba(201,168,76,0.12);
  color: var(--gold);
  font-size: 0.8rem; font-weight: 700;
  padding: 4px 12px; border-radius: 20px;
  border: 1px solid rgba(201,168,76,0.2);
  display: inline-block;
}

/* Grid Layout */
.conf-grid {
  display: grid;
  grid-template-columns: 1.3fr 1fr;
  gap: 1.75rem;
  align-items: start;
}

/* Cards */
.confirm-card {
  background: #fff;
  border-radius: 16px;
  border: 1px solid rgba(201,168,76,0.13);
  box-shadow: 0 4px 20px rgba(26,26,46,0.05);
  margin-bottom: 1.5rem;
  overflow: hidden;
}
.card-header-accent {
  background: linear-gradient(to right, rgba(201,168,76,0.05), transparent);
  border-bottom: 1px solid #F0EDE8;
  padding: 1rem 1.25rem;
  font-family: 'Playfair Display', serif;
  font-size: 0.95rem; font-weight: 700; color: var(--ink);
  border-left: 4px solid var(--gold);
  display: flex; align-items: center; gap: 8px;
}
.card-body { padding: 1.25rem; }

/* Panels & Intros */
.instruction-panel { display: none; }
.instruction-panel.active-panel { display: block; animation: panelFade 0.35s ease; }
@keyframes panelFade { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: none; } }

.panel-intro {
  display: flex; gap: 1rem;
  padding: 1rem; border-radius: 12px;
  margin-bottom: 1.25rem;
}
.intro-icon {
  width: 44px; height: 44px;
  border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.2rem; flex-shrink: 0;
}
.panel-title { font-size: 0.95rem; font-weight: 700; color: var(--ink); margin: 0 0 4px; }
.panel-desc { font-size: 0.8rem; color: #5A5A75; line-height: 1.5; margin: 0; }

.green-intro { background: rgba(92,122,107,0.07); }
.green-intro .intro-icon { background: var(--sage); color: #fff; }
.gold-intro { background: rgba(201,168,76,0.07); }
.gold-intro .intro-icon { background: var(--gold); color: #fff; }
.rose-intro { background: rgba(192,98,106,0.07); }
.rose-intro .intro-icon { background: var(--rose); color: #fff; }

/* Store info grid */
.store-info-grid {
  display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;
}
.store-card {
  background: #FAF9F6;
  border: 1px solid #F0EDE8;
  border-radius: 10px;
  padding: 0.9rem 1rem;
  display: flex; flex-direction: column; gap: 4px;
  position: relative; padding-left: 2.5rem;
}
.store-card i {
  position: absolute; left: 1rem; top: 1.1rem;
  font-size: 1rem; color: var(--gold);
}
.store-card strong { font-size: 0.78rem; color: var(--ink-light); text-transform: uppercase; letter-spacing: 0.05em; }
.store-card span { font-size: 0.82rem; color: #5A5A75; font-weight: 500; }

/* Transfer bank layout */
.transfer-layout {
  display: grid; grid-template-columns: 180px 1fr; gap: 1.5rem;
}
.qr-column { display: flex; flex-direction: column; align-items: center; }
.qr-container {
  width: 170px; height: 170px;
  border-radius: 10px;
  border: 1.5px solid rgba(201,168,76,0.22);
  overflow: hidden; background: #fff;
  display: flex; align-items: center; justify-content: center;
  position: relative;
}
.vietqr-img { width: 100%; height: 100%; object-fit: contain; z-index: 2; position: relative; }
.qr-loading-placeholder { position: absolute; font-size: 1.5rem; color: var(--gold); z-index: 1; }
.qr-badge-total {
  background: linear-gradient(135deg, var(--gold), var(--gold-light));
  color: var(--ink);
  font-weight: 700; font-size: 0.82rem;
  padding: 4px 12px; border-radius: 20px;
  margin: 8px 0 4px;
}
.qr-subtext { font-size: 0.68rem; color: #8F8FA5; text-align: center; }

/* Details column */
.details-column { display: flex; flex-direction: column; gap: 1px; }
.detail-row {
  display: flex; justify-content: space-between; align-items: center;
  padding: 0.5rem 0; border-bottom: 1px solid #F5F2ED;
}
.detail-row:last-of-type { border-bottom: none; }
.row-label { font-size: 0.75rem; color: #8F8FA5; }
.row-value { font-size: 0.82rem; font-weight: 600; color: var(--ink); display: flex; align-items: center; gap: 6px; }
.row-value.copyable { cursor: pointer; color: var(--gold); transition: color 0.15s; }
.row-value.copyable:hover { color: var(--gold-light); }
.row-value.highlight { color: var(--gold); font-weight: 700; }

.info-alert {
  background: rgba(201,168,76,0.06);
  border-left: 3px solid var(--gold);
  border-radius: 0 8px 8px 0;
  padding: 0.55rem 0.75rem;
  font-size: 0.72rem; color: #5A5A75;
  line-height: 1.5; margin-top: 0.6rem;
}

/* Pills ví */
.wallet-pills { display: flex; gap: 4px; }
.wallet-pill {
  font-size: 0.65rem; font-weight: 700; color: #fff;
  padding: 2px 6px; border-radius: 4px;
}
.wallet-pill.momo { background: #ae2070; }
.wallet-pill.zalopay { background: #005bac; }
.wallet-pill.vnpay { background: #0063b1; }

/* Customer Summary */
.c-info-grid {
  display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;
}
.c-info-item { display: flex; flex-direction: column; gap: 4px; }
.c-label { font-size: 0.75rem; color: #8F8FA5; text-transform: uppercase; letter-spacing: 0.05em; }
.c-value { font-size: 0.85rem; font-weight: 600; color: var(--ink); display: flex; align-items: center; gap: 6px; }
.c-value i { color: var(--gold); font-size: 0.75rem; }

/* Invoice Sidebar */
.invoice-box {
  background: #fff;
  border-radius: 16px;
  border: 1px solid rgba(201,168,76,0.15);
  box-shadow: 0 8px 30px rgba(26,26,46,0.08);
  padding: 1.5rem;
  background-image: radial-gradient(circle at 100% 150px, transparent 10px, #fff 10px),
                    radial-gradient(circle at 0% 150px, transparent 10px, #fff 10px);
}
.invoice-header {
  display: flex; justify-content: space-between; align-items: center;
  border-bottom: 2px dashed #E2DDD5; padding-bottom: 0.75rem; margin-bottom: 1rem;
}
.inv-title { font-family: 'Playfair Display', serif; font-size: 0.9rem; font-weight: 700; color: var(--ink); display: flex; align-items: center; gap: 8px; }
.inv-title i { color: var(--gold); }
.inv-date { font-size: 0.75rem; color: #8F8FA5; }

.invoice-items { max-height: 250px; overflow-y: auto; margin-bottom: 1rem; }
.inv-item {
  display: flex; align-items: center; gap: 0.75rem; padding: 0.55rem 0; border-bottom: 1px solid #FAF8F5;
}
.inv-item:last-child { border-bottom: none; }
.inv-item-img-wrap { position: relative; width: 40px; height: 40px; flex-shrink: 0; }
.inv-item-img-wrap img { width: 40px; height: 40px; border-radius: 6px; object-fit: cover; border: 1px solid #EBE9E4; }
.inv-item-img-wrap .placeholder { width: 40px; height: 40px; border-radius: 6px; background: #EEE; display: flex; align-items: center; justify-content: center; color: #999; font-size: 0.9rem; }
.inv-item-qty {
  position: absolute; top: -5px; right: -5px;
  background: var(--ink); color: #fff;
  font-size: 0.58rem; font-weight: 700;
  width: 15px; height: 15px; border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
}
.inv-item-info { flex: 1; display: flex; flex-direction: column; }
.inv-item-name { font-size: 0.8rem; font-weight: 600; color: var(--ink); line-height: 1.35; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.inv-item-price { font-size: 0.7rem; color: #8F8FA5; margin-top: 2px; }
.inv-item-subtotal { font-size: 0.82rem; font-weight: 700; color: var(--gold); white-space: nowrap; }

.invoice-divider { height: 1.5px; background: #E2DDD5; margin: 0.75rem 0; }
.invoice-pricing { display: flex; flex-direction: column; gap: 0.5rem; }
.price-row { display: flex; justify-content: space-between; font-size: 0.82rem; color: #5A5A75; }
.price-row.discount { color: var(--sage); font-weight: 600; }
.price-row.grand-total { font-weight: 700; font-size: 0.95rem; color: var(--ink); }
.price-row.grand-total span:last-child { color: var(--gold); font-size: 1.15rem; }

/* Actions */
.invoice-actions { display: flex; gap: 0.75rem; margin-top: 1rem; }
.btn-print { flex: 1; justify-content: center; border-radius: 12px; }
.btn-continue-shopping { flex: 1.2; justify-content: center; border-radius: 12px; font-size: 0.82rem; box-shadow: 0 4px 15px rgba(201,168,76,0.25); }

/* Copied feedback state */
.copied-feedback { color: var(--sage) !important; }

/* Responsive */
@media (max-width: 900px) {
  .conf-grid { grid-template-columns: 1fr; }
}
@media (max-width: 600px) {
  .transfer-layout { grid-template-columns: 1fr; }
  .c-info-grid { grid-template-columns: 1fr; }
  .c-info-item { grid-column: span 2 !important; }
  .store-info-grid { grid-template-columns: 1fr; }
  .success-banner { flex-direction: column; text-align: center; }
  .invoice-actions { flex-direction: column; }
}

/* In ấn CSS chuyên dụng */
@media print {
  body { background: #fff; color: #000; font-size: 12pt; }
  .navbar-custom, .no-print, .invoice-actions, .success-icon, .order-id-badge { display: none !important; }
  .page-wrapper { padding: 0 !important; margin: 0 !important; }
  .confirmation-container { width: 100% !important; max-width: 100% !important; margin: 0 !important; padding: 0 !important; }
  .conf-grid { grid-template-columns: 1fr !important; gap: 0 !important; }
  .confirm-card, .invoice-box { box-shadow: none !important; border: 1px solid #000 !important; margin-bottom: 20px !important; }
  .qr-column { display: none !important; }
  .transfer-layout { grid-template-columns: 1fr !important; }
  .vietqr-img { display: none !important; }
  .row-value.copyable i { display: none !important; }
  .invoice-box { background-image: none !important; }
}
</style>

<!-- ══════════════ KỊCH BẢN CHỨC NĂNG ══════════════ -->
<script>
window.copyText = function(text, elId) {
  navigator.clipboard.writeText(text).catch(() => {});
  const el = document.getElementById(elId);
  el.classList.add('copied-feedback');
  const orig = el.innerHTML;
  el.innerHTML = '<i class="fas fa-check"></i> Đã sao chép!';
  setTimeout(() => {
    el.innerHTML = orig;
    el.classList.remove('copied-feedback');
  }, 1500);
};
</script>

<?php include 'app/views/shares/footer.php'; ?>