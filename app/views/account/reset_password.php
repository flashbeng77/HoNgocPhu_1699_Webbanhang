<?php include 'app/views/shares/header.php'; ?>

<div class="page-header">
  <h1>Đặt lại mật khẩu</h1>
</div>

<div class="form-section" style="max-width: 500px; margin: 0 auto;">
  <div id="reset-pass-error-alert" class="alert alert-danger" style="margin-bottom: 1.5rem; display: none;"></div>
  <div id="reset-pass-success-alert" class="alert alert-success" style="background: #E8F5E9; border-color: #C8E6C9; color: #2E7D32; border-radius: 10px; padding: 1rem 1.25rem; margin-bottom: 1.5rem; display: none;"></div>

  <form id="reset-password-form">
    <input type="hidden" id="token" name="token" value="<?php echo htmlspecialchars($_GET['token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
    
    <div class="form-group">
      <label for="password"><i class="fas fa-lock"></i> Mật khẩu mới</label>
      <input type="password" id="password" name="password" class="form-control" placeholder="Nhập mật khẩu mới..." required>
    </div>

    <div class="form-group">
      <label for="confirmpassword"><i class="fas fa-key"></i> Xác nhận mật khẩu mới</label>
      <input type="password" id="confirmpassword" name="confirmpassword" class="form-control" placeholder="Xác nhận mật khẩu mới..." required>
    </div>

    <div class="form-actions" style="margin-top: 1.5rem;">
      <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
        <i class="fas fa-save"></i> Lưu mật khẩu mới
      </button>
    </div>
  </form>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const form = document.getElementById("reset-password-form");
    const errorAlert = document.getElementById("reset-pass-error-alert");
    const successAlert = document.getElementById("reset-pass-success-alert");

    form.addEventListener("submit", async function(e) {
        e.preventDefault();
        errorAlert.style.display = "none";
        successAlert.style.display = "none";

        const token = document.getElementById("token").value;
        const password = document.getElementById("password").value;
        const confirmpassword = document.getElementById("confirmpassword").value;

        if (password !== confirmpassword) {
            errorAlert.textContent = "Mật khẩu mới không trùng khớp.";
            errorAlert.style.display = "block";
            return;
        }

        try {
            const formData = new URLSearchParams();
            formData.append('token', token);
            formData.append('password', password);
            formData.append('confirmpassword', confirmpassword);

            const response = await fetch('/api/account/resetPassword', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: formData.toString()
            });

            const data = await response.json();

            if (response.ok) {
                successAlert.textContent = data.message || "Đặt lại mật khẩu thành công!";
                successAlert.style.display = "block";
                setTimeout(() => {
                    window.location.href = '/account/login';
                }, 2000);
            } else {
                errorAlert.textContent = data.error || "Có lỗi xảy ra.";
                errorAlert.style.display = "block";
            }
        } catch (err) {
            console.error("Reset password request error:", err);
            errorAlert.textContent = "Không thể kết nối đến máy chủ.";
            errorAlert.style.display = "block";
        }
    });
});
</script>

<?php include 'app/views/shares/footer.php'; ?>
