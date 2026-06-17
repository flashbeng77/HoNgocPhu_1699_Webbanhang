<?php include 'app/views/shares/header.php'; ?>

<div class="page-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
  <h1>Giỏ hàng</h1>
  <a href="/Product/" class="btn btn-secondary">
    <i class="fas fa-arrow-left"></i> Tiếp tục mua sắm
  </a>
</div>

<?php if (empty($_SESSION['cart'])): ?>

  <div class="empty-state">
    <i class="fas fa-shopping-cart"></i>
    <h3>Giỏ hàng trống</h3>
    <p>Bạn chưa thêm sản phẩm nào vào giỏ hàng.</p>
    <a href="/Product/" class="btn btn-primary mt-4">
      <i class="fas fa-shopping-bag"></i> Mua sắm ngay
    </a>
  </div>

<?php else: ?>

  <div class="cart-layout">

    <!-- Danh sách sản phẩm -->
    <div class="cart-items">
      <?php
        $grandTotal = 0;
        foreach ($_SESSION['cart'] as $id => $item):
          // Fix: đảm bảo price là số thuần
          $price    = isset($item['price']) ? (float) $item['price'] : 0;
          $qty      = isset($item['quantity']) ? (int) $item['quantity'] : 1;
          $subtotal = $price * $qty;
          $grandTotal += $subtotal;

          $name  = isset($item['name'])        ? htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8')        : '';
          $desc  = isset($item['description']) ? htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8') : '';
          $image = isset($item['image'])       ? $item['image']       : '';
      ?>
      <div class="cart-item-card">

        <!-- Ảnh sản phẩm -->
        <div class="cart-item-img-wrap">
          <?php if (!empty($image)): ?>
            <img src="/<?php echo htmlspecialchars($image, ENT_QUOTES, 'UTF-8'); ?>"
                 alt="<?php echo $name; ?>"
                 class="cart-item-img">
          <?php else: ?>
            <div class="cart-item-img-placeholder">
              <i class="fas fa-image"></i>
            </div>
          <?php endif; ?>
        </div>

        <!-- Thông tin -->
        <div class="cart-item-info">
          <h3 class="cart-item-name"><?php echo $name; ?></h3>
          <?php if (!empty($desc)): ?>
          <p class="cart-item-desc"><?php echo $desc; ?></p>
          <?php endif; ?>
          <div class="cart-item-meta">
            <span class="cart-item-unit-price">
              <i class="fas fa-tag"></i>
              <?php echo number_format($price, 0, ',', '.'); ?> ₫ / sản phẩm
            </span>
            <span class="cart-item-qty-badge">
              <i class="fas fa-layer-group"></i> x<?php echo $qty; ?>
            </span>
          </div>
        </div>

        <!-- Giá & Xóa -->
        <div class="cart-item-right">
          <div class="cart-item-subtotal">
            <?php echo number_format($subtotal, 0, ',', '.'); ?> ₫
          </div>
          <a href="/Product/removeFromCart/<?php echo $id; ?>"
             class="cart-item-remove"
             onclick="return confirm('Xóa sản phẩm này khỏi giỏ hàng?');">
            <i class="fas fa-trash-alt"></i> Xóa
          </a>
        </div>

      </div>
      <?php endforeach; ?>
    </div>

    <!-- Tóm tắt & Thanh toán -->
    <div class="cart-sidebar">
      <div class="cart-summary">
        <div class="cart-summary-title">
          <i class="fas fa-receipt" style="color:var(--gold);"></i> Tổng đơn hàng
        </div>

        <div class="cart-summary-row">
          <span>Số lượng mặt hàng</span>
          <span><?php echo count($_SESSION['cart']); ?> sản phẩm</span>
        </div>

        <div class="cart-summary-row">
          <span>Tạm tính</span>
          <span><?php echo number_format($grandTotal, 0, ',', '.'); ?> ₫</span>
        </div>

        <div class="cart-summary-row">
          <span>Phí vận chuyển</span>
          <span style="color:var(--sage);font-weight:600;">Miễn phí</span>
        </div>

        <div class="cart-summary-row total">
          <span>Tổng cộng</span>
          <span><?php echo number_format($grandTotal, 0, ',', '.'); ?> ₫</span>
        </div>

        <div style="margin-top:1.25rem;display:flex;flex-direction:column;gap:0.6rem;">
          <a href="/Product/checkout" class="btn btn-primary" style="justify-content:center;">
            <i class="fas fa-credit-card"></i> Tiến hành thanh toán
          </a>
          <a href="/Product/" class="btn btn-secondary" style="justify-content:center;">
            <i class="fas fa-shopping-bag"></i> Mua thêm sản phẩm
          </a>
        </div>
      </div>
    </div>

  </div><!-- /.cart-layout -->

<?php endif; ?>

<style>
  /* ── CART LAYOUT ── */
  .cart-layout {
    display: grid;
    grid-template-columns: 1fr 340px;
    gap: 1.75rem;
    align-items: start;
  }

  /* ── CART ITEM CARD ── */
  .cart-item-card {
    background: #fff;
    border-radius: 14px;
    border: 1px solid rgba(201,168,76,0.12);
    box-shadow: 0 4px 20px rgba(26,26,46,0.06);
    display: flex;
    gap: 1.25rem;
    padding: 1.25rem;
    margin-bottom: 1rem;
    align-items: center;
    transition: box-shadow 0.2s, border-color 0.2s;
  }

  .cart-item-card:hover {
    box-shadow: 0 8px 30px rgba(26,26,46,0.11);
    border-color: rgba(201,168,76,0.28);
  }

  /* Ảnh */
  .cart-item-img-wrap {
    flex-shrink: 0;
    width: 100px;
    height: 100px;
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid #F0EDE8;
  }

  .cart-item-img {
    width: 100%; height: 100%;
    object-fit: cover; display: block;
  }

  .cart-item-img-placeholder {
    width: 100%; height: 100%;
    background: linear-gradient(135deg, #F0EDE8, #E5DFD5);
    display: flex; align-items: center; justify-content: center;
    font-size: 2rem; color: rgba(201,168,76,0.4);
  }

  /* Info */
  .cart-item-info { flex: 1; min-width: 0; }

  .cart-item-name {
    font-family: 'Playfair Display', serif;
    font-size: 1.05rem; font-weight: 700;
    color: var(--ink); margin: 0 0 0.4rem;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
  }

  .cart-item-desc {
    font-size: 0.82rem; color: #7A7A95;
    line-height: 1.5; margin: 0 0 0.6rem;
    display: -webkit-box; -webkit-line-clamp: 2;
    -webkit-box-orient: vertical; overflow: hidden;
  }

  .cart-item-meta {
    display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;
  }

  .cart-item-unit-price {
    font-size: 0.8rem; color: #9090A8;
    display: flex; align-items: center; gap: 5px;
  }

  .cart-item-unit-price i { color: var(--gold); font-size: 0.7rem; }

  .cart-item-qty-badge {
    background: rgba(201,168,76,0.1);
    color: var(--gold); font-size: 0.8rem;
    font-weight: 700; padding: 3px 10px;
    border-radius: 20px; display: flex;
    align-items: center; gap: 5px;
  }

  /* Right */
  .cart-item-right {
    flex-shrink: 0;
    display: flex; flex-direction: column;
    align-items: flex-end; gap: 0.75rem;
  }

  .cart-item-subtotal {
    font-size: 1.1rem; font-weight: 700; color: var(--gold);
    white-space: nowrap;
  }

  .cart-item-remove {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 0.78rem; font-weight: 600;
    color: var(--rose); text-decoration: none;
    padding: 5px 10px; border-radius: 8px;
    border: 1px solid rgba(192,98,106,0.25);
    transition: all 0.2s;
  }

  .cart-item-remove:hover {
    background: var(--rose); color: #fff;
    text-decoration: none; border-color: var(--rose);
  }

  /* ── SIDEBAR SUMMARY ── */
  .cart-summary {
    background: #fff;
    border-radius: 16px;
    border: 1px solid rgba(201,168,76,0.15);
    box-shadow: 0 8px 30px rgba(26,26,46,0.09);
    padding: 1.5rem;
    position: sticky;
    top: 90px;
  }

  .cart-summary-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.05rem; font-weight: 700;
    color: var(--ink); margin-bottom: 1.25rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #F0EDE8;
    display: flex; align-items: center; gap: 8px;
  }

  .cart-summary-row {
    display: flex; justify-content: space-between;
    align-items: center; padding: 0.55rem 0;
    border-bottom: 1px solid #F8F4EE;
    font-size: 0.875rem; color: #5A5A75;
  }

  .cart-summary-row:last-of-type { border-bottom: none; }

  .cart-summary-row.total {
    font-weight: 700; font-size: 1rem;
    color: var(--ink); margin-top: 0.5rem;
    padding-top: 0.75rem;
    border-top: 2px solid rgba(201,168,76,0.2);
    border-bottom: none;
  }

  .cart-summary-row.total span:last-child {
    color: var(--gold); font-size: 1.2rem;
  }

  @media (max-width: 900px) {
    .cart-layout { grid-template-columns: 1fr; }
    .cart-summary { position: static; }
  }

  @media (max-width: 600px) {
    .cart-item-card { flex-wrap: wrap; }
    .cart-item-right { flex-direction: row; align-items: center; width: 100%; justify-content: space-between; }
    .cart-item-img-wrap { width: 80px; height: 80px; }
  }
</style>

<?php include 'app/views/shares/footer.php'; ?>