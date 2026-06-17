<?php
require_once('app/config/database.php');
require_once('app/models/AccountModel.php');
require_once('app/helpers/SessionHelper.php');

class UserController {
    private $accountModel;
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
        $this->accountModel = new AccountModel($this->db);
    }

    public function index() {
        SessionHelper::requireAdmin();
        $users = $this->accountModel->getAllAccounts();
        include_once 'app/views/admin/user_list.php';
    }

    public function toggleLock($username) {
        SessionHelper::requireAdmin();
        $account = $this->accountModel->getAccountByUsername($username);
        if ($account && $account->role !== 'admin') {
            $newStatus = ($account->status === 'active') ? 'locked' : 'active';
            $this->accountModel->updateStatus($username, $newStatus);
        }
        header('Location: /user');
        exit;
    }

    public function delete($username) {
        SessionHelper::requireAdmin();
        $account = $this->accountModel->getAccountByUsername($username);
        // Không cho phép xóa tài khoản admin
        if ($account && $account->role !== 'admin') {
            $this->accountModel->deleteAccount($username);
        }
        header('Location: /user');
        exit;
    }
}
?>
