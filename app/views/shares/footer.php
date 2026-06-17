</div><!-- /.page-wrapper -->

<footer>
  <div class="footer-inner">
    <div class="footer-grid">
      <div class="footer-col">
        <div class="footer-brand">
          <div class="brand-icon"><i class="fas fa-box-open"></i></div>
          <span class="footer-brand-name">Quản lý sản phẩm</span>
        </div>
        <p class="footer-desc">Hệ thống quản lý sản phẩm giúp bạn theo dõi và cập nhật thông tin dễ dàng, hiệu quả.</p>
      </div>
      <div class="footer-col">
        <h6 class="footer-heading">Liên kết nhanh</h6>
        <ul class="footer-links">
          <li><a href="/Product/"><i class="fas fa-list"></i> Danh sách sản phẩm</a></li>
          <li><a href="/Product/add"><i class="fas fa-plus"></i> Thêm sản phẩm</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h6 class="footer-heading">Kết nối</h6>
        <div class="social-links">
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-twitter"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© 2025 Quản lý sản phẩm. All rights reserved.</span>
    </div>
  </div>
</footer>

<style>
  footer {
    background: var(--ink);
    margin-top: 4rem;
    position: relative;
    z-index: 1;
  }

  .footer-inner {
    max-width: 1200px;
    margin: 0 auto;
    padding: 3rem 2rem 0;
  }

  .footer-grid {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr;
    gap: 2.5rem;
    padding-bottom: 2.5rem;
    border-bottom: 1px solid rgba(255,255,255,0.08);
  }

  .footer-brand {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 0.75rem;
  }

  .footer-brand-name {
    font-family: 'Playfair Display', serif;
    color: #fff;
    font-size: 1.05rem;
  }

  .footer-brand .brand-icon {
    width: 32px;
    height: 32px;
    font-size: 14px;
  }

  .footer-desc {
    color: rgba(255,255,255,0.45);
    font-size: 0.875rem;
    line-height: 1.7;
  }

  .footer-heading {
    color: var(--gold);
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    margin-bottom: 1rem;
  }

  .footer-links {
    list-style: none;
    padding: 0;
  }

  .footer-links li { margin-bottom: 0.6rem; }

  .footer-links a {
    color: rgba(255,255,255,0.5);
    text-decoration: none;
    font-size: 0.875rem;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: color 0.2s;
  }

  .footer-links a:hover { color: var(--gold-light); }
  .footer-links a i { font-size: 0.7rem; }

  .social-links {
    display: flex;
    gap: 10px;
  }

  .social-links a {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    border: 1px solid rgba(255,255,255,0.12);
    color: rgba(255,255,255,0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.8rem;
    text-decoration: none;
    transition: all 0.2s;
  }

  .social-links a:hover {
    border-color: var(--gold);
    color: var(--gold);
  }

  .footer-bottom {
    text-align: center;
    padding: 1.25rem 0;
    color: rgba(255,255,255,0.25);
    font-size: 0.8rem;
    letter-spacing: 0.03em;
  }

  @media (max-width: 768px) {
    .footer-grid { grid-template-columns: 1fr; gap: 1.5rem; }
    .footer-inner { padding: 2rem 1.25rem 0; }
  }
</style>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>