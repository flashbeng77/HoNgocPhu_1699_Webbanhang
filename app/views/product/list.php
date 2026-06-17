<?php include 'app/views/shares/header.php'; ?>

<!-- Filter and Search controls -->
<div class="card-custom" style="padding: 1.5rem; margin-bottom: 2rem; background: var(--card-bg); border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
  <form id="filter-form" style="display: flex; flex-wrap: wrap; gap: 1rem; align-items: flex-end;">
    <div class="form-group" style="margin-bottom: 0; flex: 2 1 300px;">
      <label for="search-input" style="font-weight: 600; color: var(--gold);"><i class="fas fa-search"></i> Tìm kiếm sản phẩm</label>
      <div style="position: relative;">
        <input type="text" id="search-input" class="form-control" placeholder="Nhập tên sản phẩm để tìm kiếm..." style="padding: 0.75rem 1rem; border-radius: 8px; height: auto;">
      </div>
    </div>
    
    <div class="form-group" style="margin-bottom: 0; flex: 1 1 200px;">
      <label for="category-select" style="font-weight: 600;"><i class="fas fa-tag"></i> Danh mục</label>
      <select id="category-select" class="form-control" style="padding: 0.75rem 1rem; border-radius: 8px; height: auto;">
        <option value="">Tất cả danh mục</option>
      </select>
    </div>

    <div class="form-group" style="margin-bottom: 0; flex: 1 1 200px;">
      <label for="sort-select" style="font-weight: 600;"><i class="fas fa-sort-amount-down"></i> Sắp xếp</label>
      <select id="sort-select" class="form-control" style="padding: 0.75rem 1rem; border-radius: 8px; height: auto;">
        <option value="">Mới nhất</option>
        <option value="price_asc">Giá: Thấp đến Cao</option>
        <option value="price_desc">Giá: Cao đến Thấp</option>
      </select>
    </div>

    <div class="form-group" style="margin-bottom: 0; flex: 1 1 250px;">
      <label style="font-weight: 600;"><i class="fas fa-coins"></i> Khoảng giá (VNĐ)</label>
      <div style="display: flex; gap: 8px; align-items: center;">
        <input type="number" id="min-price" class="form-control" placeholder="Từ" style="padding: 0.75rem 1rem; border-radius: 8px; width: 100%; height: auto;">
        <span style="color: #888; font-weight: bold;">-</span>
        <input type="number" id="max-price" class="form-control" placeholder="Đến" style="padding: 0.75rem 1rem; border-radius: 8px; width: 100%; height: auto;">
      </div>
    </div>

    <div style="display: flex; gap: 8px; flex: 1 1 150px;">
      <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center; padding: 0.75rem 1rem; border-radius: 8px; font-weight: bold; height: auto;">
        <i class="fas fa-filter"></i> Lọc
      </button>
      <button type="button" id="reset-filters" class="btn btn-secondary" style="padding: 0.75rem 1rem; border-radius: 8px; height: 100%;" title="Xóa bộ lọc">
        <i class="fas fa-undo"></i>
      </button>
    </div>
  </form>
</div>

<div class="page-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
  <div>
    <h1><i class="fas fa-boxes" style="color:var(--gold);margin-right:10px;font-size:1.6rem;"></i>Danh sách sản phẩm</h1>
    <p id="products-count-label" style="color:#94a3b8;font-size:0.875rem;margin-top:6px;">
      Đang tải sản phẩm...
    </p>
  </div>
  <div id="add-product-btn-container" style="display: none;">
    <a href="/Product/add" class="btn btn-primary">
      <i class="fas fa-plus"></i> Thêm sản phẩm mới
    </a>
  </div>
</div>

<div id="products-container">
  <!-- Dynamic content will be rendered here -->
</div>

<!-- Pagination controls -->
<div id="pagination-container" style="display: flex; justify-content: center; gap: 8px; margin-top: 2.5rem; align-items: center;">
  <!-- Pagination buttons will go here -->
</div>

<script>
let currentPage = 1;
const limit = 6;
let isAdminUser = false;

document.addEventListener("DOMContentLoaded", async function() {
    const filterForm = document.getElementById("filter-form");
    const resetFiltersBtn = document.getElementById("reset-filters");
    const categorySelect = document.getElementById("category-select");
    const addProductBtnContainer = document.getElementById("add-product-btn-container");

    // Check user role
    const token = localStorage.getItem('token');
    if (token) {
        const decoded = parseJwt(token);
        if (decoded && decoded.role === 'admin') {
            isAdminUser = true;
            addProductBtnContainer.style.display = "block";
        }
    }

    // Load Categories
    try {
        const res = await fetch('/api/category');
        if (res.ok) {
            const categories = await res.json();
            categories.forEach(cat => {
                const opt = document.createElement("option");
                opt.value = cat.id;
                opt.textContent = cat.name;
                categorySelect.appendChild(opt);
            });
        }
    } catch(e) {
        console.error("Load categories error:", e);
    }

    // Load initial products
    loadProducts();

    // Event listeners
    filterForm.addEventListener("submit", function(e) {
        e.preventDefault();
        currentPage = 1;
        loadProducts();
    });

    resetFiltersBtn.addEventListener("click", function() {
        filterForm.reset();
        currentPage = 1;
        loadProducts();
    });
});

async function loadProducts() {
    const productsContainer = document.getElementById("products-container");
    const countLabel = document.getElementById("products-count-label");
    const paginationContainer = document.getElementById("pagination-container");

    productsContainer.innerHTML = '<div style="text-align: center; padding: 3rem;"><i class="fas fa-spinner fa-spin" style="font-size: 2rem; color: var(--gold);"></i> Đang tải...</div>';
    paginationContainer.innerHTML = '';

    const search = document.getElementById("search-input").value;
    const category_id = document.getElementById("category-select").value;
    const sort = document.getElementById("sort-select").value;
    const min_price = document.getElementById("min-price").value;
    const max_price = document.getElementById("max-price").value;

    const params = new URLSearchParams();
    if (search) params.append('q', search);
    if (category_id) params.append('category_id', category_id);
    if (sort) params.append('sort', sort);
    if (min_price) params.append('min_price', min_price);
    if (max_price) params.append('max_price', max_price);
    params.append('page', currentPage);
    params.append('limit', limit);

    try {
        const res = await fetch(`/api/product?${params.toString()}`);
        if (!res.ok) throw new Error("Fetch failed");
        
        const data = await res.json();
        countLabel.textContent = `${data.total} sản phẩm trong kho`;

        if (data.products.length === 0) {
            productsContainer.innerHTML = `
                <div class="empty-state" style="padding:5rem 2rem;">
                  <i class="fas fa-box-open" style="font-size:4rem;color:rgba(201,168,76,0.25);display:block;margin-bottom:1.5rem;"></i>
                  <h3 style="font-family:'Playfair Display',serif;font-size:1.5rem;color:#5A5A75;margin-bottom:0.75rem;">Không tìm thấy sản phẩm</h3>
                  <p style="color:#9090A8;margin-bottom:2rem;">Không có sản phẩm nào khớp với bộ lọc hiện tại.</p>
                </div>
            `;
            return;
        }

        // Render products grid
        let html = '<div class="product-grid">';
        data.products.forEach(p => {
            const imageHtml = p.image 
                ? `<img src="/${p.image}" alt="${p.name}" class="product-card-img">`
                : `<div class="product-card-img-placeholder"><i class="fas fa-image"></i></div>`;
            
            const priceFormatted = new Intl.NumberFormat('vi-VN').format(p.price) + ' ₫';

            let actionsHtml = '';
            if (isAdminUser) {
                actionsHtml = `
                    <div class="product-card-actions">
                      <a href="/Product/edit/${p.id}" class="btn btn-warning" style="flex:1;justify-content:center;">
                        <i class="fas fa-pen"></i> Sửa
                      </a>
                      <a href="#" class="btn btn-danger" style="flex:1;justify-content:center;" onclick="deleteProduct(${p.id}, '${p.name.replace(/'/g, "\\'")}'); return false;">
                        <i class="fas fa-trash"></i> Xóa
                      </a>
                    </div>
                `;
            } else {
                actionsHtml = `
                    <div class="product-card-actions">
                      <a href="/Product/show/${p.id}" class="btn btn-primary" style="flex:1;justify-content:center;">
                        <i class="fas fa-eye"></i> Xem chi tiết
                      </a>
                    </div>
                `;
            }

            html += `
              <div class="product-card">
                ${imageHtml}
                <div class="product-card-body">
                  <a href="/Product/show/${p.id}" class="product-card-title">${p.name}</a>
                  <p class="product-card-desc">${p.description || 'Không có mô tả.'}</p>
                  <div class="product-card-meta">
                    <span class="product-price">${priceFormatted}</span>
                    <span class="category-badge">
                      <i class="fas fa-tag" style="font-size:0.65rem;"></i>
                      ${p.category_name || 'Chưa phân loại'}
                    </span>
                  </div>
                </div>
                ${actionsHtml}
              </div>
            `;
        });
        html += '</div>';
        productsContainer.innerHTML = html;

        // Render pagination buttons
        renderPagination(data.total_pages);
    } catch(err) {
        console.error("Load products error:", err);
        productsContainer.innerHTML = '<div class="alert alert-danger">Lỗi kết nối máy chủ hoặc tải danh sách sản phẩm thất bại.</div>';
    }
}

function renderPagination(totalPages) {
    const container = document.getElementById("pagination-container");
    container.innerHTML = '';
    if (totalPages <= 1) return;

    // Previous Page Button
    const prevBtn = document.createElement("button");
    prevBtn.className = `btn btn-secondary ${currentPage === 1 ? 'disabled' : ''}`;
    prevBtn.innerHTML = '<i class="fas fa-chevron-left"></i>';
    prevBtn.disabled = currentPage === 1;
    prevBtn.addEventListener("click", () => {
        currentPage--;
        loadProducts();
    });
    container.appendChild(prevBtn);

    // Page number buttons
    for (let i = 1; i <= totalPages; i++) {
        const pageBtn = document.createElement("button");
        pageBtn.className = `btn ${i === currentPage ? 'btn-primary' : 'btn-secondary'}`;
        pageBtn.textContent = i;
        pageBtn.addEventListener("click", () => {
            currentPage = i;
            loadProducts();
        });
        container.appendChild(pageBtn);
    }

    // Next Page Button
    const nextBtn = document.createElement("button");
    nextBtn.className = `btn btn-secondary ${currentPage === totalPages ? 'disabled' : ''}`;
    nextBtn.innerHTML = '<i class="fas fa-chevron-right"></i>';
    nextBtn.disabled = currentPage === totalPages;
    nextBtn.addEventListener("click", () => {
        currentPage++;
        loadProducts();
    });
    container.appendChild(nextBtn);
}

async function deleteProduct(id, name) {
    if (!confirm(`Bạn chắc chắn muốn xóa sản phẩm "${name}"?`)) return;

    try {
        const res = await fetch(`/api/product/${id}`, {
            method: 'DELETE',
            headers: getAuthHeaders()
        });
        const data = await res.json();
        
        if (res.ok) {
            alert(data.message || 'Xóa sản phẩm thành công.');
            loadProducts();
        } else {
            alert(data.error || 'Lỗi khi xóa sản phẩm.');
        }
    } catch(err) {
        console.error("Delete product error:", err);
        alert('Không thể kết nối đến máy chủ.');
    }
}
</script>

<?php include 'app/views/shares/footer.php'; ?>