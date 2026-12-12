<?php
namespace App\Controllers;

use App\Models\PromotionModel;
use PDOException;

class AdminPromotionController extends AdminBaseController {
    private PromotionModel $promotionModel;

    public function __construct() {
        parent::__construct();
        $this->requireAdminRole();
        $this->promotionModel = new PromotionModel();
    }

    public function index(): void {
        $q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
        $status = is_string($_GET['status'] ?? null) ? $_GET['status'] : 'all';
        $type = is_string($_GET['type'] ?? null) ? $_GET['type'] : 'all';
        $editId = (int)($_GET['edit'] ?? 0);
        $editingPromotion = $editId > 0 ? $this->promotionModel->findById($editId) : null;
        if ($editingPromotion) {
            $editingPromotion['usage_count'] = $this->promotionModel->countBookingsUsing((string)$editingPromotion['code']);
        }

        $this->view('admin/promotions/index', [
            'title' => 'Quản lý voucher - VietCar Admin',
            'promotions' => $this->promotionModel->getAdminList($q, $status, $type),
            'stats' => $this->promotionModel->getStats(),
            'filters' => ['q' => $q, 'status' => $status, 'type' => $type],
            'editingPromotion' => $editingPromotion,
        ]);
    }

    public function store(): void {
        $this->requirePost();
        $data = $this->collectData();
        $errors = $this->collectErrors($data, null);
        if ($errors) {
            $this->failValidation($errors, '/admin/promotions');
        }

        try {
            $this->promotionModel->create($data);
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') {
                error_log('Không thể tạo voucher: ' . $e->getMessage());
                $this->failValidation(['Không thể lưu voucher lúc này.'], '/admin/promotions');
            }
            $this->failValidation(['Mã voucher đã tồn tại.'], '/admin/promotions');
        }

        $_SESSION['old_input'] = [];
        flash('success', 'Đã thêm voucher ' . $data['code'] . '.');
        $this->redirect('/admin/promotions');
    }

    public function update(): void {
        $this->requirePost();
        $id = (int)($_POST['id'] ?? 0);
        $existing = $id > 0 ? $this->promotionModel->findById($id) : null;
        if (!$existing) {
            flash('error', 'Không tìm thấy voucher cần cập nhật.');
            $this->redirect('/admin/promotions');
        }

        $data = $this->collectData();
        $errors = $this->collectErrors($data, $existing);
        if ($errors) {
            $this->failValidation($errors, '/admin/promotions?edit=' . $id);
        }

        try {
            $this->promotionModel->update($id, $data);
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') {
                error_log('Không thể cập nhật voucher: ' . $e->getMessage());
                $this->failValidation(['Không thể cập nhật voucher lúc này.'], '/admin/promotions?edit=' . $id);
            }
            $this->failValidation(['Mã voucher đã tồn tại.'], '/admin/promotions?edit=' . $id);
        }

        $_SESSION['old_input'] = [];
        flash('success', 'Đã cập nhật voucher ' . $data['code'] . '.');
        $this->redirect('/admin/promotions');
    }

    public function toggleStatus(): void {
        $this->requirePost();
        $id = (int)($_POST['id'] ?? 0);
        $next = $id > 0 ? $this->promotionModel->toggleStatus($id) : null;
        if ($next === null) {
            flash('error', 'Không tìm thấy voucher yêu cầu.');
            $this->redirect('/admin/promotions');
        }

        flash('success', $next === 1 ? 'Đã bật voucher.' : 'Đã tắt voucher.');
        $this->redirect('/admin/promotions');
    }

    public function delete(): void {
        $this->requirePost();
        $id = (int)($_POST['id'] ?? 0);
        $promotion = $id > 0 ? $this->promotionModel->findById($id) : null;
        if (!$promotion) {
            flash('error', 'Không tìm thấy voucher cần xóa.');
            $this->redirect('/admin/promotions');
        }

        if (!$this->promotionModel->delete($id)) {
            flash('error', 'Voucher đã được dùng trong đơn hàng nên không thể xóa. Hãy tắt voucher để ngừng áp dụng.');
            $this->redirect('/admin/promotions');
        }

        flash('success', 'Đã xóa voucher ' . $promotion['code'] . '.');
        $this->redirect('/admin/promotions');
    }

    private function collectData(): array {
        return [
            'code' => strtoupper(trim((string)($_POST['code'] ?? ''))),
            'discount_type' => trim((string)($_POST['discount_type'] ?? '')),
            'discount_value' => trim((string)($_POST['discount_value'] ?? '')),
            'is_active' => (string)($_POST['is_active'] ?? ''),
        ];
    }

    private function collectErrors(array &$data, ?array $existing): array {
        $errors = [];
        if ($data['code'] === '') {
            $errors[] = 'Mã voucher không được để trống.';
        } elseif (!preg_match('/^[A-Z0-9][A-Z0-9_-]{2,29}$/', $data['code'])) {
            $errors[] = 'Mã voucher cần dài 3–30 ký tự, chỉ gồm chữ, số, dấu gạch ngang hoặc gạch dưới.';
        } elseif ($this->promotionModel->codeExists($data['code'], $existing ? (int)$existing['id'] : null)) {
            $errors[] = 'Mã voucher đã tồn tại.';
        }

        if (!in_array($data['discount_type'], ['fixed', 'percent'], true)) {
            $errors[] = 'Loại giảm giá không hợp lệ.';
        }

        $normalizedValue = ltrim($data['discount_value'], '0');
        $valueIsValid = preg_match('/^\d+$/', $data['discount_value'])
            && $normalizedValue !== ''
            && (strlen($normalizedValue) < 10
                || (strlen($normalizedValue) === 10 && strcmp($normalizedValue, '2147483647') <= 0));
        if (!$valueIsValid) {
            $errors[] = 'Giá trị giảm phải là số nguyên dương.';
        } else {
            $value = (int)$normalizedValue;
            if ($data['discount_type'] === 'percent' && $value > 100) {
                $errors[] = 'Giảm theo phần trăm không được vượt quá 100%.';
            }
            $data['discount_value'] = $value;
        }

        if (!in_array($data['is_active'], ['0', '1'], true)) {
            $errors[] = 'Trạng thái voucher không hợp lệ.';
        } else {
            $data['is_active'] = (int)$data['is_active'];
        }

        if ($existing && strtoupper((string)$existing['code']) !== $data['code']
            && $this->promotionModel->countBookingsUsing((string)$existing['code']) > 0) {
            $errors[] = 'Không thể đổi mã voucher đã được dùng trong đơn hàng.';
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
