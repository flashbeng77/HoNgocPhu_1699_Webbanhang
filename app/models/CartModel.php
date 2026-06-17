<?php
class CartModel {
    private $conn;
    private $table_name = "cart";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getCart($username) {
        $query = "SELECT c.product_id, c.quantity, p.name, p.price, p.image, p.description 
                  FROM " . $this->table_name . " c 
                  JOIN product p ON c.product_id = p.id 
                  WHERE c.username = :username";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function addToCart($username, $product_id, $quantity) {
        $query = "SELECT id, quantity FROM " . $this->table_name . " WHERE username = :username AND product_id = :product_id LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':product_id', $product_id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $newQuantity = $row['quantity'] + $quantity;
            $updateQuery = "UPDATE " . $this->table_name . " SET quantity = :quantity WHERE id = :id";
            $updateStmt = $this->conn->prepare($updateQuery);
            $updateStmt->bindParam(':quantity', $newQuantity);
            $updateStmt->bindParam(':id', $row['id']);
            return $updateStmt->execute();
        } else {
            $insertQuery = "INSERT INTO " . $this->table_name . " (username, product_id, quantity) VALUES (:username, :product_id, :quantity)";
            $insertStmt = $this->conn->prepare($insertQuery);
            $insertStmt->bindParam(':username', $username);
            $insertStmt->bindParam(':product_id', $product_id);
            $insertStmt->bindParam(':quantity', $quantity);
            return $insertStmt->execute();
        }
    }

    public function updateQuantity($username, $product_id, $quantity) {
        $query = "UPDATE " . $this->table_name . " SET quantity = :quantity WHERE username = :username AND product_id = :product_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':quantity', $quantity);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':product_id', $product_id);
        return $stmt->execute();
    }

    public function removeItem($username, $product_id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE username = :username AND product_id = :product_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':product_id', $product_id);
        return $stmt->execute();
    }

    public function clearCart($username) {
        $query = "DELETE FROM " . $this->table_name . " WHERE username = :username";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        return $stmt->execute();
    }
}
?>
