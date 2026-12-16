<?php
namespace App\Controllers;

use App\Models\SupportTicketModel;

class AdminSupportController extends AdminBaseController {
    private SupportTicketModel $ticketModel;

    public function __construct() {
        parent::__construct();
        $this->ticketModel = new SupportTicketModel();
    }

    public function index(): void {
        $filters = [
            'q' => trim((string)($_GET['q'] ?? '')),
            'status' => trim((string)($_GET['status'] ?? 'all')),
        ];
        $this->view('admin/support/index', [
            'title' => 'Yêu cầu hỗ trợ - VietCar Admin',
            'tickets' => $this->ticketModel->getAdminList($filters),
            'stats' => $this->ticketModel->getStats(),
            'filters' => $filters,
        ]);
    }

    public function reply(): void {
        $this->requirePost();
        $id = (int)($_POST['id'] ?? 0);
        $status = trim((string)($_POST['status'] ?? 'resolved'));
        $reply = trim((string)($_POST['admin_reply'] ?? ''));

        if ($id <= 0 || $reply === '') {
            flash('error', 'Vui lòng nhập nội dung phản hồi trước khi lưu.');
            $this->redirect('/admin/support');
        }

        if ($this->ticketModel->reply($id, $status, $reply, $this->actor())) {
            flash('success', 'Đã cập nhật phản hồi cho yêu cầu hỗ trợ #' . $id . '.');
        } else {
            flash('error', 'Không thể cập nhật yêu cầu hỗ trợ.');
        }
        $this->redirect('/admin/support');
    }
}
