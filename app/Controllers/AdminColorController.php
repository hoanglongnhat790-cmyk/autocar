<?php
namespace App\Controllers;

use App\Models\CarColorModel;

class AdminColorController extends AdminBaseController {
    private CarColorModel $colorModel;

    public function __construct() {
        parent::__construct();
        $this->requireAdminRole();
        $this->colorModel = new CarColorModel();
    }

    public function index(): void {
        $q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
        $status = is_string($_GET['status'] ?? null) ? $_GET['status'] : 'all';
        $editId = (int)($_GET['edit'] ?? 0);
        $editingColor = $editId > 0 ? $this->colorModel->findById($editId) : null;

        $this->view('admin/colors/index', [
            'title'        => 'Quản lý màu xe - VietCar Admin',
            'colors'       => $this->colorModel->getAdminList($q, $status),
            'stats'        => $this->colorModel->getStats(),
            'filters'      => ['q' => $q, 'status' => $status],
            'editingColor' => $editingColor,
        ]);
    }

    public function store(): void {
        $this->requirePost();
        $data = $this->collectData();
        $errors = $this->collectErrors($data, null);
        if ($errors) {
            $this->failValidation($errors, '/admin/colors');
        }

        $this->colorModel->create($data);
        $_SESSION['old_input'] = [];
        flash('success', 'Đã thêm màu xe "' . $data['name'] . '" vào danh mục.');
        $this->redirect('/admin/colors');
    }

    public function update(): void {
        $this->requirePost();
        $id = (int)($_POST['id'] ?? 0);
        $existing = $id > 0 ? $this->colorModel->findById($id) : null;
        if (!$existing) {
            flash('error', 'Không tìm thấy màu xe cần cập nhật.');
            $this->redirect('/admin/colors');
        }

        $data = $this->collectData();
        $errors = $this->collectErrors($data, $id);
        if ($errors) {
            $this->failValidation($errors, '/admin/colors?edit=' . $id);
        }

        if (!$this->colorModel->update($id, $data, $existing['name'])) {
            $this->failValidation(['Không thể cập nhật màu xe lúc này.'], '/admin/colors?edit=' . $id);
        }

        $_SESSION['old_input'] = [];
        flash('success', 'Đã cập nhật màu xe "' . $data['name'] . '".');
        $this->redirect('/admin/colors');
    }

    public function toggleStatus(): void {
        $this->requirePost();
        $id = (int)($_POST['id'] ?? 0);
        $next = $id > 0 ? $this->colorModel->toggleStatus($id) : null;
        if ($next === null) {
            flash('error', 'Không tìm thấy màu xe yêu cầu.');
            $this->redirect('/admin/colors');
        }

        flash('success', $next === 'active' ? 'Đã bật hiển thị màu xe.' : 'Đã ẩn màu xe khỏi danh sách chọn.');
        $this->redirect('/admin/colors');
    }

    public function delete(): void {
        $this->requirePost();
        $id = (int)($_POST['id'] ?? 0);
        $color = $id > 0 ? $this->colorModel->findById($id) : null;
        if (!$color) {
            flash('error', 'Yêu cầu xóa không hợp lệ.');
            $this->redirect('/admin/colors');
        }

        $inUseCount = $this->colorModel->countCarsUsing($color['name']);
        if ($inUseCount > 0) {
            flash('error', 'Không thể xóa màu "' . $color['name'] . '" vì đang có ' . $inUseCount . ' xe sử dụng. Bạn có thể ẩn màu này hoặc đổi màu cho các xe đó trước.');
            $this->redirect('/admin/colors');
        }

        $this->colorModel->delete($id);
        flash('success', 'Đã xóa màu xe "' . $color['name'] . '".');
        $this->redirect('/admin/colors');
    }

    private function collectData(): array {
        return [
            'name'     => trim((string)($_POST['name'] ?? '')),
            'hex_code' => trim((string)($_POST['hex_code'] ?? '#ffffff')),
            'status'   => ($_POST['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active',
        ];
    }

    private function collectErrors(array $data, ?int $excludeId): array {
        $errors = [];
        if ($data['name'] === '') {
            $errors[] = 'Tên màu xe không được để trống.';
        } elseif (mb_strlen($data['name'], 'UTF-8') > 50) {
            $errors[] = 'Tên màu xe tối đa 50 ký tự.';
        } elseif ($this->colorModel->existsName($data['name'], $excludeId)) {
            $errors[] = 'Màu xe "' . $data['name'] . '" đã tồn tại.';
        }

        if (!preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $data['hex_code'])) {
            $errors[] = 'Mã màu hex không hợp lệ (VD: #ffffff).';
        }
        return $errors;
    }

    private function failValidation(array $errors, string $redirectTo): void {
        flash('error', implode(' ', $errors));
        $_SESSION['old_input'] = $_POST;
        unset($_SESSION['old_input']['csrf_token']);
        $this->redirect($redirectTo);
    }
}
