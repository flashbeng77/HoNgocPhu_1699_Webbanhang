<?php
require_once 'app/config/database.php';
require_once 'app/models/CartModel.php';
require_once 'app/models/ProductModel.php';
require_once 'app/helpers/JwtHelper.php';

class ApiCartController {
    private $cartModel;
    private $productModel;
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
        $this->cartModel = new CartModel($this->db);
        $this->productModel = new ProductModel($this->db);
    }

    public function index() {
        $user = JwtHelper::requireAuth();
        $items = $this->cartModel->getCart($user['username']);
        
        $totalPrice = 0;
        foreach ($items as $item) {
            $totalPrice += (float)$item->price * (int)$item->quantity;
        }

        echo json_encode([
            'items' => $items,
            'total_price' => $totalPrice
        ]);
    }

    public function create() {
        $user = JwtHelper::requireAuth();

        $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

        if ($product_id <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Mã sản phẩm không hợp lệ.']);
            return;
        }

        if ($quantity <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Số lượng phải lớn hơn 0.']);
            return;
        }

        $product = $this->productModel->getProductById($product_id);
        if (!$product) {
            http_response_code(404);
            echo json_encode(['error' => 'Sản phẩm không tồn tại.']);
            return;
        }

        $result = $this->cartModel->addToCart($user['username'], $product_id, $quantity);

        if ($result) {
            echo json_encode(['message' => 'Đã thêm sản phẩm vào giỏ hàng.']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Lỗi khi thêm sản phẩm vào giỏ hàng.']);
        }
    }

    public function update() {
        $user = JwtHelper::requireAuth();

        $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;

        if ($product_id <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Mã sản phẩm không hợp lệ.']);
            return;
        }

        if ($quantity <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Số lượng phải lớn hơn 0.']);
            return;
        }

        $result = $this->cartModel->updateQuantity($user['username'], $product_id, $quantity);

        if ($result) {
            echo json_encode(['message' => 'Đã cập nhật số lượng giỏ hàng.']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Lỗi khi cập nhật giỏ hàng.']);
        }
    }

    public function delete($product_id = null) {
        $user = JwtHelper::requireAuth();

        if ($product_id !== null && $product_id !== '') {
            $result = $this->cartModel->removeItem($user['username'], (int)$product_id);
            if ($result) {
                echo json_encode(['message' => 'Đã xóa sản phẩm khỏi giỏ hàng.']);
            } else {
                http_response_code(500);
                echo json_encode(['error' => 'Lỗi khi xóa sản phẩm khỏi giỏ hàng.']);
            }
        } else {
            $result = $this->cartModel->clearCart($user['username']);
            if ($result) {
                echo json_encode(['message' => 'Đã xóa toàn bộ giỏ hàng.']);
            } else {
                http_response_code(500);
                echo json_encode(['error' => 'Lỗi khi xóa giỏ hàng.']);
            }
        }
    }

    public function total() {
        $user = JwtHelper::requireAuth();
        $items = $this->cartModel->getCart($user['username']);
        
        $totalPrice = 0;
        foreach ($items as $item) {
            $totalPrice += (float)$item->price * (int)$item->quantity;
        }

        echo json_encode([
            'total_price' => $totalPrice
        ]);
    }
}
?>
