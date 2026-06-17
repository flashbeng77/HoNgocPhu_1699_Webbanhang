<?php include 'app/views/shares/header.php'; ?>

<div class="page-header">
  <h1>Đăng ký tài khoản</h1>
</div>

<div id="register-error-alert" class="alert alert-danger" style="display: none; max-width: 600px; margin: 0 auto 1.5rem;"></div>

<div class="form-section" style="max-width: 600px; margin: 0 auto;">
  <form id="register-form">
    
    <div class="form-row-2" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
      <div class="form-group">
        <label for="username"><i class="fas fa-user"></i> Tên đăng nhập</label>
        <input type="text" id="username" name="username" class="form-control" placeholder="Tên đăng nhập..." required>
      </div>

      <div class="form-group">
        <label for="fullname"><i class="fas fa-id-card"></i> Họ và tên</label>
        <input type="text" id="fullname" name="fullname" class="form-control" placeholder="Họ và tên đầy đủ..." required>
      </div>
    </div>

    <div class="form-group" style="margin-top: 1.25rem;">
      <label for="email"><i class="fas fa-envelope"></i> Email</label>
      <input type="email" id="email" name="email" class="form-control" placeholder="Địa chỉ email hợp lệ..." required>
    </div>

    <div class="form-row-2" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; margin-top: 1rem;">
      <div class="form-group">
        <label for="password"><i class="fas fa-lock"></i> Mật khẩu</label>
        <input type="password" id="password" name="password" class="form-control" placeholder="Mật khẩu..." required>
      </div>

      <div class="form-group">
        <label for="confirmpassword"><i class="fas fa-key"></i> Xác nhận mật khẩu</label>
        <input type="password" id="confirmpassword" name="confirmpassword" class="form-control" placeholder="Xác nhận mật khẩu..." required>
      </div>
    </div>

    <div class="form-actions" style="margin-top: 1.5rem;">
      <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
        <i class="fas fa-user-plus"></i> Đăng ký
      </button>
    </div>

    <div style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem;">
      <p style="color: #6B6B8A;">Đã có tài khoản? <a href="/account/login" style="color: var(--gold); font-weight: 600; text-decoration: none;">Đăng nhập</a></p>
    </div>
  </form>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    if (localStorage.getItem('token')) {
        window.location.href = '/Product';
    }

    const form = document.getElementById("register-form");
    const errorAlert = document.getElementById("register-error-alert");

    form.addEventListener("submit", async function(e) {
        e.preventDefault();
        errorAlert.style.display = "none";

        const username = document.getElementById("username").value;
        const fullname = document.getElementById("fullname").value;
        const email = document.getElementById("email").value;
        const password = document.getElementById("password").value;
        const confirmpassword = document.getElementById("confirmpassword").value;

        if (password !== confirmpassword) {
            errorAlert.textContent = "Mật khẩu và xác nhận mật khẩu không khớp.";
            errorAlert.style.display = "block";
            return;
        }

        try {
            const formData = new URLSearchParams();
            formData.append('username', username);
            formData.append('fullname', fullname);
            formData.append('email', email);
            formData.append('password', password);
            formData.append('confirmpassword', confirmpassword);

            const response = await fetch('/api/account/register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: formData.toString()
            });

            const data = await response.json();

            if (response.ok) {
                localStorage.setItem('token', data.token);
                alert('Đăng ký thành công! Bạn đã tự động đăng nhập.');
                window.location.href = '/Product';
            } else {
                errorAlert.textContent = data.error || "Có lỗi xảy ra trong quá trình đăng ký.";
                errorAlert.style.display = "block";
            }
        } catch (err) {
            console.error("Register request error:", err);
            errorAlert.textContent = "Không thể kết nối đến máy chủ.";
            errorAlert.style.display = "block";
        }
    });
});
</script>

<?php include 'app/views/shares/footer.php'; ?>