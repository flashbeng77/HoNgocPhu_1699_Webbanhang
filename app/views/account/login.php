<?php include 'app/views/shares/header.php'; ?>

<div class="page-header">
  <h1>Đăng nhập</h1>
</div>

<div class="form-section" style="max-width: 500px; margin: 0 auto;">
  <div id="login-error-alert" class="alert alert-danger" style="margin-bottom: 1.5rem; display: none;"></div>
  
  <form id="login-form">
    <div class="form-group">
      <label for="email"><i class="fas fa-envelope"></i> Email</label>
      <input type="email" id="email" name="email" class="form-control" placeholder="Nhập địa chỉ email..." required>
    </div>

    <div class="form-group">
      <label for="password"><i class="fas fa-lock"></i> Mật khẩu</label>
      <input type="password" id="password" name="password" class="form-control" placeholder="Nhập mật khẩu..." required>
    </div>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; font-size: 0.9rem;">
      <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; color: #6B6B8A;">
        <input type="checkbox" name="remember" id="remember"> Ghi nhớ đăng nhập
      </label>
      <a href="/account/forgotPassword" style="color: var(--gold); font-weight: 600; text-decoration: none;">Quên mật khẩu?</a>
    </div>

    <div class="form-actions" style="margin-top: 1.5rem;">
      <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
        <i class="fas fa-sign-in-alt"></i> Đăng nhập
      </button>
    </div>

    <div style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem;">
      <p style="color: #6B6B8A;">Chưa có tài khoản? <a href="/account/register" style="color: var(--gold); font-weight: 600; text-decoration: none;">Đăng ký ngay</a></p>
    </div>
  </form>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Redirect if already logged in
    if (localStorage.getItem('token')) {
        window.location.href = '/Product';
    }

    const form = document.getElementById("login-form");
    const errorAlert = document.getElementById("login-error-alert");

    form.addEventListener("submit", async function(e) {
        e.preventDefault();
        errorAlert.style.display = "none";

        const email = document.getElementById("email").value;
        const password = document.getElementById("password").value;

        try {
            const formData = new URLSearchParams();
            formData.append('email', email);
            formData.append('password', password);

            const response = await fetch('/api/account/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: formData.toString()
            });

            const data = await response.json();

            if (response.ok) {
                localStorage.setItem('token', data.token);
                window.location.href = '/Product';
            } else {
                errorAlert.textContent = data.error || "Có lỗi xảy ra khi đăng nhập.";
                errorAlert.style.display = "block";
            }
        } catch (err) {
            console.error("Login request error:", err);
            errorAlert.textContent = "Không thể kết nối đến máy chủ.";
            errorAlert.style.display = "block";
        }
    });
});
</script>

<?php include 'app/views/shares/footer.php'; ?>