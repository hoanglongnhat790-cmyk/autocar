<?php
namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\PaymentModel;

class AdminBookingController extends AdminBaseController {
    private BookingModel $bookingModel;

    public function __construct() {
        parent::__construct();
        $this->bookingModel = new BookingModel();
    }

    public function index(): void {
        $filters = [
            'q'      => is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '',
            'status' => is_string($_GET['status'] ?? null) ? $_GET['status'] : 'all',
            'from'   => is_string($_GET['from'] ?? null) ? trim($_GET['from']) : '',
            'to'     => is_string($_GET['to'] ?? null) ? trim($_GET['to']) : ''
        ];

        $this->view('admin/bookings/index', [
            'title'   => 'Quản lý đơn thuê - VietCar Admin',
            'bookings'=> $this->bookingModel->getAdminList($filters),
            'stats'   => $this->bookingModel->getStats(),
            'filters' => $filters
        ]);
    }

    public function show(): void {
        $id = (int)($_GET['id'] ?? 0);
        $booking = $this->bookingModel->findById($id);
        if (!$booking) {
            flash('error', 'Không tìm thấy đơn thuê yêu cầu.');
            $this->redirect('/admin/bookings');
        }

        $this->view('admin/bookings/detail', [
            'title'  => 'Đơn thuê #' . $booking['booking_code'],
            'booking'=> $booking,
            'logs'   => $this->bookingModel->getStatusLogs($id),
            'payments' => (new PaymentModel())->getPaymentsForBooking($id)
        ]);
    }

    public function updateStatus(): void {
        $this->requirePost();
        $id = (int)($_POST['id'] ?? 0);
        $status = (string)($_POST['status'] ?? '');

        if ($id <= 0 || !in_array($status, ['pending', 'confirmed', 'in_rental', 'completed', 'cancelled', 'rejected'], true)) {
            flash('error', 'Cập nhật trạng thái không hợp lệ.');
            $this->redirect('/admin/bookings');
        }

        $ok = $this->bookingModel->updateStatus(
            $id,
            $status,
            trim($_POST['note'] ?? ''),
            $this->actor()
        );

        flash($ok ? 'success' : 'error', $ok ? 'Đã cập nhật trạng thái đơn thuê.' : 'Không thể cập nhật trạng thái.');
        $redirectTo = trim((string)($_POST['redirect_to'] ?? ''));
        if ($redirectTo !== '' && str_starts_with($redirectTo, '/admin/')) {
            $this->redirect($redirectTo);
        }
        $this->redirect(!empty($_POST['from_detail']) ? '/admin/bookings/detail?id=' . $id : '/admin/bookings');
    }

    public function recordCashBalance(): void {
        $this->requirePost();
        $id = (int)($_POST['booking_id'] ?? 0);
        if ($id <= 0) {
            flash('error', 'Đơn thuê không hợp lệ.');
            $this->redirect('/admin/bookings');
        }
        $ok = (new PaymentModel())->recordCashBalance($id, $this->actor());
        flash($ok ? 'success' : 'error', $ok ? 'Đã ghi nhận phần tiền mặt còn lại.' : 'Không thể ghi nhận khoản tiền mặt này.');
        $this->redirect('/admin/bookings/detail?id=' . $id);
    }
}
