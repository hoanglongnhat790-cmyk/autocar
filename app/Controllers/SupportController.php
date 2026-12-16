<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\AccountModel;
use App\Models\CustomerModel;
use App\Models\SupportTicketModel;

class SupportController extends Controller {
    private SupportTicketModel $ticketModel;
    private CustomerModel $customerModel;
    private AccountModel $accountModel;

    public function __construct() {
        $this->ticketModel = new SupportTicketModel();
        $this->customerModel = new CustomerModel();
        $this->accountModel = new AccountModel();
    }

    public function index(): void {
        $customer = $this->resolveLoggedCustomer();
        $tickets = $customer ? $this->ticketModel->getByCustomer((int)$customer['id']) : [];

        $this->view('support/index', [
            'title' => 'Hỗ trợ khách hàng - VietCar',
            'customer' => $customer,
            'myTickets' => $tickets,
        ]);
    }

    public function store(): void {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? null)) {
            flash('error', 'Phiên làm việc hết hạn, vui lòng thử lại.');
            $this->redirect('/support');
        }

        $customer = $this->resolveLoggedCustomer();
        $name = trim((string)($_POST['name'] ?? ''));
        $phoneRaw = trim((string)($_POST['phone'] ?? ''));
        $phone = normalize_contact_phone($phoneRaw);
        $email = trim((string)($_POST['email'] ?? ''));
        $bookingCode = strtoupper(ltrim(trim((string)($_POST['booking_code'] ?? '')), '#'));
        $subject = trim((string)($_POST['subject'] ?? ''));
        $message = trim((string)($_POST['message'] ?? ''));

        $errors = [];
        if ($name === '' || mb_strlen($name, 'UTF-8') < 2) {
            $errors[] = 'Vui lòng nhập họ tên hợp lệ.';
        }
        if ($phone === null) {
            $errors[] = 'Số điện thoại không hợp lệ.';
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email không hợp lệ.';
        }
        if ($subject === '' || mb_strlen($subject, 'UTF-8') < 4) {
            $errors[] = 'Vui lòng nhập tiêu đề yêu cầu (tối thiểu 4 ký tự).';
        }
        if ($message === '' || mb_strlen($message, 'UTF-8') < 10) {
            $errors[] = 'Nội dung cần hỗ trợ phải có ít nhất 10 ký tự.';
        }

        if ($errors) {
            $this->saveOldInput();
            flash('error', implode(' ', $errors));
            $this->redirect('/support');
        }

        $this->ticketModel->create([
            'customer_id' => $customer ? (int)$customer['id'] : null,
            'booking_code' => $bookingCode,
            'name' => $name,
            'phone' => $phone,
            'email' => $email,
            'subject' => $subject,
            'message' => $message,
        ]);

        unset($_SESSION['old_input']);
        flash('success', 'Đã gửi yêu cầu hỗ trợ thành công. Nhân viên VietCar sẽ liên hệ và phản hồi sớm nhất.');
        $this->redirect('/support');
    }

    private function resolveLoggedCustomer(): ?array {
        $accountId = (int)($_SESSION['customer_account_id'] ?? 0);
        if ($accountId <= 0) {
            return null;
        }
        $account = $this->accountModel->findById($accountId);
        if (!$account || $account['status'] !== 'active' || $account['role'] !== 'customer' || empty($account['customer_id'])) {
            return null;
        }
        return $this->customerModel->findById((int)$account['customer_id']);
    }
}
