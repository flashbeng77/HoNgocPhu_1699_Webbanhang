<?php include 'app/views/shares/header.php'; ?>

<div class="page-header">
  <h1>Thêm sản phẩm mới</h1>
</div>

<div id="error-alert" class="alert alert-danger" style="display: none;"></div>
<div id="success-alert" class="alert alert-success" style="display: none;"></div>

<div class="form-section">
  <form id="add-product-form">
    <div class="form-row-2">
      <div class="form-group">
        <label for="name"><i class="fas fa-tag"></i> Tên sản phẩm</label>
        <input type="text" id="name" name="name" class="form-control" placeholder="Nhập tên sản phẩm..." required>
      </div>
      <div class="form-group">
        <label for="price"><i class="fas fa-coins"></i> Giá (VND)</label>
        <input type="number" id="price" name="price" class="form-control" step="0.01" placeholder="0" required>
      </div>
    </div>

    <div class="form-group">
      <label for="description"><i class="fas fa-align-left"></i> Mô tả</label>
      <textarea id="description" name="description" class="form-control" placeholder="Mô tả chi tiết sản phẩm..." required></textarea>
    </div>

    <div class="form-row-2">
      <div class="form-group">
        <label for="category_id"><i class="fas fa-folder"></i> Danh mục</label>
        <select id="category_id" name="category_id" class="form-control" required>
          <option value="">-- Chọn danh mục --</option>
          <!-- Categories will be loaded via JS -->
        </select>
      </div>
      <div class="form-group">
        <label for="image"><i class="fas fa-image"></i> Hình ảnh</label>
        <input type="file" id="image" name="image" class="form-control" accept="image/*">
      </div>
    </div>

    <div class="form-actions">
      <button type="submit" id="submit-btn" class="btn btn-primary">
        <i class="fas fa-plus-circle"></i> Thêm sản phẩm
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

<script>
document.addEventListener('DOMContentLoaded', async function() {
    const token = localStorage.getItem('token');
    if (!token) {
        alert("Bạn không có quyền truy cập trang này.");
        window.location.href = '/Product/list';
        return;
    }
    
    // Check if admin
    const payload = parseJwt(token);
    if (!payload || payload.role !== 'admin') {
        alert("Bạn không có quyền truy cập trang này.");
        window.location.href = '/Product/list';
        return;
    }

    // Load categories
    try {
        const res = await fetch('/api/category');
        if (res.ok) {
            const categories = await res.json();
            const catSelect = document.getElementById('category_id');
            categories.forEach(c => {
                const opt = document.createElement('option');
                opt.value = c.id;
                opt.textContent = c.name;
                catSelect.appendChild(opt);
            });
        }
    } catch(err) {
        console.error("Load categories error:", err);
    }

    // Handle form submit
    const form = document.getElementById('add-product-form');
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const submitBtn = document.getElementById('submit-btn');
        const errorAlert = document.getElementById('error-alert');
        const successAlert = document.getElementById('success-alert');
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang xử lý...';
        errorAlert.style.display = 'none';
        successAlert.style.display = 'none';

        try {
            let imagePath = '';
            const imageInput = document.getElementById('image');
            
            // 1. Upload image if selected
            if (imageInput.files.length > 0) {
                const formData = new FormData();
                formData.append('image', imageInput.files[0]);
                
                const uploadRes = await fetch('/api/product/upload', {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + token
                    },
                    body: formData
                });
                
                const uploadData = await uploadRes.json();
                if (!uploadRes.ok) {
                    throw new Error(uploadData.error || "Lỗi tải ảnh lên.");
                }
                imagePath = uploadData.filepath;
            }

            // 2. Create product
            const productData = {
                name: document.getElementById('name').value,
                price: document.getElementById('price').value,
                description: document.getElementById('description').value,
                category_id: document.getElementById('category_id').value,
                image: imagePath
            };

            const createRes = await fetch('/api/product', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': 'Bearer ' + token
                },
                body: JSON.stringify(productData)
            });

            const createData = await createRes.json();
            
            if (createRes.ok) {
                successAlert.textContent = createData.message || "Thêm sản phẩm thành công!";
                successAlert.style.display = 'block';
                setTimeout(() => {
                    window.location.href = '/Product/list';
                }, 1500);
            } else {
                throw new Error(createData.error || "Lỗi khi thêm sản phẩm.");
            }

        } catch (error) {
            errorAlert.textContent = error.message;
            errorAlert.style.display = 'block';
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-plus-circle"></i> Thêm sản phẩm';
        }
    });
});
</script>

<?php include 'app/views/shares/footer.php'; ?>