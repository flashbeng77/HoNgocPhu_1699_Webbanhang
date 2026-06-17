<?php
require_once('app/config/database.php');
require_once('app/models/AccountModel.php');

class AccountController {
    private $accountModel;
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
        $this->accountModel = new AccountModel($this->db);
    }

    public function register() {
        include_once 'app/views/account/Register.php';
    }

    public function login() {
        include_once 'app/views/account/login.php';
    }

    public function save() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'] ?? '';
            $fullName = $_POST['fullname'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirmpassword'] ?? '';
            $role = 'user';
            
            $errors = [];
            if (empty($username)) $errors['username'] = "Vui lòng nhập username!";
            if (empty($fullName)) $errors['fullname'] = "Vui lòng nhập fullname!";
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = "Email không hợp lệ!";
            if (empty($password)) $errors['password'] = "Vui lòng nhập password!";
            if ($password != $confirmPassword) $errors['confirmPass'] = "Mật khẩu và xác nhận chưa khớp!";

            if ($this->accountModel->getAccountByUsername($username)) {
                $errors['account'] = "Tài khoản (username) này đã được đăng ký!";
            }
            if ($this->accountModel->getAccountByEmail($email)) {
                $errors['email_exist'] = "Email này đã được sử dụng!";
            }

            if (count($errors) > 0) {
                include_once 'app/views/account/Register.php';
            } else {
                $vtoken = bin2hex(random_bytes(16));
                $result = $this->accountModel->save($username, $fullName, $password, $email, $role, $vtoken);

                if ($result) {
                    // Auto login after registration
                    SessionHelper::start();
                    $_SESSION['username'] = $username;
                    $_SESSION['role'] = $role;

                    echo "<script>alert('Đăng ký thành công! Bạn đã được đăng nhập tự động.'); window.location.href='/Product';</script>";
                    exit;
                }
            }
        }
    }

    public function checkLogin() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $remember = isset($_POST['remember']);

            $account = $this->accountModel->getAccountByEmail($email);

            if ($account && password_verify($password, $account->password)) {
                if ($account->status === 'locked') {
                    $error = "Tài khoản của bạn đã bị khóa. Vui lòng liên hệ Admin.";
                    include_once 'app/views/account/login.php';
                    exit;
                }



                SessionHelper::start();
                $_SESSION['username'] = $account->username;
                $_SESSION['role'] = $account->role;

                if ($remember) {
                    $token = bin2hex(random_bytes(32));
                    $this->accountModel->updateRememberToken($account->username, $token);
                    setcookie('remember_token', $token, time() + (86400 * 30), "/"); // 30 days
                }

                header('Location: /Product');
                exit;
            } else {
                $error = "Email hoặc mật khẩu không đúng!";
                include_once 'app/views/account/login.php';
                exit;
            }
        }
    }

    public function logout() {
        SessionHelper::start();
        unset($_SESSION['username']);
        unset($_SESSION['role']);
        
        if (isset($_COOKIE['remember_token'])) {
            $account = $this->accountModel->getAccountByRememberToken($_COOKIE['remember_token']);
            if ($account) {
                $this->accountModel->updateRememberToken($account->username, null);
            }
            setcookie('remember_token', '', time() - 3600, '/');
        }
        
        header('Location: /Product');
        exit;
    }

    public function verifyEmail() {
        $token = $_GET['token'] ?? '';
        if ($token) {
            if ($this->accountModel->verifyEmail($token)) {
                echo "<script>alert('Xác thực tài khoản thành công! Bạn có thể đăng nhập.'); window.location.href='/account/login';</script>";
            } else {
                echo "<script>alert('Token không hợp lệ hoặc đã được sử dụng.'); window.location.href='/account/login';</script>";
            }
        } else {
            header('Location: /account/login');
        }
        exit;
    }

    // --- FORGOT PASSWORD ---
    public function forgotPassword() {
        include_once 'app/views/account/forgot_password.php';
    }

    public function sendResetLink() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $_POST['email'] ?? '';
            $account = $this->accountModel->getAccountByEmail($email);
            
            if ($account) {
                $token = bin2hex(random_bytes(32));
                $this->accountModel->updateResetToken($email, $token);

                $resetLink = "http://" . $_SERVER['HTTP_HOST'] . "/account/resetPassword?token=" . $token;
                $subject = "Khôi phục mật khẩu WebBanHang";
                $message = "Chào bạn,\n\nVui lòng click vào link sau để đặt lại mật khẩu:\n$resetLink\n\nLink có hiệu lực trong 5 phút.";
                $headers = "From: no-reply@" . $_SERVER['HTTP_HOST'];
                @mail($email, $subject, $message, $headers);

                $msg = "Đã gửi link khôi phục. Vui lòng kiểm tra email!";
                include_once 'app/views/account/forgot_password.php';
            } else {
                $error = "Không tìm thấy email trong hệ thống!";
                include_once 'app/views/account/forgot_password.php';
            }
        }
    }

    public function resetPassword() {
        $token = $_GET['token'] ?? '';
        if (empty($token)) {
            header('Location: /account/login');
            exit;
        }

        $account = $this->accountModel->getAccountByResetToken($token);
        if (!$account) {
            echo "Token không hợp lệ hoặc đã hết hạn!";
            return;
        }

        include_once 'app/views/account/reset_password.php';
    }

    public function updatePassword() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $token = $_POST['token'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirmpassword'] ?? '';

            if ($password !== $confirmPassword) {
                $error = "Mật khẩu không khớp!";
                include_once 'app/views/account/reset_password.php';
                return;
            }

            $account = $this->accountModel->getAccountByResetToken($token);
            if ($account) {
                $this->accountModel->updatePassword($account->username, $password);
                $this->accountModel->clearResetToken($account->username);
                echo "<script>alert('Đổi mật khẩu thành công!'); window.location.href='/account/login';</script>";
            } else {
                echo "Token không hợp lệ hoặc đã hết hạn!";
            }
        }
    }
}
?>