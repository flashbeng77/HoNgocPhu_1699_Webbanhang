<?php include 'app/views/shares/header.php'; ?>

<div class="page-header">
  <h1>Chỉnh sửa sản phẩm</h1>
</div>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger">
  <ul>
    <?php foreach ($errors as $error): ?>
    <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
    <?php endforeach; ?>
  </ul>
</div>
<?php endif; ?>

<div class="form-section">
  <form method="POST" action="/Product/update" enctype="multipart/form-data" onsubmit="return validateForm();">
    <input type="hidden" name="id" value="<?php echo $product->id; ?>">

    <div class="form-row-2">
      <div class="form-group">
        <label for="name"><i class="fas fa-tag"></i> Tên sản phẩm</label>
        <input type="text" id="name" name="name" class="form-control"
               value="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>"
               required>
      </div>
      <div class="form-group">
        <label for="price"><i class="fas fa-coins"></i> Giá (VND)</label>
        <input type="number" id="price" name="price" class="form-control" step="0.01"
               value="<?php echo htmlspecialchars($product->price, ENT_QUOTES, 'UTF-8'); ?>"
               required>
      </div>
    </div>

    <div class="form-group">
      <label for="description"><i class="fas fa-align-left"></i> Mô tả</label>
      <textarea id="description" name="description" class="form-control" required
        ><?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?></textarea>
    </div>

    <div class="form-row-2">
      <div class="form-group">
        <label for="category_id"><i class="fas fa-folder"></i> Danh mục</label>
        <select id="category_id" name="category_id" class="form-control" required>
          <?php foreach ($categories as $category): ?>
          <option value="<?php echo $category->id; ?>"
            <?php echo $category->id == $product->category_id ? 'selected' : ''; ?>>
            <?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>
          </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label for="image"><i class="fas fa-image"></i> Hình ảnh</label>
        <input type="file" id="image" name="image" class="form-control" accept="image/*">
        <input type="hidden" name="existing_image" value="<?php echo $product->image; ?>">
        <?php if ($product->image): ?>
        <div class="img-preview-wrap">
          <img src="/<?php echo $product->image; ?>" alt="Ảnh hiện tại">
          <p style="font-size:0.75rem;color:#9090A8;margin-top:6px;margin-bottom:0;">Ảnh hiện tại</p>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">
        <i class="fas fa-save"></i> Lưu thay đổi
      </button>
      <a href="/Product/list" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Quay lại
      </a>
    </div>
  </form>
</div>

<style>
  .form-row-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.25rem;
  }
  .form-actions {
    display: flex;
    gap: 0.75rem;
    padding-top: 1rem;
    border-top: 1px solid #F0EDE8;
    margin-top: 0.5rem;
  }
  @media (max-width: 640px) {
    .form-row-2 { grid-template-columns: 1fr; }
  }
</style>

<?php include 'app/views/shares/footer.php'; ?>