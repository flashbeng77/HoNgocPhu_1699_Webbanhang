<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Quản lý sản phẩm</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
  :root {
    --cream: #F5F0E8;
    --ink: #1A1A2E;
    --ink-light: #2D2D44;
    --gold: #C9A84C;
    --gold-light: #E8C96D;
    --sage: #5C7A6B;
    --rose: #C0626A;
    --border: rgba(201,168,76,0.25);
    --shadow: 0 8px 40px rgba(26,26,46,0.12);
    --shadow-lg: 0 20px 60px rgba(26,26,46,0.18);
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    background: #F8F4EE;
    font-family: 'DM Sans', sans-serif;
    color: var(--ink);
    min-height: 100vh;
  }

  /* Subtle grain texture */
  body::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.03'/%3E%3C/svg%3E");
    pointer-events: none;
    z-index: 0;
  }

  /* ── NAVBAR ── */
  .navbar-custom {
    background: var(--ink);
    padding: 0 2.5rem;
    height: 70px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: sticky;
    top: 0;
    z-index: 1000;
    border-bottom: 1px solid var(--border);
    box-shadow: 0 4px 30px rgba(26,26,46,0.35);
  }

  .navbar-brand-custom {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
  }

  .brand-icon {
    width: 38px;
    height: 38px;
    background: linear-gradient(135deg, var(--gold), var(--gold-light));
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    color: var(--ink);
  }

  .brand-text {
    font-family: 'Playfair Display', serif;
    font-size: 1.25rem;
    color: #fff;
    letter-spacing: 0.01em;
  }

  .brand-text span {
    color: var(--gold);
  }

  .nav-links {
    display: flex;
    align-items: center;
    gap: 8px;
    list-style: none;
  }

  .nav-links a {
    display: flex;
    align-items: center;
    gap: 7px;
    color: rgba(255,255,255,0.7);
    text-decoration: none;
    font-size: 0.875rem;
    font-weight: 500;
    padding: 8px 16px;
    border-radius: 8px;
    transition: all 0.2s ease;
    letter-spacing: 0.02em;
  }

  .nav-links a:hover {
    color: #fff;
    background: rgba(255,255,255,0.08);
  }

  .nav-links a.active, .nav-links a:focus {
    color: var(--gold);
    background: rgba(201,168,76,0.12);
  }

  .nav-links a i { font-size: 0.8rem; }

  /* ── PAGE WRAPPER ── */
  .page-wrapper {
    position: relative;
    z-index: 1;
    max-width: 1200px;
    margin: 0 auto;
    padding: 2.5rem 2rem 4rem;
  }

  /* ── PAGE HEADER ── */
  .page-header {
    margin-bottom: 2rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid rgba(201,168,76,0.2);
  }

  .page-header h1 {
    font-family: 'Playfair Display', serif;
    font-size: 2rem;
    color: var(--ink);
    font-weight: 700;
    letter-spacing: -0.02em;
  }

  .page-header h1::after {
    content: '';
    display: block;
    width: 40px;
    height: 3px;
    background: linear-gradient(90deg, var(--gold), transparent);
    margin-top: 8px;
    border-radius: 2px;
  }

  /* ── CARDS ── */
  .card-custom {
    background: #fff;
    border-radius: 16px;
    border: 1px solid rgba(201,168,76,0.15);
    box-shadow: var(--shadow);
    overflow: hidden;
  }

  /* ── ALERTS ── */
  .alert-danger {
    background: #FFF5F5;
    border: 1px solid #FED7D7;
    border-left: 4px solid var(--rose);
    border-radius: 10px;
    color: #822727;
    padding: 1rem 1.25rem;
    margin-bottom: 1.5rem;
  }

  .alert-danger ul { margin: 0; padding-left: 1.2rem; }
  .alert-danger li { font-size: 0.9rem; }

  /* ── FORM ELEMENTS ── */
  .form-section {
    background: #fff;
    border-radius: 16px;
    border: 1px solid rgba(201,168,76,0.15);
    box-shadow: var(--shadow);
    padding: 2.5rem;
  }

  .form-group { margin-bottom: 1.5rem; }

  .form-group label {
    display: block;
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--ink-light);
    text-transform: uppercase;
    letter-spacing: 0.08em;
    margin-bottom: 0.5rem;
  }

  .form-control {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 1.5px solid #E2DDD5;
    border-radius: 10px;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.95rem;
    color: var(--ink);
    background: #FAFAF8;
    transition: all 0.2s ease;
    outline: none;
  }

  .form-control:focus {
    border-color: var(--gold);
    background: #fff;
    box-shadow: 0 0 0 3px rgba(201,168,76,0.1);
  }

  textarea.form-control { min-height: 110px; resize: vertical; }

  select.form-control {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23C9A84C' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 14px center;
    padding-right: 2.5rem;
  }

  input[type="file"].form-control {
    padding: 0.6rem 1rem;
    cursor: pointer;
  }

  /* ── BUTTONS ── */
  .btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-family: 'DM Sans', sans-serif;
    font-weight: 600;
    font-size: 0.875rem;
    padding: 0.65rem 1.4rem;
    border-radius: 10px;
    border: none;
    cursor: pointer;
    transition: all 0.22s ease;
    text-decoration: none;
    letter-spacing: 0.02em;
  }

  .btn-primary {
    background: linear-gradient(135deg, var(--gold), var(--gold-light));
    color: var(--ink);
    box-shadow: 0 4px 15px rgba(201,168,76,0.35);
  }
  .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(201,168,76,0.45);
    color: var(--ink);
    text-decoration: none;
  }

  .btn-success {
    background: var(--sage);
    color: #fff;
    box-shadow: 0 4px 15px rgba(92,122,107,0.3);
  }
  .btn-success:hover {
    background: #4a6659;
    transform: translateY(-2px);
    color: #fff;
    text-decoration: none;
  }

  .btn-secondary {
    background: #F0EDE8;
    color: var(--ink-light);
    border: 1px solid #DDD9D2;
  }
  .btn-secondary:hover {
    background: #E5E1DA;
    color: var(--ink);
    text-decoration: none;
  }

  .btn-warning {
    background: #FFF3CD;
    color: #856404;
    border: 1px solid #FFC107;
  }
  .btn-warning:hover {
    background: #FFE69C;
    color: #856404;
    text-decoration: none;
  }

  .btn-danger {
    background: #FFF5F5;
    color: var(--rose);
    border: 1px solid #FEB2B2;
  }
  .btn-danger:hover {
    background: var(--rose);
    color: #fff;
    text-decoration: none;
  }

  /* ── UTILITY ── */
  .mt-2 { margin-top: 0.75rem !important; }
  .mt-4 { margin-top: 1.5rem !important; }
  .mb-2 { margin-bottom: 0.75rem !important; }
  .mb-0 { margin-bottom: 0 !important; }
  .ml-2 { margin-left: 0.5rem !important; }
  .px-4 { padding-left: 1.5rem !important; padding-right: 1.5rem !important; }

  /* ── PRODUCT LIST ── */
  .product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
    gap: 1.5rem;
  }

  .product-card {
    background: #fff;
    border-radius: 16px;
    border: 1px solid rgba(201,168,76,0.12);
    box-shadow: 0 4px 20px rgba(26,26,46,0.07);
    overflow: hidden;
    transition: all 0.28s ease;
    display: flex;
    flex-direction: column;
  }

  .product-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 40px rgba(26,26,46,0.14);
    border-color: rgba(201,168,76,0.3);
  }

  .product-card-img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    background: #F0EDE8;
  }

  .product-card-img-placeholder {
    width: 100%;
    height: 200px;
    background: linear-gradient(135deg, #F0EDE8, #E5DFD5);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    color: rgba(201,168,76,0.4);
  }

  .product-card-body {
    padding: 1.5rem;
    flex: 1;
    display: flex;
    flex-direction: column;
  }

  .product-card-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--ink);
    text-decoration: none;
    display: block;
    margin-bottom: 0.5rem;
    transition: color 0.2s;
  }
  .product-card-title:hover { color: var(--gold); text-decoration: none; }

  .product-card-desc {
    font-size: 0.875rem;
    color: #6B6B8A;
    line-height: 1.6;
    margin-bottom: 0.75rem;
    flex: 1;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  .product-card-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-top: 1px solid #F0EDE8;
    margin-top: auto;
  }

  .product-price {
    font-size: 1.05rem;
    font-weight: 700;
    color: var(--gold);
  }

  .category-badge {
    background: rgba(92,122,107,0.1);
    color: var(--sage);
    font-size: 0.75rem;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 20px;
    letter-spacing: 0.03em;
  }

  .product-card-actions {
    padding: 1rem 1.5rem;
    display: flex;
    gap: 8px;
    border-top: 1px solid #F5F2ED;
    background: #FAFAF8;
  }

  .product-card-actions .btn { flex: 1; justify-content: center; }

  /* ── SHOW PAGE ── */
  .show-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2.5rem;
    align-items: start;
  }

  .show-image-wrap {
    border-radius: 16px;
    overflow: hidden;
    box-shadow: var(--shadow);
  }

  .show-image-wrap img {
    width: 100%;
    height: 400px;
    object-fit: cover;
    display: block;
  }

  .show-info { padding: 0.5rem 0; }

  .show-title {
    font-family: 'Playfair Display', serif;
    font-size: 2rem;
    font-weight: 700;
    color: var(--ink);
    margin-bottom: 1rem;
    line-height: 1.25;
  }

  .show-desc {
    color: #5A5A75;
    font-size: 0.95rem;
    line-height: 1.8;
    margin-bottom: 1.5rem;
  }

  .show-price {
    font-size: 1.6rem;
    font-weight: 700;
    color: var(--gold);
    margin-bottom: 1rem;
  }

  .show-cat {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(92,122,107,0.1);
    color: var(--sage);
    font-size: 0.85rem;
    font-weight: 600;
    padding: 6px 14px;
    border-radius: 20px;
    margin-bottom: 2rem;
  }

  .show-actions { display: flex; gap: 12px; flex-wrap: wrap; }

  /* ── IMAGE PREVIEW ── */
  .img-preview-wrap {
    margin-top: 0.75rem;
    padding: 0.75rem;
    background: #F8F4EE;
    border-radius: 10px;
    border: 1px dashed rgba(201,168,76,0.3);
    display: inline-block;
  }

  .img-preview-wrap img {
    border-radius: 8px;
    display: block;
    max-width: 120px;
    max-height: 120px;
    object-fit: cover;
  }

  /* ── EMPTY STATE ── */
  .empty-state {
    text-align: center;
    padding: 4rem 2rem;
    color: #9090A8;
  }
  .empty-state i { font-size: 3.5rem; color: rgba(201,168,76,0.3); margin-bottom: 1rem; }
  .empty-state h3 { font-family: 'Playfair Display', serif; font-size: 1.4rem; color: #5A5A75; margin-bottom: 0.5rem; }

  @media (max-width: 768px) {
    .page-wrapper { padding: 1.5rem 1rem 3rem; }
    .navbar-custom { padding: 0 1.25rem; }
    .show-layout { grid-template-columns: 1fr; }
    .product-grid { grid-template-columns: 1fr; }
    .form-section { padding: 1.5rem; }
  }
</style>
</head>
<body>

<nav class="navbar-custom">
  <a class="navbar-brand-custom" href="/Product/">
    <div class="brand-icon"><i class="fas fa-box-open"></i></div>
    <span class="brand-text">Sản <span>Phẩm</span></span>
  </a>
  <ul class="nav-links" id="nav-links-container">
    <li><a href="/Product/"><i class="fas fa-list"></i> Danh sách</a></li>
    <!-- Dynamic links will be loaded here by JS -->
  </ul>
</nav>

<script>
// Global UI and API Helpers
const API_BASE = '/api';

function getAuthHeaders() {
    const token = localStorage.getItem('token');
    return token ? { 'Authorization': 'Bearer ' + token } : {};
}

function parseJwt(token) {
    try {
        const base64Url = token.split('.')[1];
        const base64 = base64Url.replace(/-/g, '+').replace(/_/g, '/');
        const jsonPayload = decodeURIComponent(window.atob(base64).split('').map(function(c) {
            return '%' + ('00' + c.charCodeAt(0).toString(16)).slice(-2);
        }).join(''));
        return JSON.parse(jsonPayload);
    } catch (e) {
        return null;
    }
}

function checkLoginRequired() {
    const token = localStorage.getItem('token');
    if (!token) {
        alert('Vui lòng đăng nhập để tiếp tục.');
        window.location.href = '/account/login';
        return false;
    }
    const decoded = parseJwt(token);
    if (!decoded || decoded.exp < Date.now() / 1000) {
        localStorage.removeItem('token');
        alert('Phiên làm việc đã hết hạn. Vui lòng đăng nhập lại.');
        window.location.href = '/account/login';
        return false;
    }
    return true;
}

function checkAdminRequired() {
    const token = localStorage.getItem('token');
    if (!token) {
        alert('Bạn cần đăng nhập với quyền Admin.');
        window.location.href = '/account/login';
        return false;
    }
    const decoded = parseJwt(token);
    if (!decoded || decoded.role !== 'admin') {
        alert('Bạn không có quyền truy cập trang này.');
        window.location.href = '/Product';
        return false;
    }
    return true;
}

function userLogout() {
    localStorage.removeItem('token');
    window.location.href = '/Product';
}

// Render Header Links Dynamically
document.addEventListener("DOMContentLoaded", async function() {
    const container = document.getElementById("nav-links-container");
    const token = localStorage.getItem('token');
    
    let html = `<li><a href="/Product/"><i class="fas fa-list"></i> Danh sách</a></li>`;
    
    if (token) {
        // Fetch current user details
        try {
            const resUser = await fetch(`${API_BASE}/account/me`, {
                headers: getAuthHeaders()
            });
            
            if (resUser.ok) {
                const user = await resUser.json();
                
                // If admin, show admin links
                if (user.role === 'admin') {
                    html += `
                        <li><a href="/Product/add"><i class="fas fa-plus"></i> Thêm mới</a></li>
                        <li><a href="/Category/list"><i class="fas fa-folder"></i> Q.lý Danh mục</a></li>
                        <li><a href="/user"><i class="fas fa-users-cog"></i> Q.lý Users</a></li>
                    `;
                }
                
                // Get cart item count from API
                let cartCount = 0;
                try {
                    const resCart = await fetch(`${API_BASE}/cart`, {
                        headers: getAuthHeaders()
                    });
                    if (resCart.ok) {
                        const cartData = await resCart.json();
                        if (cartData.items && Array.isArray(cartData.items)) {
                            cartCount = cartData.items.reduce((acc, item) => acc + parseInt(item.quantity), 0);
                        }
                    }
                } catch(e) {
                    console.error("Cart count error:", e);
                }
                
                let cartBadge = '';
                if (cartCount > 0) {
                    cartBadge = `<span class="badge badge-warning" style="font-size: 0.7rem; padding: 2px 6px; border-radius: 10px; margin-left: 2px; background-color: var(--gold); color: var(--ink);">${cartCount}</span>`;
                }
                
                html += `
                    <li>
                        <a href="/Product/cart">
                            <i class="fas fa-shopping-cart"></i> Giỏ hàng ${cartBadge}
                        </a>
                    </li>
                    <li><a href="/profile"><i class="fas fa-user"></i> ${user.fullname || user.username}</a></li>
                    <li><a href="#" onclick="userLogout(); return false;"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a></li>
                `;
            } else {
                // Token invalid or expired
                localStorage.removeItem('token');
                html += `
                    <li><a href="/account/login"><i class="fas fa-sign-in-alt"></i> Đăng nhập</a></li>
                    <li><a href="/account/register"><i class="fas fa-user-plus"></i> Đăng ký</a></li>
                `;
            }
        } catch (e) {
            console.error("User me fetch error:", e);
            html += `
                <li><a href="/account/login"><i class="fas fa-sign-in-alt"></i> Đăng nhập</a></li>
                <li><a href="/account/register"><i class="fas fa-user-plus"></i> Đăng ký</a></li>
            `;
        }
    } else {
        html += `
            <li><a href="/account/login"><i class="fas fa-sign-in-alt"></i> Đăng nhập</a></li>
            <li><a href="/account/register"><i class="fas fa-user-plus"></i> Đăng ký</a></li>
        `;
    }
    
    container.innerHTML = html;
});
</script>

<div class="page-wrapper">