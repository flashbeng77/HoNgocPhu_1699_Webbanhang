<?php include 'app/views/shares/header.php'; ?>

<?php if ($product): ?>
<div class="show-layout">

  <!-- Cột ảnh -->
  <div class="show-image-wrap">
    <?php if ($product->image): ?>
    <img src="/<?php echo htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8'); ?>"
         alt="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>">
    <?php else: ?>
    <div style="width:100%;height:400px;background:linear-gradient(135deg,#F0EDE8,#E5DFD5);display:flex;align-items:center;justify-content:center;font-size:5rem;color:rgba(201,168,76,0.3);">
      <i class="fas fa-image"></i>
    </div>
    <?php endif; ?>
  </div>

  <!-- Cột thông tin -->
  <div class="show-info">
    <div style="margin-bottom:0.75rem;">
      <span class="show-cat">
        <i class="fas fa-folder" style="font-size:0.7rem;"></i>
        <?php echo !empty($product->category_name)
          ? htmlspecialchars($product->category_name, ENT_QUOTES, 'UTF-8')
          : 'Chưa có danh mục'; ?>
      </span>
    </div>

    <h1 class="show-title">
      <?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>
    </h1>

    <p class="show-desc">
      <?php echo nl2br(htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8')); ?>
    </p>

    <div class="show-price">
      <?php echo number_format($product->price, 0, ',', '.'); ?> ₫
    </div>

    <div class="show-actions">
      <a href="/Product/addToCart/<?php echo $product->id; ?>" id="add-to-cart-btn" class="btn btn-success px-4" style="display: none;">
        <i class="fas fa-cart-plus"></i> Thêm vào giỏ hàng
      </a>
      <a href="/account/login" id="login-required-msg" class="btn btn-warning px-4" style="display: none;">
        <i class="fas fa-lock"></i> Vui lòng đăng nhập để mua hàng
      </a>
      <a href="/Product/list" class="btn btn-secondary px-4">
        <i class="fas fa-arrow-left"></i> Quay lại
      </a>
    </div>
  </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const token = localStorage.getItem('token');
    if (token) {
        document.getElementById('add-to-cart-btn').style.display = 'inline-block';
    } else {
        document.getElementById('login-required-msg').style.display = 'inline-block';
    }
});
</script>

<?php else: ?>
<div class="empty-state">
  <i class="fas fa-exclamation-circle"></i>
  <h3>Không tìm thấy sản phẩm</h3>
  <p>Sản phẩm bạn tìm kiếm không tồn tại hoặc đã bị xóa.</p>
  <a href="/Product/list" class="btn btn-secondary mt-4">
    <i class="fas fa-arrow-left"></i> Quay lại danh sách
  </a>
</div>
<?php endif; ?>

<?php include 'app/views/shares/footer.php'; ?>