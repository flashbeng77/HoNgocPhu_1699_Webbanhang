<?php include 'app/views/shares/header.php'; ?>

<div class="page-header">
  <h1>Quên mật khẩu</h1>
</div>

<div class="form-section" style="max-width: 500px; margin: 0 auto;">
  <div id="reset-error-alert" class="alert alert-danger" style="margin-bottom: 1.5rem; display: none;"></div>
  <div id="reset-success-alert" class="alert alert-success" style="background: #E8F5E9; border-color: #C8E6C9; color: #2E7D32; border-radius: 10px; padding: 1rem 1.25rem; margin-bottom: 1.5rem; display: none;"></div>

  <form id="forgot-password-form">
    <p style="color: #6B6B8A; font-size: 0.95rem; margin-bottom: 1.5rem; line-height: 1.6;">Vui lòng nhập địa chỉ email đã đăng ký của bạn. Chúng tôi sẽ gửi một liên kết để bạn có thể đặt lại mật khẩu mới.</p>
    
    <div class="form-group">
      <label for="email"><i class="fas fa-envelope"></i> Email đã đăng ký</label>
      <input type="email" id="email" name="email" class="form-control" placeholder="Nhập địa chỉ email..." required>
    </div>

    <div class="form-actions" style="margin-top: 1.5rem;">
      <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
        <i class="fas fa-paper-plane"></i> Gửi liên kết
      </button>
    </div>

    <div style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem;">
      <a href="/account/login" style="color: var(--gold); font-weight: 600; text-decoration: none;">Quay lại đăng nhập</a>
    </div>
  </form>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const form = document.getElementById("forgot-password-form");
    const errorAlert = document.getElementById("reset-error-alert");
    const successAlert = document.getElementById("reset-success-alert");

    form.addEventListener("submit", async function(e) {
        e.preventDefault();
        errorAlert.style.display = "none";
        successAlert.style.display = "none";

        const email = document.getElementById("email").value;

        try {
            const formData = new URLSearchParams();
            formData.append('email', email);

            const response = await fetch('/api/account/forgotPassword', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: formData.toString()
            });

            const data = await response.json();

            if (response.ok) {
                // Show reset link in simulation
                successAlert.innerHTML = `Mô phỏng: Đã tạo link đặt lại mật khẩu! <br><a href="${data.reset_link}" style="font-weight: 700; color: #1B5E20; text-decoration: underline;">Click vào đây để đặt lại mật khẩu</a>`;
                successAlert.style.display = "block";
            } else {
                errorAlert.textContent = data.error || "Có lỗi xảy ra.";
                errorAlert.style.display = "block";
            }
        } catch (err) {
            console.error("Forgot password request error:", err);
            errorAlert.textContent = "Không thể kết nối đến máy chủ.";
            errorAlert.style.display = "block";
        }
    });
});
</script>

<?php include 'app/views/shares/footer.php'; ?>
