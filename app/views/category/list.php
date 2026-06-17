<?php include 'app/views/shares/header.php'; ?>

<div class="page-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
  <div>
    <h1><i class="fas fa-folder-open" style="color:var(--gold);margin-right:10px;font-size:1.6rem;"></i>Quản lý danh mục</h1>
    <p style="color:#94a3b8;font-size:0.875rem;margin-top:6px;">
      <?php echo count($categories); ?> danh mục sản phẩm
    </p>
  </div>
</div>

<?php if (empty($categories)): ?>
<div class="empty-state" style="padding:5rem 2rem;">
  <i class="fas fa-folder-open" style="font-size:4rem;color:rgba(201,168,76,0.25);display:block;margin-bottom:1.5rem;"></i>
  <h3 style="font-family:'Playfair Display',serif;font-size:1.5rem;color:#5A5A75;margin-bottom:0.75rem;">Chưa có danh mục nào</h3>
  <p style="color:#9090A8;margin-bottom:2rem;">Không tìm thấy danh mục sản phẩm nào trong cơ sở dữ liệu.</p>
</div>
<?php else: ?>
<div class="card-custom" style="padding: 1.5rem; margin-top: 1rem; overflow-x: auto;">
  <table class="table" style="color: var(--ink); border-collapse: collapse; width: 100%;">
    <thead>
      <tr style="border-bottom: 2px solid var(--border); text-align: left;">
        <th style="padding: 12px; font-weight: 600;">ID</th>
        <th style="padding: 12px; font-weight: 600;">Tên danh mục</th>
        <th style="padding: 12px; font-weight: 600;">Mô tả</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($categories as $cat): ?>
      <tr style="border-bottom: 1px solid rgba(201,168,76,0.1); transition: background 0.2s;">
        <td style="padding: 12px; font-weight: 500; color: var(--gold);"><?php echo $cat->id; ?></td>
        <td style="padding: 12px; font-weight: 600;"><?php echo htmlspecialchars($cat->name, ENT_QUOTES, 'UTF-8'); ?></td>
        <td style="padding: 12px; color: #6B6B8A;"><?php echo htmlspecialchars($cat->description ?? 'Không có mô tả', ENT_QUOTES, 'UTF-8'); ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>

<?php include 'app/views/shares/footer.php'; ?>
