<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\AccountModel;

class AdminAuthController extends Controller {
    private AccountModel $accountModel;

    public function __construct() {
        $this->layoutHeader = 'layouts/auth_header';
        $this->layoutFooter = 'layouts/auth_footer';
        $this->accountModel = new AccountModel();
    }

    public function loginForm(): void {
        if (!empty($_SESSION['admin_id'])) {
            $this->redirect('/admin');
        }
        $this->view('admin/login', ['title' => 'Đăng nhập quản trị - VietCar']);
    }

    public function login(): void {
        if (!verify_csrf($_POST['csrf_token'] ?? null)) {
            flash('error', 'Phiên làm việc hết hạn, vui lòng thử lại.');
            $this->redirect('/admin/login');
        }

        $username = trim((string)($_POST['username'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $account = $username !== '' ? $this->accountModel->findForAdminLogin($username) : null;

        $valid = $account
            && $account['status'] === 'active'
            && in_array($account['role'], ['admin', 'staff'], true)
            && password_verify($password, $account['password_hash']);

        if (!$valid) {
            $_SESSION['old_input'] = ['username' => $username];
            flash('error', 'Sai tên đăng nhập hoặc mật khẩu (hoặc tài khoản không có quyền quản trị).');
            $this->redirect('/admin/login');
        }

        unset($_SESSION['old_input']);

        session_regenerate_id(true);
        $_SESSION['admin_id']   = (int)$account['id'];
        $_SESSION['admin_name'] = $account['username'];
        $_SESSION['admin_role'] = $account['role'];
        $this->accountModel->touchLogin((int)$account['id']);

        flash('success', 'Chào mừng ' . $account['username'] . ' trở lại VietCar Admin!');
        $this->redirect('/admin');
    }

    public function logout(): void {
        if (!verify_csrf($_POST['csrf_token'] ?? null)) {
            flash('error', 'Phiên làm việc hết hạn.');
            $this->redirect('/admin');
        }
        unset($_SESSION['admin_id'], $_SESSION['admin_name'], $_SESSION['admin_role']);
        session_regenerate_id(true);
        $this->redirect('/admin/login');
    }
}
