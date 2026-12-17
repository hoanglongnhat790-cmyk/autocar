<?php
namespace App\Controllers;

use App\Models\RefundModel;

class AdminRefundController extends AdminBaseController {
    private RefundModel $refundModel;

    public function __construct() {
        parent::__construct();
        $this->refundModel = new RefundModel();
    }

    public function index(): void {
        $filters = [
            'status' => is_string($_GET['status'] ?? null) ? $_GET['status'] : 'all',
            'q'      => is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '',
        ];
        $this->view('admin/refunds/index', [
            'title'   => 'Quản lý hoàn tiền - VietCar Admin',
            'refunds' => $this->refundModel->getAdminList($filters),
            'stats'   => $this->refundModel->getStats(),
            'filters' => $filters,
        ]);
    }

    public function show(): void {
        $id = (int)($_GET['id'] ?? 0);
        $refund = $id > 0 ? $this->refundModel->findById($id) : null;
        if (!$refund) {
            flash('error', 'Không tìm thấy yêu cầu hoàn tiền.');
            $this->redirect('/admin/refunds');
        }
        $this->view('admin/refunds/detail', [
            'title'       => 'Yêu cầu hoàn tiền #' . $refund['id'] . ' - VietCar Admin',
            'refund'      => $refund,
            'logs'        => $this->refundModel->getLogs($id),
            'transitions' => RefundModel::statusTransitions()[$refund['status']] ?? [],
        ]);
    }

    public function updateStatus(): void {
        $this->requirePost();
        $id = (int)($_POST['id'] ?? 0);
        $status = trim((string)($_POST['status'] ?? ''));
        $adminNote = trim((string)($_POST['admin_note'] ?? ''));
        $actor = (string)($_SESSION['admin_username'] ?? ($_SESSION['admin_name'] ?? 'admin'));

        if ($status === 'rejected' && $adminNote === '') {
            flash('error', 'Vui lòng nhập lý do từ chối yêu cầu hoàn tiền.');
            $this->redirect('/admin/refunds/detail?id=' . $id);
        }

        if (!$this->refundModel->updateStatus($id, $status, $adminNote, $actor)) {
            flash('error', 'Không thể cập nhật trạng thái hoàn tiền (chuyển trạng thái không hợp lệ hoặc vượt số tiền đã thanh toán).');
            $this->redirect('/admin/refunds/detail?id=' . $id);
        }

        flash('success', 'Đã cập nhật trạng thái yêu cầu hoàn tiền.');
        $this->redirect('/admin/refunds/detail?id=' . $id);
    }
}
