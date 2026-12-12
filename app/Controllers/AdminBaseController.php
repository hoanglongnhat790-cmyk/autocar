<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\AccountModel;

/** Base cho mọi trang quản trị: dùng sidebar admin + kiểm tra đăng nhập nhân viên. */
abstract class AdminBaseController extends Controller {
    public function __construct() {
        $this->useAdminLayout();
        $adminId = (int)($_SESSION['admin_id'] ?? 0);
        if ($adminId <= 0) $this->redirect('/admin/login');
        $account = (new AccountModel())->findById($adminId);
        if (!$account || $account['status'] !== 'active' || !in_array($account['role'], ['admin', 'staff'], true)) {
            unset($_SESSION['admin_id'], $_SESSION['admin_name'], $_SESSION['admin_role']);
            flash('error', 'Tài khoản quản trị đã bị khóa hoặc không còn quyền truy cập.');
            $this->redirect('/admin/login');
        }
        $_SESSION['admin_role'] = $account['role'];
        $_SESSION['admin_name'] = $account['username'];
    }

    /** Chặn POST không có CSRF token hợp lệ. */
    protected function requirePost(): void {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo '<div style="font-family:system-ui;padding:40px;text-align:center">'
               . '<h1>419 - Phiên làm việc hết hạn</h1>'
               . '<p>Vui lòng tải lại trang và gửi lại form.</p>'
               . '<a href="' . e(base_url('/admin')) . '">Về dashboard</a></div>';
            exit;
        }
    }

    protected function requireAdminRole(): void {
        if (($_SESSION['admin_role'] ?? '') !== 'admin') {
            flash('error', 'Chức năng này chỉ dành cho quản trị viên.');
            $this->redirect('/admin');
        }
    }

    protected function actor(): string {
        return (string)($_SESSION['admin_name'] ?? 'admin');
    }
}
