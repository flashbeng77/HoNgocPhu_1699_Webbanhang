<?php
require_once('app/config/database.php');
require_once('app/models/ProductModel.php');
require_once('app/models/CategoryModel.php');
require_once('app/helpers/SessionHelper.php');

class ProductController {
    private $productModel;
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
    }

    // ── Trang chủ / danh sách ──────────────────────────────────
    public function index() {
        $products = $this->productModel->getProducts();
        include 'app/views/product/list.php';
    }

    public function list() {
        $products = $this->productModel->getProducts();
        include 'app/views/product/list.php';
    }

    // ── Chi tiết sản phẩm ──────────────────────────────────────
    public function show($id) {
        $product = $this->productModel->getProductById($id);
        include 'app/views/product/show.php';
    }

    // ── Thêm sản phẩm (Admin) ──────────────────────────────────
    public function add() {
        include_once 'app/views/product/add.php';
    }

    public function save() {
        SessionHelper::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name        = $_POST['name']        ?? '';
            $description = $_POST['description'] ?? '';
            $price       = $_POST['price']       ?? '';
            $category_id = $_POST['category_id'] ?? null;

            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $image = $this->uploadImage($_FILES['image']);
            } else {
                $image = '';
            }

            $result = $this->productModel->addProduct($name, $description, $price, $category_id, $image);

            if (is_array($result)) {
                $errors     = $result;
                $categories = (new CategoryModel($this->db))->getCategories();
                include 'app/views/product/add.php';
            } else {
                header('Location: /Product');
            }
        }
    }

    // ── Sửa sản phẩm (Admin) ──────────────────────────────────
    public function edit($id) {
        SessionHelper::requireAdmin();
        $product    = $this->productModel->getProductById($id);
        $categories = (new CategoryModel($this->db))->getCategories();
        if ($product) {
            include 'app/views/product/edit.php';
        } else {
            echo "Không thấy sản phẩm.";
        }
    }

    public function update() {
        SessionHelper::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id          = $_POST['id'];
            $name        = $_POST['name'];
            $description = $_POST['description'];
            $price       = $_POST['price'];
            $category_id = $_POST['category_id'];

            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $image = $this->uploadImage($_FILES['image']);
            } else {
                $image = $_POST['existing_image'];
            }

            $edit = $this->productModel->updateProduct($id, $name, $description, $price, $category_id, $image);
            if ($edit) {
                header('Location: /Product');
            } else {
                echo "Đã xảy ra lỗi khi lưu sản phẩm.";
            }
        }
    }

    // ── Xóa sản phẩm (Admin) ──────────────────────────────────
    public function delete($id) {
        SessionHelper::requireAdmin();
        if ($this->productModel->deleteProduct($id)) {
            header('Location: /Product');
        } else {
            echo "Đã xảy ra lỗi khi xóa sản phẩm.";
        }
    }

    // ══════════════════════════════════════════════════════════
    //  GIỎ HÀNG
    // ══════════════════════════════════════════════════════════

    public function cart() {
        SessionHelper::requireLogin();
        include 'app/views/product/Cart.php';
    }

    public function addToCart($id) {
        SessionHelper::requireLogin();
        $product = $this->productModel->getProductById($id);
        if (!$product) {
            header('Location: /Product');
            exit;
        }

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity']++;
        } else {
            $_SESSION['cart'][$id] = [
                'name'        => $product->name,
                'price'       => $product->price,
                'quantity'    => 1,
                'image'       => $product->image,
                'description' => $product->description ?? '',
            ];
        }

        header('Location: /Product/cart');
        exit;
    }

    public function removeFromCart($id) {
        SessionHelper::requireLogin();
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        header('Location: /Product/cart');
        exit;
    }

    public function clearCart() {
        SessionHelper::requireLogin();
        $_SESSION['cart'] = [];
        header('Location: /Product/cart');
        exit;
    }

    // ══════════════════════════════════════════════════════════
    //  THANH TOÁN
    // ══════════════════════════════════════════════════════════

    public function checkout() {
        SessionHelper::requireLogin();

        // Nếu giỏ hàng trống → về trang giỏ
        if (empty($_SESSION['cart'])) {
            header('Location: /Product/cart');
            exit;
        }

        include 'app/views/product/Checkout.php';
    }

    public function processCheckout() {
        SessionHelper::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /Product/checkout');
            exit;
        }

        if (empty($_SESSION['cart'])) {
            header('Location: /Product/cart');
            exit;
        }

        // Lấy dữ liệu form
        $name           = trim($_POST['name']           ?? '');
        $phone          = trim($_POST['phone']          ?? '');
        $email          = trim($_POST['email']          ?? '');
        $address        = trim($_POST['address']        ?? '');
        $paymentMethod  = $_POST['payment_method']      ?? 'cash';
        $couponCode     = strtoupper(trim($_POST['coupon_code']    ?? ''));
        $discountAmount = (float)($_POST['discount_amount'] ?? 0);

        // Tính tổng
        $grandTotal = 0;
        foreach ($_SESSION['cart'] as $item) {
            $grandTotal += (float)$item['price'] * (int)$item['quantity'];
        }
        $finalTotal = max(0, $grandTotal - $discountAmount);

        // Lưu đơn hàng vào database (nếu có bảng orders) hoặc session
        // Ở đây dùng session để hiển thị trang xác nhận
        $orderId = time(); // Dùng timestamp làm ID tạm nếu chưa có bảng orders

        // Nếu có bảng orders trong DB thì lưu vào đây:
        // $orderId = $this->saveOrder(...);

        // Lưu thông tin đơn hàng vào session để hiện trang xác nhận
        $_SESSION['last_order'] = [
            'id'             => $orderId,
            'name'           => $name,
            'phone'          => $phone,
            'email'          => $email,
            'address'        => $address,
            'payment_method' => $paymentMethod,
            'coupon_code'    => $couponCode,
            'discount_amount'=> $discountAmount,
            'grand_total'    => $grandTotal,
            'final_total'    => $finalTotal,
            'items'          => $_SESSION['cart'],
            'created_at'     => date('Y-m-d H:i:s'),
        ];

        // Xóa giỏ hàng sau khi đặt hàng
        $_SESSION['cart'] = [];

        // Chuyển sang trang xác nhận
        header('Location: /Product/orderConfirmation');
        exit;
    }

    public function orderConfirmation() {
        SessionHelper::requireLogin();
        include 'app/views/product/orderConfirmation.php';
    }

    // ══════════════════════════════════════════════════════════
    //  COUPON (AJAX)
    // ══════════════════════════════════════════════════════════

    public function checkCoupon() {
        header('Content-Type: application/json');

        $code  = strtoupper(trim($_GET['code']  ?? ''));
        $total = (float)($_GET['total'] ?? 0);

        // Danh sách mã giảm giá
        $coupons = [
            'GIAM10'  => ['type' => 'percent', 'value' => 10,    'desc' => 'Giảm 10%'],
            'SALE50K' => ['type' => 'fixed',   'value' => 50000, 'desc' => 'Giảm 50,000₫'],
            'WELCOME' => ['type' => 'percent', 'value' => 15,    'desc' => 'Chào mừng! Giảm 15%'],
            'VIP20'   => ['type' => 'percent', 'value' => 20,    'desc' => 'VIP Giảm 20%'],
            'FREESHIP'=> ['type' => 'fixed',   'value' => 30000, 'desc' => 'Giảm 30,000₫'],
        ];

        if (!$code) {
            echo json_encode(['success' => false, 'message' => 'Vui lòng nhập mã giảm giá.']);
            exit;
        }

        if (!isset($coupons[$code])) {
            echo json_encode(['success' => false, 'message' => 'Mã giảm giá không hợp lệ hoặc đã hết hạn.']);
            exit;
        }

        $coupon = $coupons[$code];
        if ($coupon['type'] === 'percent') {
            $discountAmount = $total * $coupon['value'] / 100;
        } else {
            $discountAmount = min($coupon['value'], $total);
        }

        echo json_encode([
            'success'         => true,
            'discount_amount' => round($discountAmount),
            'message'         => $coupon['desc'] . ' — Tiết kiệm ' . number_format($discountAmount, 0, ',', '.') . '₫',
        ]);
        exit;
    }

    // ══════════════════════════════════════════════════════════
    //  PRIVATE HELPERS
    // ══════════════════════════════════════════════════════════

    private function uploadImage($file) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $ext         = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $target_file = $target_dir . time() . '_' . uniqid() . '.' . $ext;

        $check = getimagesize($file['tmp_name']);
        if ($check === false) {
            throw new Exception("File không phải là hình ảnh.");
        }
        if ($file['size'] > 10 * 1024 * 1024) {
            throw new Exception("Hình ảnh có kích thước quá lớn (Tối đa 10MB).");
        }
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            throw new Exception("Chỉ cho phép JPG, JPEG, PNG, GIF, WEBP.");
        }
        if (!move_uploaded_file($file['tmp_name'], $target_file)) {
            throw new Exception("Có lỗi xảy ra khi tải lên hình ảnh.");
        }
        return $target_file;
    }
}
?>