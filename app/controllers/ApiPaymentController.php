<?php
require_once 'app/config/database.php';
require_once 'app/models/OrderModel.php';
require_once 'app/helpers/JwtHelper.php';

class ApiPaymentController {
    private $orderModel;
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
        $this->orderModel = new OrderModel($this->db);
    }

    public function create() {
        $user = JwtHelper::requireAuth();

        $orderId = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;
        $paymentMethod = $_POST['payment_method'] ?? 'cod';

        if ($orderId <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Mã đơn hàng không hợp lệ.']);
            return;
        }

        $order = $this->orderModel->getOrderById($orderId);
        if (!$order) {
            http_response_code(404);
            echo json_encode(['error' => 'Không tìm thấy đơn hàng.']);
            return;
        }

        if ($user['role'] !== 'admin' && $order->username !== $user['username']) {
            http_response_code(403);
            echo json_encode(['error' => 'Bạn không có quyền thực hiện thanh toán cho đơn hàng này.']);
            return;
        }

        if ($order->payment_status === 'paid') {
            http_response_code(400);
            echo json_encode(['error' => 'Đơn hàng này đã được thanh toán rồi. Không thể thanh toán lại.']);
            return;
        }

        if ($paymentMethod === 'banking') {
            $this->orderModel->updatePaymentStatus($orderId, 'paid');
            $this->orderModel->updateOrderStatus($orderId, 'processing');
            echo json_encode([
                'success' => true,
                'message' => 'Thanh toán chuyển khoản ngân hàng thành công (Mô phỏng).',
                'payment_status' => 'paid',
                'order_status' => 'processing'
            ]);
        } else {
            $this->orderModel->updatePaymentStatus($orderId, 'unpaid');
            echo json_encode([
                'success' => true,
                'message' => 'Thanh toán COD đã được ghi nhận. Quý khách vui lòng chuẩn bị tiền khi nhận hàng.',
                'payment_status' => 'unpaid',
                'order_status' => 'pending'
            ]);
        }
    }

    public function show($orderId = null) {
        $user = JwtHelper::requireAuth();

        if (!$orderId) {
            $orderId = $_GET['id'] ?? $_GET['order_id'] ?? $_POST['id'] ?? $_POST['order_id'] ?? null;
        }

        if (!$orderId) {
            http_response_code(400);
            echo json_encode(['error' => 'Thiếu ID đơn hàng cần xem thông tin thanh toán.']);
            return;
        }

        $order = $this->orderModel->getOrderById($orderId);
        if (!$order) {
            http_response_code(404);
            echo json_encode(['error' => 'Không tìm thấy đơn hàng.']);
            return;
        }

        if ($user['role'] !== 'admin' && $order->username !== $user['username']) {
            http_response_code(403);
            echo json_encode(['error' => 'Bạn không có quyền xem thông tin thanh toán của đơn hàng này.']);
            return;
        }

        echo json_encode([
            'order_id' => $order->id,
            'payment_method' => $order->payment_method,
            'payment_status' => $order->payment_status,
            'total_price' => $order->total_price
        ]);
    }
}
?>
