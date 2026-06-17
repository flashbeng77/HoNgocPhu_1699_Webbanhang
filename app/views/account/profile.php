<?php include 'app/views/shares/header.php'; ?>

<script>
// Route protection
if (!checkLoginRequired()) {
    window.stop(); // Stop loading page resources
}
</script>

<div class="page-header">
  <h1>Hồ sơ cá nhân</h1>
</div>

<div class="form-section" style="max-width: 600px; margin: 0 auto;">
  <div id="profile-error-alert" class="alert alert-danger" style="margin-bottom: 1.5rem; display: none;"></div>
  <div id="profile-success-alert" class="alert alert-success" style="background: #E8F5E9; border-color: #C8E6C9; color: #2E7D32; border-radius: 10px; padding: 1rem 1.25rem; margin-bottom: 1.5rem; display: none;"></div>

  <form id="profile-form">
    
    <div style="text-align: center; margin-bottom: 2rem;">
      <div style="width: 120px; height: 120px; border-radius: 50%; overflow: hidden; margin: 0 auto 1rem; border: 3px solid var(--gold); background: #f0f0f0; display: flex; align-items: center; justify-content: center;">
        <img id="user-avatar" src="" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover; display: none;">
        <i id="user-avatar-placeholder" class="fas fa-user" style="font-size: 60px; color: #ccc;"></i>
      </div>
      <div class="form-group">
        <label for="avatar" style="cursor: pointer; color: var(--gold); font-weight: 600; font-size: 0.9rem;"><i class="fas fa-camera"></i> Thay đổi ảnh đại diện</label>
        <input type="file" id="avatar" name="avatar" class="form-control" accept="image/*" style="display: none;">
        <div id="file-name" style="font-size: 0.8rem; color: #666; margin-top: 5px;"></div>
      </div>
    </div>

    <div class="form-group">
      <label for="username"><i class="fas fa-user-circle"></i> Tên đăng nhập (Không thể đổi)</label>
      <input type="text" id="username" class="form-control" readonly style="background: #e9ecef; cursor: not-allowed;">
    </div>

    <div class="form-group">
      <label for="fullname"><i class="fas fa-id-card"></i> Họ và tên</label>
      <input type="text" id="fullname" name="fullname" class="form-control" required>
    </div>

    <div class="form-group">
      <label for="email"><i class="fas fa-envelope"></i> Email</label>
      <input type="email" id="email" name="email" class="form-control" required>
    </div>

    <div class="form-actions" style="margin-top: 2rem;">
      <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
        <i class="fas fa-save"></i> Cập nhật hồ sơ
      </button>
    </div>
  </form>
</div>

<div class="form-section" style="max-width: 600px; margin: 2rem auto;">
  <h3 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; margin-bottom: 1.5rem;"><i class="fas fa-key"></i> Đổi mật khẩu</h3>
  
  <div id="password-error-alert" class="alert alert-danger" style="margin-bottom: 1.5rem; display: none;"></div>
  <div id="password-success-alert" class="alert alert-success" style="background: #E8F5E9; border-color: #C8E6C9; color: #2E7D32; border-radius: 10px; padding: 1rem 1.25rem; margin-bottom: 1.5rem; display: none;"></div>

  <form id="password-form">
    <div class="form-group">
      <label for="old_password"><i class="fas fa-lock"></i> Mật khẩu hiện tại</label>
      <input type="password" id="old_password" name="old_password" class="form-control" placeholder="Nhập mật khẩu hiện tại..." required>
    </div>
    
    <div class="form-group">
      <label for="new_password"><i class="fas fa-unlock-alt"></i> Mật khẩu mới</label>
      <input type="password" id="new_password" name="new_password" class="form-control" placeholder="Nhập mật khẩu mới..." required>
    </div>

    <div class="form-group">
      <label for="confirm_password"><i class="fas fa-check-circle"></i> Xác nhận mật khẩu mới</label>
      <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Nhập lại mật khẩu mới..." required>
    </div>

    <div class="form-actions" style="margin-top: 2rem;">
      <button type="submit" class="btn btn-warning" style="width: 100%; justify-content: center;">
        <i class="fas fa-key"></i> Đổi mật khẩu
      </button>
    </div>
  </form>
</div>

<script>
document.addEventListener("DOMContentLoaded", async function() {
    const profileForm = document.getElementById("profile-form");
    const passwordForm = document.getElementById("password-form");
    const avatarInput = document.getElementById("avatar");

    const profileError = document.getElementById("profile-error-alert");
    const profileSuccess = document.getElementById("profile-success-alert");
    const passwordError = document.getElementById("password-error-alert");
    const passwordSuccess = document.getElementById("password-success-alert");

    // Load Profile Info
    try {
        const res = await fetch('/api/account/me', {
            headers: getAuthHeaders()
        });

        if (res.ok) {
            const data = await res.json();
            document.getElementById("username").value = data.username;
            document.getElementById("fullname").value = data.fullname;
            document.getElementById("email").value = data.email || '';
            
            if (data.avatar) {
                const img = document.getElementById("user-avatar");
                img.src = '/' + data.avatar;
                img.style.display = "block";
                document.getElementById("user-avatar-placeholder").style.display = "none";
            }
        } else {
            window.location.href = '/account/login';
        }
    } catch(err) {
        console.error("Load profile error:", err);
    }

    // Handle Avatar change
    avatarInput.addEventListener("change", async function() {
        const file = this.files[0];
        if (!file) return;

        document.getElementById('file-name').textContent = file.name;
        profileError.style.display = "none";
        profileSuccess.style.display = "none";

        const formData = new FormData();
        formData.append('avatar', file);

        try {
            const res = await fetch('/api/account/avatar', {
                method: 'POST',
                headers: getAuthHeaders(), // Authorization header
                body: formData
            });

            const data = await res.json();

            if (res.ok) {
                const img = document.getElementById("user-avatar");
                img.src = '/' + data.avatar;
                img.style.display = "block";
                document.getElementById("user-avatar-placeholder").style.display = "none";
                profileSuccess.textContent = data.message;
                profileSuccess.style.display = "block";
            } else {
                profileError.textContent = data.error || "Lỗi tải ảnh lên.";
                profileError.style.display = "block";
            }
        } catch(err) {
            console.error("Avatar upload error:", err);
            profileError.textContent = "Không thể kết nối máy chủ.";
            profileError.style.display = "block";
        }
    });

    // Update Profile Information
    profileForm.addEventListener("submit", async function(e) {
        e.preventDefault();
        profileError.style.display = "none";
        profileSuccess.style.display = "none";

        const fullname = document.getElementById("fullname").value;
        const email = document.getElementById("email").value;

        try {
            const formData = new URLSearchParams();
            formData.append('fullname', fullname);
            formData.append('email', email);

            const res = await fetch('/api/account/profile', {
                method: 'POST', // Handled as PUT/POST in route
                headers: {
                    ...getAuthHeaders(),
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: formData.toString()
            });

            const data = await res.json();

            if (res.ok) {
                profileSuccess.textContent = data.message;
                profileSuccess.style.display = "block";
                // Optionally update navigation header's profile display name
                setTimeout(() => window.location.reload(), 1500);
            } else {
                profileError.textContent = data.error || "Lỗi khi cập nhật hồ sơ.";
                profileError.style.display = "block";
            }
        } catch(err) {
            console.error("Profile update error:", err);
            profileError.textContent = "Không thể kết nối máy chủ.";
            profileError.style.display = "block";
        }
    });

    // Update Password
    passwordForm.addEventListener("submit", async function(e) {
        e.preventDefault();
        passwordError.style.display = "none";
        passwordSuccess.style.display = "none";

        const old_password = document.getElementById("old_password").value;
        const new_password = document.getElementById("new_password").value;
        const confirm_password = document.getElementById("confirm_password").value;

        if (new_password !== confirm_password) {
            passwordError.textContent = "Mật khẩu mới không trùng khớp.";
            passwordError.style.display = "block";
            return;
        }

        try {
            const formData = new URLSearchParams();
            formData.append('old_password', old_password);
            formData.append('new_password', new_password);
            formData.append('confirm_password', confirm_password);

            const res = await fetch('/api/account/password', {
                method: 'POST',
                headers: {
                    ...getAuthHeaders(),
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: formData.toString()
            });

            const data = await res.json();

            if (res.ok) {
                passwordSuccess.textContent = data.message;
                passwordSuccess.style.display = "block";
                passwordForm.reset();
            } else {
                passwordError.textContent = data.error || "Lỗi khi thay đổi mật khẩu.";
                passwordError.style.display = "block";
            }
        } catch(err) {
            console.error("Password change error:", err);
            passwordError.textContent = "Không thể kết nối máy chủ.";
            passwordError.style.display = "block";
        }
    });
});
</script>

<?php include 'app/views/shares/footer.php'; ?>
