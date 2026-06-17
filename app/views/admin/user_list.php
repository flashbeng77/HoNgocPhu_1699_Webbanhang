<?php include 'app/views/shares/header.php'; ?>

<div class="page-header d-flex justify-content-between align-items-center">
  <h1><i class="fas fa-users-cog" style="color:var(--gold);margin-right:10px;"></i>Quản lý người dùng</h1>
</div>

<?php
// Thống kê nhanh
$totalUsers  = 0;
$totalAdmins = 0;
$totalLocked = 0;
foreach ($users as $u) {
    if ($u->role === 'admin') $totalAdmins++;
    else $totalUsers++;
    if (($u->status ?? 'active') === 'locked') $totalLocked++;
}
?>

<!-- STATS BAR -->
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:2rem;">
  <div style="background:#fff;border-radius:14px;padding:1.25rem 1.5rem;border:1px solid rgba(201,168,76,0.15);box-shadow:0 4px 20px rgba(26,26,46,0.07);display:flex;align-items:center;gap:1rem;">
    <div style="width:48px;height:48px;border-radius:12px;background:rgba(201,168,76,0.12);display:flex;align-items:center;justify-content:center;font-size:1.4rem;color:var(--gold);"><i class="fas fa-users"></i></div>
    <div><div style="font-size:1.8rem;font-weight:700;color:var(--ink);font-family:'Playfair Display',serif;"><?php echo $totalUsers; ?></div><div style="font-size:0.8rem;color:#94a3b8;font-weight:500;">Người dùng</div></div>
  </div>
  <div style="background:#fff;border-radius:14px;padding:1.25rem 1.5rem;border:1px solid rgba(201,168,76,0.15);box-shadow:0 4px 20px rgba(26,26,46,0.07);display:flex;align-items:center;gap:1rem;">
    <div style="width:48px;height:48px;border-radius:12px;background:rgba(124,58,237,0.12);display:flex;align-items:center;justify-content:center;font-size:1.4rem;color:#7c3aed;"><i class="fas fa-shield-alt"></i></div>
    <div><div style="font-size:1.8rem;font-weight:700;color:var(--ink);font-family:'Playfair Display',serif;"><?php echo $totalAdmins; ?></div><div style="font-size:0.8rem;color:#94a3b8;font-weight:500;">Quản trị viên</div></div>
  </div>
  <div style="background:#fff;border-radius:14px;padding:1.25rem 1.5rem;border:1px solid rgba(201,168,76,0.15);box-shadow:0 4px 20px rgba(26,26,46,0.07);display:flex;align-items:center;gap:1rem;">
    <div style="width:48px;height:48px;border-radius:12px;background:rgba(192,98,106,0.12);display:flex;align-items:center;justify-content:center;font-size:1.4rem;color:var(--rose);"><i class="fas fa-lock"></i></div>
    <div><div style="font-size:1.8rem;font-weight:700;color:var(--ink);font-family:'Playfair Display',serif;"><?php echo $totalLocked; ?></div><div style="font-size:0.8rem;color:#94a3b8;font-weight:500;">Đã bị khóa</div></div>
  </div>
</div>

<!-- TABLE -->
<div class="card-custom" style="overflow:hidden;">
  <div style="padding:1.25rem 1.5rem;border-bottom:1px solid rgba(201,168,76,0.12);display:flex;align-items:center;justify-content:space-between;">
    <span style="font-weight:600;font-size:0.95rem;color:var(--ink-light);">Danh sách tài khoản (<?php echo count($users); ?>)</span>
    <span style="font-size:0.8rem;color:#94a3b8;">Chỉ Admin mới thấy trang này</span>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle" style="margin:0;">
      <thead style="background:rgba(201,168,76,0.07);">
        <tr>
          <th style="padding:1rem 1.5rem;font-size:0.75rem;text-transform:uppercase;letter-spacing:0.08em;color:#94a3b8;font-weight:600;">Tài khoản</th>
          <th style="padding:1rem;font-size:0.75rem;text-transform:uppercase;letter-spacing:0.08em;color:#94a3b8;font-weight:600;">Họ tên</th>
          <th style="padding:1rem;font-size:0.75rem;text-transform:uppercase;letter-spacing:0.08em;color:#94a3b8;font-weight:600;">Email</th>
          <th style="padding:1rem;font-size:0.75rem;text-transform:uppercase;letter-spacing:0.08em;color:#94a3b8;font-weight:600;">Vai trò</th>
          <th style="padding:1rem;font-size:0.75rem;text-transform:uppercase;letter-spacing:0.08em;color:#94a3b8;font-weight:600;">Trạng thái</th>
          <th style="padding:1rem;font-size:0.75rem;text-transform:uppercase;letter-spacing:0.08em;color:#94a3b8;font-weight:600;text-align:center;">Hành động</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $user): ?>
        <tr style="transition:background 0.15s;">
          <!-- Avatar + Username -->
          <td style="padding:1rem 1.5rem;">
            <div style="display:flex;align-items:center;gap:12px;">
              <div style="width:42px;height:42px;border-radius:50%;overflow:hidden;background:linear-gradient(135deg,#F0EDE8,#E5DFD5);border:2px solid rgba(201,168,76,0.25);flex-shrink:0;display:flex;align-items:center;justify-content:center;">
                <?php if(!empty($user->avatar)): ?>
                  <img src="<?php echo htmlspecialchars($user->avatar, ENT_QUOTES, 'UTF-8'); ?>" alt="Avatar" style="width:100%;height:100%;object-fit:cover;">
                <?php else: ?>
                  <i class="fas fa-user" style="font-size:1rem;color:rgba(201,168,76,0.5);"></i>
                <?php endif; ?>
              </div>
              <div>
                <div style="font-weight:600;color:var(--ink);font-size:0.9rem;"><?php echo htmlspecialchars($user->username, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php if($user->role === 'admin'): ?>
                <div style="font-size:0.75rem;color:#7c3aed;font-weight:500;"><i class="fas fa-crown"></i> Quản trị viên</div>
                <?php endif; ?>
              </div>
            </div>
          </td>

          <!-- Họ tên -->
          <td style="padding:1rem;color:#4a5568;font-size:0.9rem;"><?php echo htmlspecialchars($user->fullname, ENT_QUOTES, 'UTF-8'); ?></td>

          <!-- Email -->
          <td style="padding:1rem;font-size:0.875rem;color:#64748b;"><?php echo htmlspecialchars($user->email ?? '—', ENT_QUOTES, 'UTF-8'); ?></td>

          <!-- Vai trò -->
          <td style="padding:1rem;">
            <?php if ($user->role === 'admin'): ?>
              <span style="background:rgba(124,58,237,0.12);color:#7c3aed;padding:4px 12px;border-radius:20px;font-size:0.78rem;font-weight:700;letter-spacing:0.03em;"><i class="fas fa-shield-alt"></i> Admin</span>
            <?php else: ?>
              <span style="background:rgba(30,64,175,0.1);color:#3b82f6;padding:4px 12px;border-radius:20px;font-size:0.78rem;font-weight:600;letter-spacing:0.03em;"><i class="fas fa-user"></i> User</span>
            <?php endif; ?>
          </td>

          <!-- Trạng thái -->
          <td style="padding:1rem;">
            <?php if (($user->status ?? 'active') === 'active'): ?>
              <span style="display:inline-flex;align-items:center;gap:5px;color:#059669;font-weight:600;font-size:0.875rem;"><span style="width:8px;height:8px;border-radius:50%;background:#059669;display:inline-block;"></span>Hoạt động</span>
            <?php else: ?>
              <span style="display:inline-flex;align-items:center;gap:5px;color:var(--rose);font-weight:600;font-size:0.875rem;"><span style="width:8px;height:8px;border-radius:50%;background:var(--rose);display:inline-block;"></span>Bị khóa</span>
            <?php endif; ?>
          </td>

          <!-- Hành động -->
          <td style="padding:1rem;text-align:center;">
            <?php if ($user->role !== 'admin'): ?>
              <div style="display:flex;gap:8px;justify-content:center;">
                <!-- Nút khóa / mở khóa -->
                <form action="/user/toggleLock/<?php echo urlencode($user->username); ?>" method="post" style="display:inline;">
                  <?php if (($user->status ?? 'active') === 'active'): ?>
                    <button type="submit" class="btn btn-danger" style="padding:0.35rem 0.75rem;font-size:0.8rem;" onclick="return confirm('Khóa tài khoản <?php echo htmlspecialchars($user->username, ENT_QUOTES); ?>?');" title="Khóa tài khoản">
                      <i class="fas fa-lock"></i> Khóa
                    </button>
                  <?php else: ?>
                    <button type="submit" class="btn btn-success" style="padding:0.35rem 0.75rem;font-size:0.8rem;" title="Mở khóa tài khoản">
                      <i class="fas fa-unlock"></i> Mở
                    </button>
                  <?php endif; ?>
                </form>

                <!-- Nút xóa -->
                <form action="/user/delete/<?php echo urlencode($user->username); ?>" method="post" style="display:inline;">
                  <button type="submit" class="btn btn-danger" style="padding:0.35rem 0.75rem;font-size:0.8rem;background:#fff5f5;color:var(--rose);border:1px solid #feb2b2;" onclick="return confirm('⚠️ Xóa vĩnh viễn tài khoản \"<?php echo htmlspecialchars($user->username, ENT_QUOTES); ?>\"? Không thể khôi phục!');" title="Xóa tài khoản">
                    <i class="fas fa-trash-alt"></i>
                  </button>
                </form>
              </div>
            <?php else: ?>
              <span style="color:#94a3b8;font-size:0.82rem;"><i class="fas fa-shield-alt"></i> Được bảo vệ</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
