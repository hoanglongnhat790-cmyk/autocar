<?php
namespace App\Controllers;

use App\Models\AccountModel;

class AdminAccountController extends AdminBaseController {
    private AccountModel $accountModel;

    public function __construct() {
        parent::__construct();
        $this->requireAdminRole();
        $this->accountModel = new AccountModel();
    }

    public function index(): void {
        $filters = [
            'q'      => is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '',
            'role'   => is_string($_GET['role'] ?? null) ? $_GET['role'] : 'all',
            'status' => is_string($_GET['status'] ?? null) ? $_GET['status'] : 'all'
        ];

        $this->view('admin/accounts/index', [
            'title'   => 'Quản lý tài khoản - VietCar Admin',
            'accounts'=> $this->accountModel->getAll($filters),
            'filters' => $filters,
            'customers' => $this->accountModel->getCustomersForSelect(),
            'roleCounts' => $this->accountModel->countByRole()
        ]);
    }

    public function create(): void {
        $this->view('admin/accounts/form', [
            'title'      => 'Thêm tài khoản - VietCar Admin',
            'account'    => null,
            'customers'  => $this->accountModel->getCustomersForSelect(),
            'formAction' => base_url('/admin/accounts/store')
        ]);
    }

    public function store(): void {
        $this->requirePost();
        $data = $this->collectData();

        if ($data['username'] === '') {
            $this->saveOldInput();
            flash('error', 'Tên đăng nhập không được để trống.');
            $this->redirect('/admin/accounts/create');
        }
        if ($this->accountModel->existsUsername($data['username'])) {
            $this->saveOldInput();
            flash('error', 'Tên đăng nhập đã tồn tại.');
            $this->redirect('/admin/accounts/create');
        }
        if (empty($_POST['password'])) {
            $this->saveOldInput();
            flash('error', 'Vui lòng nhập mật khẩu cho tài khoản mới.');
            $this->redirect('/admin/accounts/create');
        }

        $data['password_hash'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $this->accountModel->create($data);

        $_SESSION['old_input'] = [];
        flash('success', 'Đã tạo tài khoản ' . $data['username'] . '.');
        $this->redirect('/admin/accounts');
    }

    public function edit(): void {
        $id = (int)($_GET['id'] ?? 0);
        $account = $this->accountModel->findById($id);
        if (!$account) {
            flash('error', 'Không tìm thấy tài khoản yêu cầu.');
            $this->redirect('/admin/accounts');
        }

        $this->view('admin/accounts/form', [
            'title'      => 'Sửa tài khoản ' . $account['username'],
            'account'    => $account,
            'customers'  => $this->accountModel->getCustomersForSelect(),
            'formAction' => base_url('/admin/accounts/update')
        ]);
    }

    public function update(): void {
        $this->requirePost();
        $id = (int)($_POST['id'] ?? 0);
        $account = $id > 0 ? $this->accountModel->findById($id) : null;
        if (!$account) {
            flash('error', 'Không tìm thấy tài khoản cần cập nhật.');
            $this->redirect('/admin/accounts');
        }

        $data = $this->collectData();
        if ($data['username'] === '') {
            $this->saveOldInput();
            flash('error', 'Tên đăng nhập không được để trống.');
            $this->redirect('/admin/accounts/edit?id=' . $id);
        }
        if ($this->accountModel->existsUsername($data['username'], $id)) {
            $this->saveOldInput();
            flash('error', 'Tên đăng nhập đã tồn tại.');
            $this->redirect('/admin/accounts/edit?id=' . $id);
        }
        if ($id === (int)($_SESSION['admin_id'] ?? 0)) {
            if ($data['status'] === 'inactive') {
                $this->saveOldInput();
                flash('error', 'Bạn không thể tự khóa tài khoản đang đăng nhập.');
                $this->redirect('/admin/accounts/edit?id=' . $id);
            }
            if ($data['role'] === 'customer') {
                $this->saveOldInput();
                flash('error', 'Không thể hạ quyền tài khoản quản trị đang đăng nhập xuống khách hàng.');
                $this->redirect('/admin/accounts/edit?id=' . $id);
            }
        }
        if ($account['role'] === 'admin' && $account['status'] === 'active'
            && ($data['role'] !== 'admin' || $data['status'] !== 'active')
            && $this->accountModel->countActiveAdmins($id) === 0) {
            $this->saveOldInput();
            flash('error', 'Không thể hạ quyền hoặc khóa quản trị viên cuối cùng.');
            $this->redirect('/admin/accounts/edit?id=' . $id);
        }
        if (!empty($_POST['password'])) {
            $data['password_hash'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
        }

        $this->accountModel->update($id, $data);
        if ($id === (int)($_SESSION['admin_id'] ?? 0)) {
            $_SESSION['admin_name'] = $data['username'];
            $_SESSION['admin_role'] = $data['role'];
        }
        $_SESSION['old_input'] = [];
        flash('success', 'Cập nhật tài khoản thành công.');
        $this->redirect('/admin/accounts');
    }

    public function toggleStatus(): void {
        $this->requirePost();
        $id = (int)($_POST['id'] ?? 0);
        $target = $id > 0 ? $this->accountModel->findById($id) : null;
        if ($id === (int)($_SESSION['admin_id'] ?? 0)) {
            flash('error', 'Bạn không thể tự khóa tài khoản đang đăng nhập.');
        } elseif ($target && $target['role'] === 'admin' && $target['status'] === 'active' && $this->accountModel->countActiveAdmins($id) === 0) {
            flash('error', 'Không thể khóa quản trị viên cuối cùng của hệ thống.');
        } elseif ($target) {
            $this->accountModel->toggleStatus($id);
            flash('success', 'Đã thay đổi trạng thái tài khoản.');
        } else {
            flash('error', 'Không tìm thấy tài khoản.');
        }
        $this->redirect('/admin/accounts');
    }

    public function delete(): void {
        $this->requirePost();
        $id = (int)($_POST['id'] ?? 0);
        if ($id === (int)($_SESSION['admin_id'] ?? 0)) {
            flash('error', 'Không thể xóa tài khoản đang đăng nhập.');
        } elseif ($id > 0) {
            $target = $this->accountModel->findById($id);
            if (!$target) {
                flash('error', 'Không tìm thấy tài khoản.');
            } elseif ($target['role'] === 'admin' && $target['status'] === 'active' && $this->accountModel->countActiveAdmins($id) === 0) {
                flash('error', 'Không thể xóa quản trị viên cuối cùng của hệ thống.');
            } else {
                $this->accountModel->delete($id);
                flash('success', 'Đã xóa tài khoản.');
            }
        }
        $this->redirect('/admin/accounts');
    }

    private function collectData(): array {
        return [
            'customer_id' => !empty($_POST['customer_id']) ? (int)$_POST['customer_id'] : null,
            'username'    => trim($_POST['username'] ?? ''),
            'email'       => trim($_POST['email'] ?? ''),
            'role'        => in_array($_POST['role'] ?? '', ['admin', 'staff', 'customer'], true) ? $_POST['role'] : 'customer',
            'status'      => ($_POST['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active'
        ];
    }

    private function saveOldInput(): void {
        $_SESSION['old_input'] = $_POST;
        unset($_SESSION['old_input']['password'], $_SESSION['old_input']['csrf_token']);
    }
}
