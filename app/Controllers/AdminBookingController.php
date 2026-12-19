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
            'to'     => is_string($_GET['to'] ?? null) ? trim($_GET['to']) : '',
            'archive'=> ($_GET['archive'] ?? '') === 'archived' ? 'archived' : 'active'
        ];
        $returnTo = '/admin/bookings';
        $queryString = http_build_query($_GET);
        if ($queryString !== '') {
            $returnTo .= '?' . $queryString;
        }

        $this->view('admin/bookings/index', [
            'title'   => 'Quản lý đơn thuê - VietCar Admin',
            'bookings'=> $this->bookingModel->getAdminList($filters),
            'stats'   => $this->bookingModel->getStats(),
            'filters' => $filters,
            'statusTransitions' => BookingModel::statusTransitions(),
            'returnTo' => $returnTo
        ]);
    }

    public function exportCsv(): void {
        $filters = [
            'q'      => is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '',
            'status' => is_string($_GET['status'] ?? null) ? $_GET['status'] : 'all',
            'from'   => is_string($_GET['from'] ?? null) ? trim($_GET['from']) : '',
            'to'     => is_string($_GET['to'] ?? null) ? trim($_GET['to']) : '',
            'archive'=> ($_GET['archive'] ?? '') === 'archived' ? 'archived' : 'active'
        ];
        $rows = $this->bookingModel->getAdminList($filters);

        $filename = 'don-thue-vietcar-' . date('Ymd-His') . '.csv';
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: no-store, private');

        $out = fopen('php://output', 'w');
        if ($out !== false) {
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'Mã đơn', 'Khách hàng', 'Số điện thoại', 'Xe thuê', 'Biển số',
                'Nhận xe', 'Trả xe', 'Số ngày', 'Tổng tiền (VND)', 'Đã trả (VND)',
                'Trạng thái đơn', 'Trạng thái thanh toán', 'Ngày tạo'
            ]);
            foreach ($rows as $row) {
                fputcsv($out, [
                    $row['booking_code'],
                    $row['customer_name'],
                    $row['customer_phone'],
                    $row['car_name'],
                    $row['plate_number'] ?? '',
                    $row['pickup_date'],
                    $row['return_date'],
                    (int)$row['rental_days'],
                    (int)$row['total_amount'],
                    (int)($row['paid_amount'] ?? 0),
                    $row['status'],
                    $row['payment_status'] ?? 'unpaid',
                    $row['created_at'],
                ]);
            }
            fclose($out);
        }
        exit;
    }

    public function notifications(): void {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, private');
        echo json_encode(
            $this->bookingModel->getPendingBookingNotifications(),
            JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
        );
        exit;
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

        $booking = $this->bookingModel->findById($id);
        if (!$booking) {
            flash('error', 'Không tìm thấy đơn thuê để cập nhật.');
            $this->redirect('/admin/bookings');
        }

        $redirectTo = trim((string)($_POST['redirect_to'] ?? ''));
        if ($redirectTo === '' || !str_starts_with($redirectTo, '/admin/')) {
            $redirectTo = !empty($_POST['from_detail'])
                ? '/admin/bookings/detail?id=' . $id
                : '/admin/bookings';
        }

        if ($status === 'completed' && in_array($booking['status'], ['confirmed', 'in_rental'], true)) {
            $inspectionUrl = '/admin/bookings/inspection?booking_id=' . $id
                . '&complete_after_save=1&return_to=' . urlencode($redirectTo);
            $this->redirect($inspectionUrl);
        }

        if ($booking['status'] !== $status
            && !in_array($status, BookingModel::statusTransitions()[$booking['status']] ?? [], true)) {
            flash('error', 'Không thể chuyển đơn từ trạng thái hiện tại sang trạng thái đã chọn.');
            $this->redirect($redirectTo);
        }

        $ok = $this->bookingModel->updateStatus(
            $id,
            $status,
            trim($_POST['note'] ?? ''),
            $this->actor()
        );

        flash($ok ? 'success' : 'error', $ok ? 'Đã cập nhật trạng thái đơn thuê.' : 'Không thể cập nhật trạng thái.');
        $this->redirect(!empty($_POST['from_detail']) ? '/admin/bookings/detail?id=' . $id : $redirectTo);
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

    public function archive(): void {
        $this->requirePost();
        $id = (int)($_POST['booking_id'] ?? 0);
        $returnTo = trim((string)($_POST['return_to'] ?? ''));
        if (!str_starts_with($returnTo, '/admin/')) {
            $returnTo = '/admin/bookings';
        }

        if ($id > 0 && $this->bookingModel->archive($id)) {
            flash('success', 'Đã lưu trữ đơn thuê. Dữ liệu thanh toán và biên bản vẫn được giữ nguyên.');
        } else {
            flash('error', 'Chỉ có thể lưu trữ đơn đã hoàn thành, đã hủy hoặc bị từ chối.');
        }
        $this->redirect($returnTo);
    }

    public function restore(): void {
        $this->requirePost();
        $id = (int)($_POST['booking_id'] ?? 0);
        $returnTo = trim((string)($_POST['return_to'] ?? ''));
        if (!str_starts_with($returnTo, '/admin/')) {
            $returnTo = '/admin/bookings?archive=archived';
        }

        if ($id > 0 && $this->bookingModel->restoreArchived($id)) {
            flash('success', 'Đã khôi phục đơn thuê khỏi kho lưu trữ.');
        } else {
            flash('error', 'Không thể khôi phục đơn thuê này.');
        }
        $this->redirect($returnTo);
    }

    public function delete(): void {
        $this->requirePost();
        $id = (int)($_POST['booking_id'] ?? 0);
        $returnTo = trim((string)($_POST['return_to'] ?? ''));
        if (!str_starts_with($returnTo, '/admin/')) {
            $returnTo = '/admin/bookings';
        }

        if ($id > 0) {
            try {
                $stmt = \App\Config\Database::getConnection()->prepare('DELETE FROM bookings WHERE id = ?');
                $stmt->execute([$id]);
                if ($stmt->rowCount() > 0) {
                    flash('success', 'Đã xóa đơn thuê vĩnh viễn.');
                } else {
                    flash('error', 'Không tìm thấy đơn thuê để xóa.');
                }
            } catch (\Throwable $e) {
                flash('error', 'Không thể xóa đơn thuê này.');
            }
        } else {
            flash('error', 'ID đơn thuê không hợp lệ.');
        }
        $this->redirect($returnTo);
    }
}
