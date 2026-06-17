<?php
class AccountModel {
    private $conn;
    private $table_name = "account";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAccountByUsername($username) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE username = :username LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function getAccountByEmail($email) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE email = :email LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function save($username, $fullName, $password, $email = null, $role = 'user', $verificationToken = null) {
        if ($this->getAccountByUsername($username) || ($email && $this->getAccountByEmail($email))) {
            return false;
        }
        $query = "INSERT INTO " . $this->table_name . " SET username=:username, fullname=:fullname, password=:password, email=:email, role=:role, verification_token=:vtoken";
        $stmt = $this->conn->prepare($query);
        $username = htmlspecialchars(strip_tags($username));
        $fullName = htmlspecialchars(strip_tags($fullName));
        $email = $email ? htmlspecialchars(strip_tags($email)) : null;
        $password = password_hash($password, PASSWORD_BCRYPT);
        $role = htmlspecialchars(strip_tags($role));
        
        $stmt->bindParam(":username", $username);
        $stmt->bindParam(":fullname", $fullName);
        $stmt->bindParam(":password", $password);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":role", $role);
        $stmt->bindParam(":vtoken", $verificationToken);
        
        return $stmt->execute();
    }

    public function updateProfile($username, $fullName, $email) {
        $query = "UPDATE " . $this->table_name . " SET fullname = :fullname, email = :email WHERE username = :username";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":fullname", $fullName);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":username", $username);
        return $stmt->execute();
    }

    public function updateAvatar($username, $avatarPath) {
        $query = "UPDATE " . $this->table_name . " SET avatar = :avatar WHERE username = :username";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":avatar", $avatarPath);
        $stmt->bindParam(":username", $username);
        return $stmt->execute();
    }

    public function updatePassword($username, $newPassword) {
        $query = "UPDATE " . $this->table_name . " SET password = :password WHERE username = :username";
        $stmt = $this->conn->prepare($query);
        $hash = password_hash($newPassword, PASSWORD_BCRYPT);
        $stmt->bindParam(":password", $hash);
        $stmt->bindParam(":username", $username);
        return $stmt->execute();
    }

    public function updateRememberToken($username, $token) {
        $query = "UPDATE " . $this->table_name . " SET remember_token = :token WHERE username = :username";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":token", $token);
        $stmt->bindParam(":username", $username);
        return $stmt->execute();
    }

    public function getAccountByRememberToken($token) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE remember_token = :token AND status = 'active' LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":token", $token);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function updateResetToken($email, $token) {
        $query = "UPDATE " . $this->table_name . " SET reset_token = :token, reset_token_expiry = DATE_ADD(NOW(), INTERVAL 5 MINUTE) WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":token", $token);
        $stmt->bindParam(":email", $email);
        return $stmt->execute();
    }

    public function getAccountByResetToken($token) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE reset_token = :token AND reset_token_expiry > NOW() LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":token", $token);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function clearResetToken($username) {
        $query = "UPDATE " . $this->table_name . " SET reset_token = NULL, reset_token_expiry = NULL WHERE username = :username";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        return $stmt->execute();
    }

    public function verifyEmail($token) {
        $query = "UPDATE " . $this->table_name . " SET is_verified = 1, verification_token = NULL WHERE verification_token = :token";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":token", $token);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    public function getAllAccounts() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY username ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function updateStatus($username, $status) {
        $query = "UPDATE " . $this->table_name . " SET status = :status WHERE username = :username";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":username", $username);
        return $stmt->execute();
    }

    public function deleteAccount($username) {
        // Chỉ xóa nếu không phải admin
        $query = "DELETE FROM " . $this->table_name . " WHERE username = :username AND role != 'admin'";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        return $stmt->execute();
    }
}
?>