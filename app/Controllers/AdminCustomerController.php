<?php
namespace App\Controllers;

use App\Models\AccountModel;
use App\Models\CustomerModel;

class AdminCustomerController extends AdminBaseController {
    private CustomerModel $customerModel;
    private AccountModel $accountModel;

    public function __construct() {
        parent::__construct();
        $this->customerModel = new CustomerModel();
        $this->accountModel = new AccountModel();
    }

    public function index(): void {
        $filters = [
            'q'      => is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '',
            'status' => is_string($_GET['status'] ?? null) ? $_GET['status'] : 'all'
        ];

        $this->view('admin/customers/index', [
            'title'   => 'Quản lý khách hàng - VietCar Admin',
            'customers'=> $this->customerModel->getAll($filters),
            'filters' => $filters
        ]);
    }

    public function create(): void {
        $this->view('admin/customers/form', [
            'title'      => 'Thêm khách hàng - VietCar Admin',
            'customer'   => null,
            'account'    => null,
            'formAction' => base_url('/admin/customers/store')
        ]);
    }

    public function store(): void {
        $this->requirePost();
        $data = $this->collectData();

        if (!$this->validate($data, null)) {
            $this->redirect('/admin/customers/create');
        }

        $customerId = $this->customerModel->create($data);
        $this->syncAccount($customerId, null);

        $_SESSION['old_input'] = [];
        flash('success', 'Đã thêm khách hàng ' . $data['full_name'] . ' vào hệ thống.');
        $this->redirect('/admin/customers/detail?id=' . $customerId);
    }

    public function show(): void {
        $id = (int)($_GET['id'] ?? 0);
        $customer = $this->customerModel->findDetailed($id);
        if (!$customer) {
            flash('error', 'Không tìm thấy khách hàng yêu cầu.');
            $this->redirect('/admin/customers');
        }

        $this->view('admin/customers/detail', [
            'title'    => $customer['full_name'] . ' - Hồ sơ khách hàng',
            'customer' => $customer,
            'bookings' => $this->customerModel->getBookings($id)
        ]);
    }

    public function edit(): void {
        $id = (int)($_GET['id'] ?? 0);
        $customer = $this->customerModel->findById($id);
        if (!$customer) {
            flash('error', 'Không tìm thấy khách hàng yêu cầu.');
            $this->redirect('/admin/customers');
        }

        $this->view('admin/customers/form', [
            'title'      => 'Sửa hồ sơ ' . $customer['full_name'],
            'customer'   => $customer,
            'account'    => $this->accountModel->findByCustomer($id),
            'formAction' => base_url('/admin/customers/update')
        ]);
    }

    public function update(): void {
        $this->requirePost();
        $id = (int)($_POST['id'] ?? 0);
        $customer = $id > 0 ? $this->customerModel->findById($id) : null;
        if (!$customer) {
            flash('error', 'Không tìm thấy khách hàng cần cập nhật.');
            $this->redirect('/admin/customers');
        }

        $data = $this->collectData();
        if (!$this->validate($data, $id)) {
            $this->redirect('/admin/customers/edit?id=' . $id);
        }

        $this->customerModel->update($id, $data);
        $this->syncAccount($id, $this->accountModel->findByCustomer($id));

        $_SESSION['old_input'] = [];
        flash('success', 'Cập nhật hồ sơ khách hàng thành công.');
        $this->redirect('/admin/customers/detail?id=' . $id);
    }

    public function delete(): void {
        $this->requireAdminRole();
        $this->requirePost();
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0 && $this->customerModel->delete($id)) {
            flash('success', 'Đã xóa khách hàng và tài khoản liên quan.');
        } else {
            flash('error', 'Không thể xóa khách hàng này.');
        }
        $this->redirect('/admin/customers');
    }

    /** Tạo hoặc cập nhật tài khoản đăng nhập đi kèm khách hàng. */
    private function syncAccount(int $customerId, ?array $existing): void {
        $wantAccount = !empty($_POST['create_account']);
        $username = trim($_POST['account_username'] ?? '');
        $password = (string)($_POST['account_password'] ?? '');

        if (!$wantAccount || $username === '') {
            return;
        }

        $data = [
            'customer_id' => $customerId,
            'username'    => $username,
            'email'       => trim($_POST['email'] ?? ''),
            'role'        => (($_SESSION['admin_role'] ?? '') === 'admin' && in_array($_POST['account_role'] ?? '', ['admin', 'staff', 'customer'], true))
                ? $_POST['account_role'] : ($existing['role'] ?? 'customer'),
            'status'      => ($_POST['account_status'] ?? 'active') === 'inactive' ? 'inactive' : 'active'
        ];
        if ($password !== '') {
            $data['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }

        if ($existing) {
            $this->accountModel->update((int)$existing['id'], $data);
        } elseif (!$this->accountModel->existsUsername($username) && $password !== '') {
            $this->accountModel->create($data);
        }
    }

    private function collectData(): array {
        return [
            'full_name'       => trim($_POST['full_name'] ?? ''),
            'phone'           => trim($_POST['phone'] ?? ''),
            'email'           => trim($_POST['email'] ?? ''),
            'address'         => trim($_POST['address'] ?? ''),
            'birthday'        => trim($_POST['birthday'] ?? ''),
            'gender'          => in_array($_POST['gender'] ?? '', ['nam', 'nữ', 'khác'], true) ? $_POST['gender'] : 'nam',
            'avatar'          => trim($_POST['avatar'] ?? '') ?: 'https://placehold.co/200x200/10b981/ffffff?text=KH',
            'identity_number' => trim($_POST['identity_number'] ?? ''),
            'identity_front'  => trim($_POST['identity_front'] ?? ''),
            'identity_back'   => trim($_POST['identity_back'] ?? ''),
            'driver_license'  => trim($_POST['driver_license'] ?? ''),
            'license_class'   => trim($_POST['license_class'] ?? ''),
            'license_expiry'  => trim($_POST['license_expiry'] ?? ''),
            'license_front'   => trim($_POST['license_front'] ?? ''),
            'license_back'    => trim($_POST['license_back'] ?? ''),
            'notes'           => trim($_POST['notes'] ?? ''),
            'status'          => ($_POST['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active'
        ];
    }

    private function validate(array $data, ?int $id): bool {
        $errors = [];
        if ($data['full_name'] === '') $errors[] = 'Họ tên khách hàng không được để trống.';
        if ($data['phone'] === '') $errors[] = 'Số điện thoại không được để trống.';
        if ($data['phone'] && $this->customerModel->existsPhone($data['phone'], $id)) {
            $errors[] = 'Số điện thoại này đã tồn tại trong hệ thống.';
        }
        if ($data['identity_number'] && $this->customerModel->existsIdentity($data['identity_number'], $id)) {
            $errors[] = 'Số CCCD này đã tồn tại trong hệ thống.';
        }

        if (!empty($_POST['create_account'])) {
            $username = trim($_POST['account_username'] ?? '');
            $existingAccount = $id ? $this->accountModel->findByCustomer($id) : null;
            $excludeAccountId = $existingAccount ? (int)$existingAccount['id'] : null;
            if (!$existingAccount && trim((string)($_POST['account_password'] ?? '')) === '') {
                $errors[] = 'Vui lòng nhập mật khẩu cho tài khoản mới.';
            }

            if ($username === '') {
                $errors[] = 'Vui lòng nhập tên đăng nhập cho tài khoản.';
            } elseif ($this->accountModel->existsUsername($username, $excludeAccountId)) {
                $errors[] = 'Tên đăng nhập đã tồn tại.';
            }
        }

        if ($errors) {
            flash('error', implode(' ', $errors));
            $_SESSION['old_input'] = $_POST;
            unset($_SESSION['old_input']['csrf_token']);
            return false;
        }
        return true;
    }
}
