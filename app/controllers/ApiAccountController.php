<?php
require_once 'app/config/database.php';
require_once 'app/models/AccountModel.php';
require_once 'app/helpers/JwtHelper.php';

class ApiAccountController {
    private $accountModel;
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
        $this->accountModel = new AccountModel($this->db);
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method Not Allowed']);
            return;
        }

        $username = trim($_POST['username'] ?? '');
        $fullName = trim($_POST['fullname'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirmpassword'] ?? '';
        $role = 'user'; 

        if (empty($username) || empty($fullName) || empty($email) || empty($password)) {
            http_response_code(400);
            echo json_encode(['error' => 'Vui lòng điền đầy đủ thông tin bắt buộc.']);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(['error' => 'Email không hợp lệ.']);
            return;
        }

        if ($password !== $confirmPassword) {
            http_response_code(400);
            echo json_encode(['error' => 'Mật khẩu và xác nhận mật khẩu không khớp.']);
            return;
        }

        if ($this->accountModel->getAccountByUsername($username)) {
            http_response_code(400);
            echo json_encode(['error' => 'Tài khoản (username) đã tồn tại.']);
            return;
        }

        if ($this->accountModel->getAccountByEmail($email)) {
            http_response_code(400);
            echo json_encode(['error' => 'Email đã được sử dụng.']);
            return;
        }

        $vtoken = bin2hex(random_bytes(16));
        $result = $this->accountModel->save($username, $fullName, $password, $email, $role, $vtoken);

        if ($result) {
            $token = JwtHelper::generateToken($username, $role);
            http_response_code(201);
            echo json_encode([
                'message' => 'Đăng ký thành công.',
                'token' => $token,
                'user' => [
                    'username' => $username,
                    'fullname' => $fullName,
                    'email' => $email,
                    'role' => $role
                ]
            ]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Không thể đăng ký tài khoản lúc này.']);
        }
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method Not Allowed']);
            return;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            http_response_code(400);
            echo json_encode(['error' => 'Email và mật khẩu không được trống.']);
            return;
        }

        $account = $this->accountModel->getAccountByEmail($email);

        if ($account && password_verify($password, $account->password)) {
            if ($account->status === 'locked') {
                http_response_code(403);
                echo json_encode(['error' => 'Tài khoản đã bị khóa. Vui lòng liên hệ Admin.']);
                return;
            }

            $token = JwtHelper::generateToken($account->username, $account->role);
            echo json_encode([
                'message' => 'Đăng nhập thành công.',
                'token' => $token,
                'user' => [
                    'username' => $account->username,
                    'fullname' => $account->fullname,
                    'email' => $account->email,
                    'role' => $account->role
                ]
            ]);
        } else {
            http_response_code(401);
            echo json_encode(['error' => 'Email hoặc mật khẩu không chính xác.']);
        }
    }

    public function me() {
        $user = JwtHelper::requireAuth();
        $account = $this->accountModel->getAccountByUsername($user['username']);

        if (!$account) {
            http_response_code(404);
            echo json_encode(['error' => 'Không tìm thấy người dùng.']);
            return;
        }

        echo json_encode([
            'username' => $account->username,
            'fullname' => $account->fullname,
            'email' => $account->email,
            'role' => $account->role,
            'status' => $account->status,
            'avatar' => $account->avatar
        ]);
    }

    public function profile() {
        $user = JwtHelper::requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'PUT' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method Not Allowed']);
            return;
        }

        $fullName = trim($_POST['fullname'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if (empty($fullName) || empty($email)) {
            http_response_code(400);
            echo json_encode(['error' => 'Họ tên và email không được rỗng.']);
            return;
        }

        $existing = $this->accountModel->getAccountByEmail($email);
        if ($existing && $existing->username !== $user['username']) {
            http_response_code(400);
            echo json_encode(['error' => 'Email này đã được sử dụng bởi tài khoản khác.']);
            return;
        }

        $result = $this->accountModel->updateProfile($user['username'], $fullName, $email);

        if ($result) {
            echo json_encode([
                'message' => 'Cập nhật hồ sơ thành công.',
                'user' => [
                    'username' => $user['username'],
                    'fullname' => $fullName,
                    'email' => $email,
                    'role' => $user['role']
                ]
            ]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Lỗi khi cập nhật thông tin cá nhân.']);
        }
    }

    public function password() {
        $user = JwtHelper::requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'PUT' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method Not Allowed']);
            return;
        }

        $oldPassword = $_POST['old_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (empty($oldPassword) || empty($newPassword)) {
            http_response_code(400);
            echo json_encode(['error' => 'Vui lòng cung cấp mật khẩu cũ và mật khẩu mới.']);
            return;
        }

        if ($newPassword !== $confirmPassword) {
            http_response_code(400);
            echo json_encode(['error' => 'Mật khẩu mới xác nhận không trùng khớp.']);
            return;
        }

        $account = $this->accountModel->getAccountByUsername($user['username']);
        if ($account && password_verify($oldPassword, $account->password)) {
            $result = $this->accountModel->updatePassword($user['username'], $newPassword);
            if ($result) {
                echo json_encode(['message' => 'Thay đổi mật khẩu thành công.']);
            } else {
                http_response_code(500);
                echo json_encode(['error' => 'Không thể đổi mật khẩu lúc này.']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Mật khẩu hiện tại không chính xác.']);
        }
    }

    public function forgotPassword() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method Not Allowed']);
            return;
        }

        $email = trim($_POST['email'] ?? '');
        if (empty($email)) {
            http_response_code(400);
            echo json_encode(['error' => 'Vui lòng cung cấp email.']);
            return;
        }

        $account = $this->accountModel->getAccountByEmail($email);
        if ($account) {
            $token = bin2hex(random_bytes(32));
            $this->accountModel->updateResetToken($email, $token);
            echo json_encode([
                'message' => 'Simulated: Reset link has been generated.',
                'reset_token' => $token,
                'reset_link' => "http://" . ($_SERVER['HTTP_HOST'] ?? 'localhost:8080') . "/account/resetPassword?token=" . $token
            ]);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Không tìm thấy tài khoản với email này.']);
        }
    }

    public function avatar() {
        $user = JwtHelper::requireAuth();

        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
            try {
                $target_dir = "uploads/";
                if (!is_dir($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }
                $ext         = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
                $target_file = $target_dir . time() . '_' . uniqid() . '.' . $ext;

                $check = getimagesize($_FILES['avatar']['tmp_name']);
                if ($check === false) {
                    throw new Exception("File không phải là hình ảnh.");
                }
                if ($_FILES['avatar']['size'] > 5 * 1024 * 1024) {
                    throw new Exception("Hình ảnh có kích thước quá lớn (Tối đa 5MB).");
                }
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                    throw new Exception("Chỉ cho phép JPG, JPEG, PNG, GIF, WEBP.");
                }
                if (!move_uploaded_file($_FILES['avatar']['tmp_name'], $target_file)) {
                    throw new Exception("Có lỗi xảy ra khi tải lên hình ảnh.");
                }

                $this->accountModel->updateAvatar($user['username'], $target_file);
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Cập nhật ảnh đại diện thành công.',
                    'avatar' => $target_file
                ]);
            } catch (Exception $e) {
                http_response_code(400);
                echo json_encode(['error' => $e->getMessage()]);
            }
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Vui lòng cung cấp tệp hình ảnh hợp lệ.']);
        }
    }

    public function resetPassword() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method Not Allowed']);
            return;
        }

        $token = $_POST['token'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirmpassword'] ?? '';

        if (empty($token) || empty($password)) {
            http_response_code(400);
            echo json_encode(['error' => 'Thiếu thông tin yêu cầu.']);
            return;
        }

        if ($password !== $confirmPassword) {
            http_response_code(400);
            echo json_encode(['error' => 'Mật khẩu và xác nhận mật khẩu không khớp.']);
            return;
        }

        $account = $this->accountModel->getAccountByResetToken($token);
        if ($account) {
            $this->accountModel->updatePassword($account->username, $password);
            $this->accountModel->clearResetToken($account->username);
            echo json_encode(['message' => 'Đặt lại mật khẩu thành công.']);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Mã khôi phục mật khẩu không hợp lệ hoặc đã hết hạn.']);
        }
    }
}
?>
