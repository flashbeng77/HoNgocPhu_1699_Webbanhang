<?php
class OrderModel {
    private $conn;
    private $table_name = "orders";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function createOrder($username, $name, $phone, $address, $payment_method, $coupon_code, $discount_amount, $total_price, $items) {
        try {
            $this->conn->beginTransaction();

            $query = "INSERT INTO " . $this->table_name . " 
                      (name, phone, address, username, payment_method, total_price, discount_amount, coupon_code, status, payment_status) 
                      VALUES (:name, :phone, :address, :username, :payment_method, :total_price, :discount_amount, :coupon_code, 'pending', 'unpaid')";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':phone', $phone);
            $stmt->bindParam(':address', $address);
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':payment_method', $payment_method);
            $stmt->bindParam(':total_price', $total_price);
            $stmt->bindParam(':discount_amount', $discount_amount);
            $stmt->bindParam(':coupon_code', $coupon_code);
            $stmt->execute();

            $orderId = $this->conn->lastInsertId();

            // Insert details
            $detailsQuery = "INSERT INTO order_details (order_id, product_id, quantity, price) 
                             VALUES (:order_id, :product_id, :quantity, :price)";
            $detailsStmt = $this->conn->prepare($detailsQuery);

            foreach ($items as $item) {
                $detailsStmt->bindParam(':order_id', $orderId);
                $detailsStmt->bindParam(':product_id', $item->product_id);
                $detailsStmt->bindParam(':quantity', $item->quantity);
                $detailsStmt->bindParam(':price', $item->price);
                $detailsStmt->execute();
            }

            // Clear database-backed cart for the user
            $clearQuery = "DELETE FROM cart WHERE username = :username";
            $clearStmt = $this->conn->prepare($clearQuery);
            $clearStmt->bindParam(':username', $username);
            $clearStmt->execute();

            $this->conn->commit();
            return $orderId;
        } catch (Exception $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }

    public function getOrdersByUsername($username) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE username = :username ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getAllOrders() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getOrderById($orderId) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $orderId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function getOrderDetails($orderId) {
        $query = "SELECT d.id, d.order_id, d.product_id, d.quantity, d.price, p.name, p.image 
                  FROM order_details d 
                  JOIN product p ON d.product_id = p.id 
                  WHERE d.order_id = :order_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':order_id', $orderId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function updateOrderStatus($orderId, $status) {
        $query = "UPDATE " . $this->table_name . " SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $orderId);
        return $stmt->execute();
    }

    public function updatePaymentStatus($orderId, $paymentStatus) {
        $query = "UPDATE " . $this->table_name . " SET payment_status = :payment_status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':payment_status', $paymentStatus);
        $stmt->bindParam(':id', $orderId);
        return $stmt->execute();
    }

    public function cancelOrder($orderId) {
        $query = "UPDATE " . $this->table_name . " SET status = 'cancelled' WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $orderId);
        return $stmt->execute();
    }
}
?>
