<?php
require_once('app/config/database.php');
require_once('app/models/AccountModel.php');
require_once('app/helpers/SessionHelper.php');

class ProfileController {
    private $accountModel;
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
        $this->accountModel = new AccountModel($this->db);
    }

    public function index() {
        SessionHelper::requireLogin();
        $username = $_SESSION['username'];
        $account = $this->accountModel->getAccountByUsername($username);
        
        include_once 'app/views/account/profile.php';
    }

    public function update() {
        SessionHelper::requireLogin();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_SESSION['username'];
            $fullName = $_POST['fullname'] ?? '';
            $email = $_POST['email'] ?? '';
            
            $this->accountModel->updateProfile($username, $fullName, $email);

            if (isset($_FILES['avatar']) && $_FILES['avatar']['name'] != '') {
                if ($_FILES['avatar']['error'] == 0) {
                    try {
                        $avatarPath = $this->uploadImage($_FILES['avatar']);
                        $this->accountModel->updateAvatar($username, $avatarPath);
                    } catch (Exception $e) {
                        $error = $e->getMessage();
                    }
                } else {
                    $errorCodes = [
                        UPLOAD_ERR_INI_SIZE => 'Kích thước file vượt quá cấu hình upload_max_filesize trong php.ini.',
                        UPLOAD_ERR_FORM_SIZE => 'Kích thước file vượt quá giới hạn MAX_FILE_SIZE của HTML form.',
                        UPLOAD_ERR_PARTIAL => 'File upload không hoàn chỉnh.',
                        UPLOAD_ERR_NO_FILE => 'Không có file nào được upload.',
                        UPLOAD_ERR_NO_TMP_DIR => 'Thiếu thư mục tạm trên server.',
                        UPLOAD_ERR_CANT_WRITE => 'Không thể ghi file lên ổ đĩa server.',
                        UPLOAD_ERR_EXTENSION => 'Một PHP extension đã chặn việc upload file.'
                    ];
                    $errorCode = $_FILES['avatar']['error'];
                    $error = $errorCodes[$errorCode] ?? 'Lỗi upload không xác định.';
                }
            }

            $msg = "Cập nhật hồ sơ thành công!";
            $account = $this->accountModel->getAccountByUsername($username);
            include_once 'app/views/account/profile.php';
        }
    }

    public function changePassword() {
        SessionHelper::requireLogin();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_SESSION['username'];
            $oldPassword = $_POST['old_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            $account = $this->accountModel->getAccountByUsername($username);

            if ($newPassword !== $confirmPassword) {
                $passError = "Mật khẩu mới và xác nhận không khớp!";
            } elseif (!password_verify($oldPassword, $account->password)) {
                $passError = "Mật khẩu cũ không chính xác!";
            } else {
                $this->accountModel->updatePassword($username, $newPassword);
                $passMsg = "Đổi mật khẩu thành công!";
            }
            include_once 'app/views/account/profile.php';
        }
    }

    private function uploadImage($file) {
        $target_dir = "uploads/avatars/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . time() . "_" . basename($file["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        $check = getimagesize($file["tmp_name"]);
        if ($check === false) {
            throw new Exception("File không phải là hình ảnh.");
        }
        if ($file["size"] > 5 * 1024 * 1024) {
            throw new Exception("Hình ảnh quá lớn (Tối đa 5MB).");
        }
        if (!in_array($imageFileType, ["jpg", "jpeg", "png", "gif"])) {
            throw new Exception("Chỉ cho phép JPG, JPEG, PNG, GIF.");
        }
        if (!move_uploaded_file($file["tmp_name"], $target_file)) {
            throw new Exception("Lỗi khi tải ảnh lên.");
        }
        return "/" . $target_file;
    }
}
?>
