<?php
require_once 'app/config/database.php';
require_once 'app/models/OrderModel.php';
require_once 'app/models/CartModel.php';
require_once 'app/helpers/JwtHelper.php';

class ApiOrderController {
    private $orderModel;
    private $cartModel;
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
        $this->orderModel = new OrderModel($this->db);
        $this->cartModel = new CartModel($this->db);
    }

    public function create() {
        $user = JwtHelper::requireAuth();

        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $payment_method = $_POST['payment_method'] ?? 'cod';
        $coupon_code = strtoupper(trim($_POST['coupon_code'] ?? ''));

        if (empty($name) || empty($phone) || empty($address)) {
            http_response_code(400);
            echo json_encode(['error' => 'Vui lòng cung cấp đầy đủ tên, số điện thoại và địa chỉ nhận hàng.']);
            return;
        }

        $items = $this->cartModel->getCart($user['username']);
        if (empty($items)) {
            http_response_code(400);
            echo json_encode(['error' => 'Giỏ hàng của bạn đang trống. Không thể đặt hàng.']);
            return;
        }

        $grandTotal = 0;
        foreach ($items as $item) {
            $grandTotal += (float)$item->price * (int)$item->quantity;
        }

        $discountAmount = 0;
        if ($coupon_code) {
            $coupons = [
                'GIAM10'  => ['type' => 'percent', 'value' => 10],
                'SALE50K' => ['type' => 'fixed',   'value' => 50000],
                'WELCOME' => ['type' => 'percent', 'value' => 15],
                'VIP20'   => ['type' => 'percent', 'value' => 20],
                'FREESHIP'=> ['type' => 'fixed',   'value' => 30000],
            ];

            if (isset($coupons[$coupon_code])) {
                $c = $coupons[$coupon_code];
                if ($c['type'] === 'percent') {
                    $discountAmount = $grandTotal * $c['value'] / 100;
                } else {
                    $discountAmount = min($c['value'], $grandTotal);
                }
            }
        }

        $finalTotal = max(0, $grandTotal - $discountAmount);

        try {
            $orderId = $this->orderModel->createOrder(
                $user['username'],
                $name,
                $phone,
                $address,
                $payment_method,
                $coupon_code,
                $discountAmount,
                $finalTotal,
                $items
            );

            http_response_code(201);
            echo json_encode([
                'message' => 'Đặt hàng thành công.',
                'order_id' => $orderId
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Lỗi hệ thống khi tạo đơn hàng: ' . $e->getMessage()]);
        }
    }

    public function index() {
        $user = JwtHelper::requireAuth();

        if ($user['role'] === 'admin') {
            $orders = $this->orderModel->getAllOrders();
        } else {
            $orders = $this->orderModel->getOrdersByUsername($user['username']);
        }

        echo json_encode($orders);
    }

    public function show($id = null) {
        $user = JwtHelper::requireAuth();

        if (!$id) {
            $id = $_GET['id'] ?? $_POST['id'] ?? null;
        }

        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Thiếu ID đơn hàng cần xem.']);
            return;
        }

        $order = $this->orderModel->getOrderById($id);
        if (!$order) {
            http_response_code(404);
            echo json_encode(['error' => 'Đơn hàng không tồn tại.']);
            return;
        }

        if ($user['role'] !== 'admin' && $order->username !== $user['username']) {
            http_response_code(403);
            echo json_encode(['error' => 'Bạn không có quyền xem đơn hàng này.']);
            return;
        }

        $items = $this->orderModel->getOrderDetails($id);
        
        echo json_encode([
            'order' => $order,
            'items' => $items
        ]);
    }

    public function cancel($id = null) {
        $user = JwtHelper::requireAuth();

        if (!$id) {
            $id = $_POST['id'] ?? $_GET['id'] ?? null;
        }

        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Thiếu ID đơn hàng cần hủy.']);
            return;
        }

        $order = $this->orderModel->getOrderById($id);
        if (!$order) {
            http_response_code(404);
            echo json_encode(['error' => 'Đơn hàng không tồn tại.']);
            return;
        }

        if ($user['role'] !== 'admin') {
            if ($order->username !== $user['username']) {
                http_response_code(403);
                echo json_encode(['error' => 'Bạn không có quyền hủy đơn hàng này.']);
                return;
            }
            if ($order->status !== 'pending') {
                http_response_code(400);
                echo json_encode(['error' => 'Chỉ có thể hủy đơn hàng ở trạng thái chờ xử lý (pending).']);
                return;
            }
        }

        $result = $this->orderModel->cancelOrder($id);
        if ($result) {
            echo json_encode(['message' => 'Đã hủy đơn hàng thành công.']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Lỗi khi hủy đơn hàng.']);
        }
    }

    public function status($id = null) {
        JwtHelper::requireAdmin();

        if (!$id) {
            $id = $_POST['id'] ?? $_GET['id'] ?? null;
        }

        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Thiếu ID đơn hàng cần cập nhật trạng thái.']);
            return;
        }

        $order = $this->orderModel->getOrderById($id);
        if (!$order) {
            http_response_code(404);
            echo json_encode(['error' => 'Đơn hàng không tồn tại.']);
            return;
        }

        $status = $_POST['status'] ?? '';
        if (empty($status)) {
            http_response_code(400);
            echo json_encode(['error' => 'Trạng thái đơn hàng không hợp lệ.']);
            return;
        }

        $result = $this->orderModel->updateOrderStatus($id, $status);
        if ($result) {
            echo json_encode(['message' => 'Cập nhật trạng thái đơn hàng thành công.']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Lỗi khi cập nhật trạng thái đơn hàng.']);
        }
    }
}
?>
